<?php

namespace App\Livewire\Admin\Movimiento;

use App\Actions\CrearMovimiento;
use App\Http\Requests\MovimientoRequest;
use App\Models\CategoriaGasto;
use App\Models\Estado;
use App\Models\MedioPago;
use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
use App\Models\Proveedore;
use App\Models\TipoGasto;
use App\Models\UserAcceso;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Copia de un movimiento: precarga los datos del original y crea uno nuevo
 * con sus cuotas. Ruta: movimientos/copiar/{id}
 */
class Copiar extends Component
{
    #[Locked]
    public int $movimientoId;

    /** Datos del movimiento original, solo para mostrar. */
    #[Locked]
    public array $original = [];

    public string $descripcion = '';
    public $total = '';
    public $plazo = '';
    public $dia_vence = '';
    public ?string $fecha = null;

    /** Formato Y-m (input type="month"); se guarda como Y-m-01. */
    public string $periodo_inicio = '';
    public ?string $periodo_termino = null;

    public $tipo_gasto_id = '';
    public $categoria_gasto_id = '';
    public $proveedor_id = '';
    public $medio_pago_id = '';
    public $estado_id = '';

    public $user1_porcentaje = '';
    public $user2_porcentaje = '';
    public $user3_porcentaje = '';
    public $user4_porcentaje = '';
    public $user5_porcentaje = '';

    public function mount(int $movimiento): void
    {
        $this->cargar($movimiento);
    }

    /** Vuelve a los valores del movimiento original. */
    public function restablecer(): void
    {
        $this->cargar($this->movimientoId);
        $this->resetValidation();
    }

    private function cargar(int $id): void
    {
        $userId = Auth::id();

        $mov = Movimiento::where('user_id', $userId)->where('id', $id)->firstOrFail();

        // La distribución se toma de la cuota del período de inicio (o la primera disponible).
        $detalle = MovimientoDetalle::where('user_id', $userId)
            ->where('movimiento_id', $mov->id)
            ->orderByRaw('periodo = ? DESC', [$mov->periodo_inicio])
            ->orderBy('periodo')
            ->first();

        $this->movimientoId = $mov->id;
        $this->original = [
            'descripcion' => $mov->descripcion,
            'total' => (float) $mov->total,
            'plazo' => (int) $mov->plazo,
            'periodo_inicio' => self::aMes($mov->periodo_inicio),
        ];

        $this->descripcion = (string) $mov->descripcion;
        $this->total = self::numero($mov->total);
        $this->plazo = (string) $mov->plazo;
        $this->dia_vence = (string) $mov->dia_vence;
        $this->fecha = $mov->fecha ? Carbon::parse($mov->fecha)->format('Y-m-d') : null;
        $this->periodo_inicio = self::aMes($mov->periodo_inicio) ?? '';
        $this->periodo_termino = self::aMes($mov->periodo_termino);

        $this->tipo_gasto_id = (string) $mov->tipo_gasto_id;
        $this->categoria_gasto_id = (string) $mov->categoria_gasto_id;
        $this->proveedor_id = (string) $mov->proveedor_id;
        $this->medio_pago_id = (string) $mov->medio_pago_id;
        $this->estado_id = (string) $mov->estado_id;

        for ($u = 1; $u <= 5; $u++) {
            $valor = $detalle?->{"user{$u}_porcentaje"};
            $this->{"user{$u}_porcentaje"} = self::numero($valor);
        }

        if ($this->user1_porcentaje === '') {
            $this->user1_porcentaje = '100';
        }
    }

    public function guardar()
    {
        $reglas = MovimientoRequest::reglas(Auth::id());
        // En este formulario los períodos son meses (AAAA-MM).
        $reglas['periodo_inicio'] = ['required', 'date_format:Y-m'];
        $reglas['periodo_termino'] = ['nullable', 'date_format:Y-m', 'after_or_equal:periodo_inicio'];

        $datos = $this->validate($reglas, $this->mensajes(), $this->atributos());

        $datos['periodo_inicio'] .= '-01';
        $datos['periodo_termino'] = $datos['periodo_termino'] ? $datos['periodo_termino'] . '-01' : null;

        app(CrearMovimiento::class)->ejecutar($datos, Auth::id());

        Session::flash('mensaje', 'Se ha copiado el Movimiento: ' . ucwords($datos['descripcion']));

        return $this->redirect(url('movimientos'));
    }

    #[Computed]
    public function catalogos(): array
    {
        $userId = Auth::id();
        $lista = fn ($modelo) => $modelo::where('user_id', $userId)->orderBy('descripcion')->get(['id', 'descripcion']);

        return [
            'tipoGastos' => $lista(TipoGasto::class),
            'categoriaGastos' => $lista(CategoriaGasto::class),
            'proveedores' => $lista(Proveedore::class),
            'medioPagos' => $lista(MedioPago::class),
            'estados' => Estado::orderBy('id')->get(['id', 'descripcion']),
        ];
    }

    /**
     * Nombre de cada participante del reparto: 1 = el usuario, 2..5 = los
     * invitados registrados en "Accesos" (campo user2_monto ... user5_monto).
     */
    #[Computed]
    public function participantes(): array
    {
        $user = Auth::user();
        $nombres = [1 => trim($user->name . ' (tú)')];

        $invitados = UserAcceso::join('users', 'users.id', '=', 'user_accesos.user_invitado_id')
            ->where('user_accesos.user_id', $user->id)
            ->get(['user_accesos.campo', 'users.name', 'users.apellido']);

        foreach ($invitados as $inv) {
            if (preg_match('/^user([2-5])_monto$/', $inv->campo, $m)) {
                $nombres[(int) $m[1]] = trim($inv->name . ' ' . $inv->apellido);
            }
        }

        for ($u = 2; $u <= 5; $u++) {
            $nombres[$u] ??= "Participante $u";
        }

        ksort($nombres);

        return $nombres;
    }

    private function mensajes(): array
    {
        return [
            'required' => 'Este campo es obligatorio.',
            'integer' => 'Debe ser un número entero.',
            'numeric' => 'Debe ser un número.',
            'min.numeric' => 'No puede ser negativo.',
            'between.numeric' => 'Debe estar entre :min y :max.',
            'max.string' => 'Máximo :max caracteres.',
            'exists' => 'La opción elegida no es válida.',
            'date' => 'Fecha no válida.',
            'date_format' => 'Usa el formato AAAA-MM.',
            'periodo_termino.after_or_equal' => 'Debe ser igual o posterior al período de inicio.',
        ];
    }

    private function atributos(): array
    {
        return [
            'descripcion' => 'descripción',
            'dia_vence' => 'día de vencimiento',
            'periodo_inicio' => 'período de inicio',
            'periodo_termino' => 'período de término',
        ];
    }

    private static function aMes($fecha): ?string
    {
        return $fecha ? Carbon::parse($fecha)->format('Y-m') : null;
    }

    /** 15000.0 => "15000", 33.5 => "33.5", null => "" */
    private static function numero($valor): string
    {
        if ($valor === null || $valor === '') {
            return '';
        }

        return rtrim(rtrim(number_format((float) $valor, 2, '.', ''), '0'), '.');
    }

    public function render()
    {
        return view('livewire.admin.movimiento.copiar');
    }
}
