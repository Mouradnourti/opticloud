<?php
// Encodage
header('Content-Type: text/html; charset=utf-8');

// Inclure FPDF
require("../fpdf/fpdf.php");
require("../connexion.php");

// Requête
$r = "SELECT * FROM verre ORDER BY code_verre";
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
$pdf->Cell(0,10,'Liste des verres',0,1,'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,'Date : '.date("d/m/Y"),0,1,'R');
$pdf->Ln(5);

// ===== En-tête tableau =====
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor(52,152,219);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(30,10,'Code',1,0,'C',true);
$pdf->Cell(40,10,'Nom',1,0,'C',true);
$pdf->Cell(35,10,'Type',1,0,'C',true);
$pdf->Cell(25,10,'Indice',1,0,'C',true);
$pdf->Cell(40,10,'Traitement',1,0,'C',true);
$pdf->Cell(25,10,'Prix',1,0,'C',true);
$pdf->Cell(35,10,'Fournisseur',1,0,'C',true);
$pdf->Cell(60,10,'Description',1,1,'C',true);

// ===== Données =====
$pdf->SetFont('Arial','',10);
$pdf->SetTextColor(0,0,0);

while ($data = mysqli_fetch_assoc($res))
{
    $pdf->Cell(30,8,$data['code_verre'],1,0,'C');
    $pdf->Cell(40,8,$data['nom'],1,0,'L');
    $pdf->Cell(35,8,$data['type_verre'],1,0,'L');
    $pdf->Cell(25,8,$data['indice'],1,0,'C');
    $pdf->Cell(40,8,$data['traitement'],1,0,'L');
    $pdf->Cell(25,8,$data['prix'],1,0,'C');
    $pdf->Cell(35,8,$data['code_fournisseur'],1,0,'C');
    $pdf->Cell(60,8,$data['description'],1,1,'L');
}

// ===== Total =====
$pdf->Ln(5);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Nombre total de verres : '.$nombre,0,1,'L');

// Fermeture connexion
mysqli_close($con);

// Affichage PDF
$pdf->Output('I', 'verre_list.pdf');
exit;
?>