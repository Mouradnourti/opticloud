<?php
header('Content-Type: text/html; charset=utf-8');

require("../fpdf/fpdf.php");
require("../connexion.php");

// Requête MONTURE
$r = "SELECT * FROM monture ORDER BY idmonture";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);

// PDF class
class PDF extends FPDF
{
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',9);
        $this->Cell(0,10,'Page '.$this->PageNo().' / {nb}',0,0,'C');
    }
}

// Create PDF
$pdf = new PDF('L');
$pdf->AliasNbPages();
$pdf->AddPage();

// Title
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Liste des montures',0,1,'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,'Date : '.date("d/m/Y"),0,1,'R');
$pdf->Ln(5);

// Header
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(52,152,219);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(20,10,'ID',1,0,'C',true);
$pdf->Cell(25,10,'Ref',1,0,'C',true);
$pdf->Cell(35,10,'Modele',1,0,'C',true);
$pdf->Cell(25,10,'Couleur',1,0,'C',true);
$pdf->Cell(30,10,'Materiau',1,0,'C',true);
$pdf->Cell(25,10,'Genre',1,0,'C',true);
$pdf->Cell(25,10,'Prix',1,0,'C',true);
$pdf->Cell(25,10,'Stock',1,0,'C',true);
$pdf->Cell(30,10,'Marque',1,0,'C',true);
$pdf->Cell(30,10,'Fourn.',1,0,'C',true);
$pdf->Cell(30,10,'Cat.',1,1,'C',true);

// Data
$pdf->SetFont('Arial','',9);
$pdf->SetTextColor(0,0,0);

while ($data = mysqli_fetch_assoc($res))
{
    $pdf->Cell(20,8,$data['idmonture'],1,0,'C');
    $pdf->Cell(25,8,$data['reference'],1,0,'L');
    $pdf->Cell(35,8,$data['modele'],1,0,'L');
    $pdf->Cell(25,8,$data['couleur'],1,0,'L');
    $pdf->Cell(30,8,$data['materiau'],1,0,'L');
    $pdf->Cell(25,8,$data['genre'],1,0,'L');
    $pdf->Cell(25,8,$data['prix'],1,0,'L');
    $pdf->Cell(25,8,$data['stock'],1,0,'L');
    $pdf->Cell(30,8,$data['idmarque'],1,0,'C');
    $pdf->Cell(30,8,$data['idfournisseur'],1,0,'C');
    $pdf->Cell(30,8,$data['idcategorie'],1,1,'C');
}

// Total
$pdf->Ln(5);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Nombre total de montures : '.$nombre,0,1,'L');

mysqli_close($con);

$pdf->Output('I', 'monture_list.pdf');
exit;
?>