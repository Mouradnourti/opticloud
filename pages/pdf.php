<?php
/* Printable documents with FPDF: quote / invoice, prescription and catalogue lists. */
require dirname(__FILE__) . '/../fpdf/fpdf.php';

class OptiPdf extends FPDF
{
    var $docTitle = '';
    var $docRef = '';

    function Header()
    {
        $this->SetFillColor(37, 99, 235);
        $this->Rect(0, 0, $this->GetPageWidth(), 4, 'F');
        $this->SetXY(14, 12);
        $this->SetFont('Helvetica', 'B', 17);
        $this->SetTextColor(15, 23, 42);
        $this->Cell(100, 8, pdf_text(shop('name')), 0, 2);
        $this->SetFont('Helvetica', '', 8.5);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(100, 4.5, pdf_text(shop('tagline')), 0, 2);
        $this->Cell(100, 4.5, pdf_text(shop('address')), 0, 2);
        $this->Cell(100, 4.5, pdf_text('Tél. ' . shop('phone') . ' · ' . shop('email')), 0, 2);
        $w = $this->GetPageWidth();
        $this->SetXY($w - 94, 12);
        $this->SetFont('Helvetica', 'B', 15);
        $this->SetTextColor(37, 99, 235);
        $this->Cell(80, 8, pdf_text($this->docTitle), 0, 2, 'R');
        $this->SetFont('Helvetica', '', 9);
        $this->SetTextColor(71, 85, 105);
        $this->MultiCell(80, 4.6, pdf_text($this->docRef), 0, 'R');
        $this->SetDrawColor(226, 232, 240);
        $this->Line(14, 38, $w - 14, 38);
        $this->SetY(44);
    }

    function Footer()
    {
        $this->SetY(-14);
        $this->SetFont('Helvetica', '', 7.5);
        $this->SetTextColor(148, 163, 184);
        $this->Cell(0, 5, pdf_text(shop('name') . ' · ICE ' . shop('ice') . ' · Document généré le ' . date('d/m/Y à H:i')), 0, 0, 'L');
        $this->Cell(0, 5, 'Page ' . $this->PageNo() . ' / {nb}', 0, 0, 'R');
    }

    function Label($text)
    {
        $this->SetFont('Helvetica', 'B', 7.5);
        $this->SetTextColor(100, 116, 139);
        $this->Cell(0, 5, pdf_text(mb_strtoupper($text, 'UTF-8')), 0, 1);
        $this->SetTextColor(15, 23, 42);
    }

    function TableHead($cols)
    {
        $this->SetFillColor(241, 245, 249);
        $this->SetDrawColor(226, 232, 240);
        $this->SetTextColor(71, 85, 105);
        $this->SetFont('Helvetica', 'B', 8.5);
        foreach ($cols as $c) $this->Cell($c[1], 8, pdf_text($c[0]), 0, 0, isset($c[2]) ? $c[2] : 'L', true);
        $this->Ln();
        $this->SetTextColor(15, 23, 42);
        $this->SetFont('Helvetica', '', 9);
    }
}

$type = get('type');
$pdf = new OptiPdf($type == 'list' ? 'L' : 'P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->SetMargins(14, 14, 14);
$pdf->SetAutoPageBreak(true, 20);
$pdf->SetTitle('Opti Cloud');
$filename = 'opticloud.pdf';

if ($type == 'order') {
    $o = order_get((int)get('id'));
    if (!$o) throw new ValidationException('Commande introuvable.');
    $t = order_totals($o);
    $quote = $o['statut'] == 'devis';
    $pdf->docTitle = $quote ? 'DEVIS' : 'FACTURE';
    $pdf->docRef = $o['numero'] . "\nDate : " . fr_date($o['date_commande']) . ($quote ? "\nValable 30 jours" : '');
    $pdf->AddPage();
    $filename = $o['numero'] . '.pdf';

    $y = $pdf->GetY();
    $pdf->Label('Patient');
    $pdf->SetFont('Helvetica', 'B', 11);
    $pdf->Cell(90, 6, pdf_text($o['prenom'] . ' ' . $o['nom']), 0, 1);
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->Cell(90, 5, pdf_text(trim($o['adresse'] . ', ' . $o['ville'], ', ')), 0, 1);
    $pdf->Cell(90, 5, pdf_text('Tél. ' . $o['telephone']), 0, 1);
    if ($o['mutuelle']) $pdf->Cell(90, 5, pdf_text('Mutuelle : ' . $o['mutuelle'] . ($o['numero_adherent'] ? ' · ' . $o['numero_adherent'] : '')), 0, 1);
    $endLeft = $pdf->GetY();
    if ($o['idordonnance']) {
        $rx = db_row('SELECT * FROM ordonnance WHERE id = ?', array($o['idordonnance']));
        $pdf->SetXY(110, $y);
        $pdf->Label('Ordonnance du ' . fr_date($rx['date_ordonnance']));
        $pdf->SetX(110);
        $pdf->SetFont('Helvetica', '', 8.5);
        foreach (array('od' => 'OD', 'og' => 'OG') as $e => $lbl) {
            $pdf->SetX(110);
            $pdf->Cell(86, 5, pdf_text($lbl . ' : ' . diopter($rx[$e . '_sphere']) . ($rx[$e . '_cylindre'] ? ' (' . diopter($rx[$e . '_cylindre']) . ' à ' . $rx[$e . '_axe'] . '°)' : '') . ($rx[$e . '_addition'] ? '  Add ' . diopter($rx[$e . '_addition']) : '')), 0, 1);
        }
        $pdf->SetX(110);
        $pdf->Cell(86, 5, pdf_text('Écart pupillaire : ' . ($rx['ecart_vl'] ? str_replace('.', ',', (float)$rx['ecart_vl']) . ' mm' : '-') . ' · ' . $rx['prescripteur']), 0, 1);
    }
    $pdf->SetY(max($endLeft, $pdf->GetY()) + 8);

    $cols = array(array('Désignation', 104), array('Qté', 16, 'C'), array('Prix unitaire', 30, 'R'), array('Total', 32, 'R'));
    $pdf->TableHead($cols);
    foreach (order_lines($o) as $l) {
        $pdf->SetFont('Helvetica', 'B', 9);
        $pdf->Cell(104, 6, pdf_text($l[0]), 0, 0);
        $pdf->SetFont('Helvetica', '', 9);
        $pdf->Cell(16, 6, $l[2], 0, 0, 'C');
        $pdf->Cell(30, 6, pdf_text(money($l[3])), 0, 0, 'R');
        $pdf->Cell(32, 6, pdf_text(money($l[2] * $l[3])), 0, 1, 'R');
        $pdf->SetFont('Helvetica', '', 8);
        $pdf->SetTextColor(100, 116, 139);
        $pdf->Cell(104, 4.5, pdf_text($l[1]), 'B', 0);
        $pdf->Cell(78, 4.5, '', 'B', 1);
        $pdf->SetTextColor(15, 23, 42);
        $pdf->Ln(1);
    }
    $pdf->Ln(4);
    $lines = array(array('Total brut', money($t['gross'])));
    if ($t['remise'] > 0) $lines[] = array('Remise', '- ' . money($t['remise']));
    $lines[] = array('Total TTC', money($t['net']), true);
    if ($t['mutuelle'] > 0) $lines[] = array('Part mutuelle', '- ' . money($t['mutuelle']));
    $lines[] = array('À la charge du patient', money($t['patient']));
    if (!$quote) {
        $lines[] = array('Déjà réglé', money($t['paid']));
        $lines[] = array('Reste à payer', $t['due'] > 0.009 ? money($t['due']) : 'Soldé', true);
    }
    foreach ($lines as $l) {
        $pdf->SetX(110);
        $strong = !empty($l[2]);
        $pdf->SetFont('Helvetica', $strong ? 'B' : '', $strong ? 10.5 : 9);
        if ($strong) { $pdf->SetFillColor(239, 246, 255); }
        $pdf->Cell(52, 7, pdf_text($l[0]), 0, 0, 'L', $strong);
        $pdf->Cell(34, 7, pdf_text($l[1]), 0, 1, 'R', $strong);
    }
    $payments = db_all('SELECT * FROM paiement WHERE idcommande = ? ORDER BY date_paiement', array($o['id']));
    if ($payments && !$quote) {
        $pdf->Ln(6);
        $pdf->Label('Règlements');
        $pdf->SetFont('Helvetica', '', 9);
        foreach ($payments as $p) $pdf->Cell(0, 5, pdf_text(fr_date($p['date_paiement']) . ' · ' . $p['mode'] . ' · ' . money($p['montant'])), 0, 1);
    }
    $pdf->Ln(8);
    $pdf->SetFont('Helvetica', 'I', 8);
    $pdf->SetTextColor(100, 116, 139);
    $pdf->MultiCell(0, 4.5, pdf_text($quote
        ? 'Devis établi conformément à l’ordonnance présentée. Les verres sont commandés après acceptation du devis et versement d’un acompte.'
        : 'Merci de votre confiance. Équipement garanti 2 ans contre les défauts de fabrication ; ajustages gratuits en magasin.'));
} elseif ($type == 'rx') {
    $rx = db_row('SELECT o.*, p.prenom, p.nom, p.date_naissance FROM ordonnance o JOIN patient p ON p.id = o.idpatient WHERE o.id = ?', array((int)get('id')));
    if (!$rx) throw new ValidationException('Ordonnance introuvable.');
    $pdf->docTitle = 'ORDONNANCE';
    $pdf->docRef = 'Date : ' . fr_date($rx['date_ordonnance']) . "\n" . $rx['prescripteur'];
    $pdf->AddPage();
    $filename = 'ordonnance-' . $rx['id'] . '.pdf';
    $pdf->Label('Patient');
    $pdf->SetFont('Helvetica', 'B', 12);
    $pdf->Cell(0, 7, pdf_text($rx['prenom'] . ' ' . $rx['nom'] . ($rx['date_naissance'] ? ' · ' . age($rx['date_naissance']) . ' ans' : '')), 0, 1);
    $pdf->SetFont('Helvetica', '', 9);
    $pdf->Cell(0, 5, pdf_text(rx_summary($rx)), 0, 1);
    $pdf->Ln(6);
    $cols = array(array('', 40), array('Sphère', 35, 'C'), array('Cylindre', 35, 'C'), array('Axe', 35, 'C'), array('Addition', 37, 'C'));
    $pdf->TableHead($cols);
    foreach (array('od' => 'Œil droit (OD)', 'og' => 'Œil gauche (OG)') as $e => $lbl) {
        $pdf->SetFont('Helvetica', 'B', 10);
        $pdf->Cell(40, 10, pdf_text($lbl), 'B');
        $pdf->SetFont('Helvetica', '', 11);
        $pdf->Cell(35, 10, pdf_text(diopter($rx[$e . '_sphere'])), 'B', 0, 'C');
        $pdf->Cell(35, 10, pdf_text(diopter($rx[$e . '_cylindre'])), 'B', 0, 'C');
        $pdf->Cell(35, 10, pdf_text($rx[$e . '_axe'] !== null ? $rx[$e . '_axe'] . '°' : '—'), 'B', 0, 'C');
        $pdf->Cell(37, 10, pdf_text(diopter($rx[$e . '_addition'])), 'B', 1, 'C');
    }
    $pdf->Ln(5);
    $pdf->SetFont('Helvetica', '', 9.5);
    $pdf->Cell(0, 6, pdf_text('Écart pupillaire : VL ' . ($rx['ecart_vl'] ? str_replace('.', ',', (float)$rx['ecart_vl']) . ' mm' : '—') . ' · VP ' . ($rx['ecart_vp'] ? str_replace('.', ',', (float)$rx['ecart_vp']) . ' mm' : '—')), 0, 1);
    if ($rx['remarques']) { $pdf->Ln(3); $pdf->Label('Remarques'); $pdf->SetFont('Helvetica', '', 9.5); $pdf->MultiCell(0, 5, pdf_text($rx['remarques'])); }
} elseif ($type == 'list') {
    $spec = entity_spec(get('e'));
    $rows = db_all($spec['list_sql']);
    $pdf->docTitle = mb_strtoupper($spec['title'], 'UTF-8');
    $pdf->docRef = count($rows) . ' éléments' . "\nAu " . date('d/m/Y');
    $pdf->AddPage();
    $filename = 'opticloud-' . $spec['key'] . '.pdf';
    $usable = $pdf->GetPageWidth() - 28;
    $weights = array();
    foreach ($spec['columns'] as $c) $weights[] = in_array($c[2], array('title', 'muted')) ? 2.4 : (in_array($c[2], array('email', 'text', 'chip')) ? 1.4 : 1);
    $unit = $usable / array_sum($weights);
    $cols = array();
    foreach ($spec['columns'] as $i => $c) $cols[] = array($c[1], $weights[$i] * $unit, in_array($c[2], array('money', 'int', 'margin', 'stock', 'indice')) ? 'R' : 'L');
    $pdf->TableHead($cols);
    $fill = false;
    foreach ($rows as $r) {
        $pdf->SetFillColor(248, 250, 252);
        foreach ($spec['columns'] as $i => $c) {
            $text = entity_cell_text($c, $r);
            if ($c[2] == 'title' && isset($c[3]) && !empty($r[$c[3]])) $text = $r[$c[3]] . ' ' . $text;
            while ($pdf->GetStringWidth(pdf_text($text)) > $cols[$i][1] - 2 && mb_strlen($text, 'UTF-8') > 3) $text = mb_substr($text, 0, -2, 'UTF-8') . '…';
            $pdf->Cell($cols[$i][1], 7, pdf_text($text), 0, 0, $cols[$i][2], $fill);
        }
        $pdf->Ln();
        $fill = !$fill;
    }
} else {
    throw new ValidationException('Document inconnu.');
}
$pdf->Output('I', $filename);
exit;
