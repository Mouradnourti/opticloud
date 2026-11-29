<?php
// Encodage
header('Content-Type: text/html; charset=utf-8');

// Inclure FPDF (au-dessus du dossier courant)
require("../fpdf/fpdf.php");
require("../connexion.php");

// Requête
$r = "SELECT * FROM  marque ORDER BY idmarque";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);

// Création classe personnalisée pour Footer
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
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// ===== Titre =====
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0,10,'Liste des marque',0,1,'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,'Date : '.date("d/m/Y"),0,1,'R');
$pdf->Ln(5);

// ===== En-tête tableau =====
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(52, 152, 219); // Bleu moderne
$pdf->SetTextColor(255,255,255);

$pdf->Cell(20,10,'ID',1,0,'C',true);
$pdf->Cell(40,10,'Nom',1,0,'C',true);
$pdf->Cell(40,10,'Pays',1,0,'C',true);
$pdf->Cell(90,10,'Description',1,1,'C',true);

// ===== Données =====
$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(0,0,0);

while ($data = mysqli_fetch_assoc($res))
{
    $pdf->Cell(20,8,$data['idmarque'],1,0,'C');
    $pdf->Cell(40,8,$data['nom'],1,0,'L');
    $pdf->Cell(40,8,$data['pays'],1,0,'L');
    $pdf->Cell(90,8,$data['description'],1,1,'L');
     
}

// ===== Total =====
$pdf->Ln(5);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Nombre total de  marque : '.$nombre,0,1,'L');

// Fermeture connexion
mysqli_close($con);

// Affichage PDF
$pdf->Output('I', 'marque_list.pdf');
exit;
?>