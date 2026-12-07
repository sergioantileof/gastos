<?php

namespace App\Exports;

use App\Models\Ingreso;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithProperties;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Illuminate\Support\Facades\DB;

class DetalleIngresosExport implements FromCollection, WithHeadings, WithColumnFormatting, WithTitle, WithProperties, WithColumnWidths, WithStyles
{
	public $datos = NULL;
	public int $userId;

	// El userId lo entrega el controlador (Auth::id()); ya no se lee del formulario.
	public function __construct(array $datos, int $userId){

		$this->datos = $datos;
		$this->userId = $userId;

	}

    public function title(): string
    {
        return "Movimientos de Ingresos";
    }

 	public function properties(): array
    {
        return [
            'creator'        => "App Gastos",
            'lastModifiedBy' => "App Gastos",
            'title'          => "Reporte Movimientos de Ingresos",
            'description'    => "Movimientos de Ingresos",
            'subject'        => "Movimientos de Ingresos",
            'keywords'       => "Reporte,Movimientos,Ingresos",
            'category'       => "Reporte Movimientos de Ingresos",
            'manager'        => "Sergio Antileo",
            'company'        => "Sergio Antileo",
        ];
    }

	public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 25,
            'C' => 25,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 15,
			'H' => 10,
        ];
    }

	public function styles(Worksheet $sheet)
    {

    	$sheet->getStyle("A1:H1")->getFont()->setBold(true)->setSize(12);

/*
        return [
            // Style the first row as bold text.
            //1    => ['font' => ['bold' => true]],

            // Styling a specific cell by coordinate.
            "A1:M1" => ["font" => ["bold" => true, "size" => 12]],

            // Styling an entire column.
//            'C'  => ['font' => ['size' => 11]],
        ];
 */
    }

	public function headings(): array
    {

        return [
			 "Ingreso" //A
			,"Tipo Ingreso" //B
			,"Proveedor" //C
			,"Fecha" //D
			,"Periodo" //E
			,"Total" //F
			,"Estado" //G
			,"IdIng" //H
        ];

    }

    public function columnFormats(): array
    {
        return [
            'A' => NumberFormat::FORMAT_GENERAL,
//            'B' => NumberFormat::FORMAT_GENERAL,
//            'C' => NumberFormat::FORMAT_GENERAL,
//            'D' => NumberFormat::FORMAT_GENERAL,
//            'E' => NumberFormat::FORMAT_GENERAL,
//            'F' => NumberFormat::FORMAT_GENERAL,
//            'G' => NumberFormat::FORMAT_GENERAL,
//            'H' => NumberFormat::FORMAT_GENERAL,
//            'I' => NumberFormat::FORMAT_GENERAL,
//            'J' => NumberFormat::FORMAT_GENERAL,
//            'K' => NumberFormat::FORMAT_GENERAL,
//            'L' => NumberFormat::FORMAT_GENERAL,
//            'M' => NumberFormat::FORMAT_GENERAL,
        ];
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {

    	//dd($this->datos);
    	$datos = $this->datos;

        $ingresos = Ingreso::leftJoin("tipo_ingresos", "tipo_ingresos.id", "ingresos.tipo_ingreso_id")
                            ->leftJoin("estados", "estados.id", "ingresos.estado_id")
							->leftJoin("proveedores", "proveedores.id", "ingresos.proveedor_id")
							->select(
								 DB::Raw("UPPER(ingresos.descripcion) as ing_descripcion")
								,DB::Raw("UPPER(tipo_ingresos.descripcion) as tipo_ingreso")
								,DB::Raw("UPPER(proveedores.descripcion) as proveedor")
								,DB::Raw("TO_CHAR(ingresos.created_at, 'DD-MM-YYYY') as ing_fecha")
								,DB::Raw("TO_CHAR(ingresos.periodo_inicio, 'YYYYMM') as ing_periodo")
								,"ingresos.total as mov_total"
								,DB::Raw("UPPER(estados.descripcion) as ing_estado")
								,"ingresos.id as ing_id"
							)
							->where("ingresos.periodo_inicio", ">=", $datos['periodo_inicio'])
							->where("ingresos.periodo_inicio", "<=", $datos['periodo_termino'])
							->where("ingresos.user_id", "=", $this->userId)
                            ->orderBy("ingresos.id", "asc")
                            ->get();

        return $ingresos;

    }
}