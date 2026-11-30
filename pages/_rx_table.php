<?php /* Prescription grid; expects $rx. */ ?>
<table class="rx-table">
  <thead><tr><th></th><th>Sphère</th><th>Cylindre</th><th>Axe</th><th>Addition</th></tr></thead>
  <tbody>
    <tr><th><span class="eye">OD</span>Œil droit</th><td><?php echo diopter($rx['od_sphere']); ?></td><td><?php echo diopter($rx['od_cylindre']); ?></td>
        <td><?php echo $rx['od_axe'] !== null ? (int)$rx['od_axe'] . '°' : '—'; ?></td><td><?php echo diopter($rx['od_addition']); ?></td></tr>
    <tr><th><span class="eye">OG</span>Œil gauche</th><td><?php echo diopter($rx['og_sphere']); ?></td><td><?php echo diopter($rx['og_cylindre']); ?></td>
        <td><?php echo $rx['og_axe'] !== null ? (int)$rx['og_axe'] . '°' : '—'; ?></td><td><?php echo diopter($rx['og_addition']); ?></td></tr>
  </tbody>
</table>
<div class="rx-foot">
  <span>Écart pupillaire VL <strong><?php echo $rx['ecart_vl'] ? str_replace('.', ',', (float)$rx['ecart_vl']) . ' mm' : '—'; ?></strong></span>
  <span>VP <strong><?php echo $rx['ecart_vp'] ? str_replace('.', ',', (float)$rx['ecart_vp']) . ' mm' : '—'; ?></strong></span>
  <?php if ($rx['remarques']): ?><span class="muted"><?php echo h($rx['remarques']); ?></span><?php endif; ?>
</div>
