<?php
// Encodage
header('Content-Type: text/html; charset=utf-8');

// Inclure FPDF
require("../fpdf/fpdf.php");
require("../connexion.php");

// Requête
$r = "SELECT * FROM lentille ORDER BY idlentille";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);

// Classe PDF Footer
class PDF extends FPDF
{
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',9);
        $this->Cell(0,10,'Page '.$this->PageNo().' / {nb}',0,0,'C');
    }
}

// Création PDF
$pdf = new PDF('L');
$pdf->AliasNbPages();
$pdf->AddPage();

// ===== Titre =====
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Liste des lentilles',0,1,'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,'Date : '.date("d/m/Y"),0,1,'R');
$pdf->Ln(5);

// ===== En-tête tableau =====
$pdf->SetFont('Arial','B',10);
$pdf->SetFillColor(52,152,219);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(20,10,'ID',1,0,'C',true);
$pdf->Cell(30,10,'Nom',1,0,'C',true);
$pdf->Cell(25,10,'Marque',1,0,'C',true);
$pdf->Cell(25,10,'Type',1,0,'C',true);
$pdf->Cell(30,10,'Materiau',1,0,'C',true);
$pdf->Cell(25,10,'Correction',1,0,'C',true);
$pdf->Cell(20,10,'Couleur',1,0,'C',true);
$pdf->Cell(20,10,'Diam',1,0,'C',true);
$pdf->Cell(20,10,'Rayon',1,0,'C',true);
$pdf->Cell(20,10,'P.Min',1,0,'C',true);
$pdf->Cell(20,10,'P.Max',1,0,'C',true);
$pdf->Cell(20,10,'Prix',1,0,'C',true);
$pdf->Cell(20,10,'Stock',1,0,'C',true);
$pdf->Cell(25,10,'Fourn.',1,1,'C',true);

// ===== Données =====
$pdf->SetFont('Arial','',8);
$pdf->SetTextColor(0,0,0);

while ($data = mysqli_fetch_assoc($res))
{
    $pdf->Cell(20,8,$data['idlentille'],1,0,'C');
    $pdf->Cell(30,8,$data['nom'],1,0,'L');
    $pdf->Cell(25,8,$data['marque'],1,0,'L');
    $pdf->Cell(25,8,$data['type'],1,0,'L');
    $pdf->Cell(30,8,$data['materiau'],1,0,'L');
    $pdf->Cell(25,8,$data['correction'],1,0,'L');
    $pdf->Cell(20,8,$data['couleur'],1,0,'L');
    $pdf->Cell(20,8,$data['diametre'],1,0,'L');
    $pdf->Cell(20,8,$data['rayon_courbure'],1,0,'L');
    $pdf->Cell(20,8,$data['puissance_min'],1,0,'L');
    $pdf->Cell(20,8,$data['puissance_max'],1,0,'L');
    $pdf->Cell(20,8,$data['prix'],1,0,'L');
    $pdf->Cell(20,8,$data['stock'],1,0,'L');
    $pdf->Cell(25,8,$data['idfournisseur'],1,1,'L');
}

// ===== Total =====
$pdf->Ln(5);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Nombre total de lentilles : '.$nombre,0,1,'L');

// Fermeture connexion
mysqli_close($con);

// Affichage PDF
$pdf->Output('I', 'lentille_list.pdf');
exit;
?>