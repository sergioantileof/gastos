<?php

namespace App\Exports;

use App\Models\Movimiento;
use App\Models\MovimientoDetalle;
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

class DetalleMovimientoExport implements FromCollection, WithHeadings, WithColumnFormatting, WithTitle, WithProperties, WithColumnWidths, WithStyles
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
        return "Movimientos de Gastos";
    }

 	public function properties(): array
    {
        return [
            'creator'        => "App Gastos",
            'lastModifiedBy' => "App Gastos",
            'title'          => "Reporte Movimientos de Gastos",
            'description'    => "Movimientos de Gastos",
            'subject'        => "Movimientos de Gastos",
            'keywords'       => "Reporte,Movimientos,Gastos",
            'category'       => "Reporte Movimientos de Gastos",
            'manager'        => "Sergio Antileo",
            'company'        => "Sergio Antileo",
        ];
    }

	public function columnWidths(): array
    {
        return [
            'A' => 40,
            'B' => 18,
            'C' => 18,
            'D' => 30,
            'E' => 18,
            'F' => 15,
            'G' => 12,
            'H' => 15,
			'I' => 15,
			'J' => 15,
			'K' => 15,
			'L' => 15,
			'M' => 15,
			'N' => 15,
			'O' => 15,
			'P' => 15,
			'Q' => 15,
			'R' => 15,
			'S' => 15,
			'T' => 10,
			'U' => 10,
        ];
    }

	public function styles(Worksheet $sheet)
    {

    	$sheet->getStyle("A1:U1")->getFont()->setBold(true)->setSize(12);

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
			 "Movimiento" //A
			,"Tipo Gasto" //B
			,"Categoria" //C
			,"Proveedor" //D
			,"Medio Pago" //E
			,"Fecha" //F
			,"Periodo" //G
			,"Total" //H
			,"MontoUser1" //I
			,"MontoUser2" //J
			,"MontoUser3" //K
			,"MontoUser4" //L
			,"MontoUser5" //M
			,"PorcentUser1" //N
			,"PorcentUser2" //O
			,"PorcentUser3" //P
			,"PorcentUser4" //Q
			,"PorcentUser5"	 //R
			,"Estado" //S
			,"IdDet" //T
			,"IdMov" //U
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

        $movimientos = MovimientoDetalle::leftJoin("movimientos", "movimientos.id", "movimiento_detalles.movimiento_id")
                            ->leftJoin("estados", "estados.id", "movimiento_detalles.estado_id")
							->leftJoin("tipo_gastos", "tipo_gastos.id", "movimientos.tipo_gasto_id")
							->leftJoin("categoria_gastos", "categoria_gastos.id", "movimientos.categoria_gasto_id")
							->leftJoin("proveedores", "proveedores.id", "movimientos.proveedor_id")
							->leftJoin("medio_pagos", "medio_pagos.id", "movimientos.medio_pago_id")
							->select(
								 DB::Raw("UPPER(movimientos.descripcion) as mov_descripcion")
								,DB::Raw("UPPER(tipo_gastos.descripcion) as mov_tipo_gasto")
								,DB::Raw("UPPER(categoria_gastos.descripcion) as mov_categoria")
								,DB::Raw("UPPER(proveedores.descripcion) as mov_proveedor")
								,DB::Raw("UPPER(medio_pagos.descripcion) as mov_medio_pago")
								,DB::Raw("TO_CHAR(movimientos.fecha, 'DD-MMM-YYYY') as mov_fecha")
								,DB::Raw("TO_CHAR(movimiento_detalles.periodo, 'YYYYMM') as det_periodo")
								,"movimiento_detalles.total as mov_total"
								,"movimiento_detalles.user1_monto as mov_montoUser1"
								,"movimiento_detalles.user2_monto as mov_montoUser2"
								,"movimiento_detalles.user3_monto as mov_montoUser3"
								,"movimiento_detalles.user4_monto as mov_montoUser4"
								,"movimiento_detalles.user5_monto as mov_montoUser5"
								,"movimiento_detalles.user1_porcentaje as mov_porcentUser1"
								,"movimiento_detalles.user2_porcentaje as mov_porcentUser2"
								,"movimiento_detalles.user3_porcentaje as mov_porcentUser3"
								,"movimiento_detalles.user4_porcentaje as mov_porcentUser4"
								,"movimiento_detalles.user5_porcentaje as mov_porcentUser5"	
								,DB::Raw("UPPER(estados.descripcion) as det_estado")
								,"movimiento_detalles.id as id_det"
								,"movimientos.id as id_mov"	
							)
							->where("movimiento_detalles.periodo", ">=", $datos['periodo_inicio'])
							->where("movimiento_detalles.periodo", "<=", $datos['periodo_termino'])
							->where("movimientos.user_id", "=", $this->userId)
                            ->orderBy("movimiento_detalles.id", "asc")
                            ->get();

        return $movimientos;

    }
}