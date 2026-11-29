<?php
// Encodage
header('Content-Type: text/html; charset=utf-8');

// Inclure FPDF
require("../fpdf/fpdf.php");
require("../connexion.php");

// Requête
$r = "SELECT * FROM fournisseur ORDER BY idfournisseur";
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
$pdf = new PDF('L'); // Landscape because many columns
$pdf->AliasNbPages();
$pdf->AddPage();

// ===== Titre =====
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Liste des fournisseurs',0,1,'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,'Date : '.date("d/m/Y"),0,1,'R');
$pdf->Ln(5);

// ===== En-tête tableau =====
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(52,152,219);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(30,10,'ID',1,0,'C',true);
$pdf->Cell(45,10,'Nom',1,0,'C',true);
$pdf->Cell(45,10,'Responsable',1,0,'C',true);
$pdf->Cell(45,10,'Adresse',1,0,'C',true);
$pdf->Cell(35,10,'Ville',1,0,'C',true);
$pdf->Cell(35,10,'Telephone',1,0,'C',true);
$pdf->Cell(50,10,'Email',1,1,'C',true);

// ===== Données =====
$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(0,0,0);

while ($data = mysqli_fetch_assoc($res))
{
     $pdf->Cell(30,8,$data['idfournisseur'],1,0,'C');
    $pdf->Cell(45,8,$data['nom'],1,0,'L');
    $pdf->Cell(45,8,$data['responsable'],1,0,'L');
    $pdf->Cell(45,8,$data['adresse'],1,0,'L');
    $pdf->Cell(35,8,$data['ville'],1,0,'L');
    $pdf->Cell(35,8,$data['telephone'],1,0,'L');
    $pdf->Cell(50,8,$data['email'],1,1,'L');
}

// ===== Total =====
$pdf->Ln(5);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Nombre total de fournisseurs : '.$nombre,0,1,'L');

// Fermeture connexion
mysqli_close($con);

// Affichage PDF
$pdf->Output('I', 'fournisseur_list.pdf');
exit;
?>