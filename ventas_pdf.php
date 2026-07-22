<?php
session_start();
require 'conexion.php';
require 'libs/fpdf/fpdf.php';

$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');

$sql = "SELECT
            v.id_venta,
            u.nombre AS usuario,
            m.nombre AS medicamento,
            v.cantidad,
            v.precio_unit,
            v.total,
            v.fecha_venta
        FROM ventas v
        INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
        INNER JOIN medicamentos m ON v.id_medicamento = m.id_medicamento
        WHERE DATE(v.fecha_venta) = '$fecha'
        ORDER BY v.fecha_venta ASC";

$resultado = $conn->query($sql);

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'Farmacia Bisang',0,1,'C');

$pdf->SetFont('Arial','',12);
$pdf->Cell(190,8,'Reporte de Ventas del Dia',0,1,'C');
$pdf->Cell(190,8,'Fecha: '.date('d/m/Y', strtotime($fecha)),0,1,'C');

$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);

$pdf->Cell(45,8,'Medicamento',1);
$pdf->Cell(30,8,'Usuario',1);
$pdf->Cell(20,8,'Cant.',1);
$pdf->Cell(35,8,'Precio',1);
$pdf->Cell(35,8,'Total',1);
$pdf->Cell(25,8,'Hora',1);

$pdf->Ln();

$pdf->SetFont('Arial','',9);

$totalGeneral = 0;

while($fila = $resultado->fetch_assoc()){

    $pdf->Cell(45,8,utf8_decode($fila['medicamento']),1);
    $pdf->Cell(30,8,utf8_decode($fila['usuario']),1);
    $pdf->Cell(20,8,$fila['cantidad'],1);
    $pdf->Cell(35,8,'$ '.number_format($fila['precio_unit'],2),1);
    $pdf->Cell(35,8,'$ '.number_format($fila['total'],2),1);
    $pdf->Cell(25,8,date('H:i',strtotime($fila['fecha_venta'])),1);

    $pdf->Ln();

    $totalGeneral += $fila['total'];
}

$pdf->SetFont('Arial','B',11);

$pdf->Cell(130,10,'TOTAL DEL DIA',1);
$pdf->Cell(60,10,'$ '.number_format($totalGeneral,2),1);

$pdf->Output();
?>