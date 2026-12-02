<?php
/* Logos : logo du CSC (en-tête, pied de page, écusson, icône d'onglet) et logos des équipes */
require __DIR__ . '/inc/bootstrap.php';
require __DIR__ . '/inc/medias_common.php';
$admin = require_login();
if (!reglages_ready()) medias_missing_page(tr('Logos'), $admin);

/* Emplacements du logo du CSC : [titre, explication, largeur max, hauteur max, carré ?] */
$SLOTS = [
    'header'  => [tr('Header logo'), tr('At the top of every page, on a white background. A wide logo (crest + name) works best, e.g. 533 × 108.'), 800, 200, false],
    'footer'  => [tr('Footer logo'), tr('At the bottom of every page, on a dark background: use a light or white version.'), 800, 200, false],
    'crest'   => [tr('Crest'), tr('The CSC badge alone: used in the matches, the standings and this admin area.'), 400, 400, false],
    'favicon' => [tr('Browser tab icon'), tr('Small icon shown in the browser tab. It is automatically turned into a 128 × 128 square.'), 128, 128, true],
];
$CLUBS = require dirname(__DIR__) . '/Data/clubs.php';   // logos actuels (avec ceux déjà remplacés)
$saved = reglage_get('logos') ?? [];
$saved['clubs'] = is_array($saved['clubs'] ?? null) ? $saved['clubs'] : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $slot = (string)($_POST['slot'] ?? '');
    $club = str_starts_with($slot, 'club:') ? substr($slot, 5) : null;
    if ($club !== null ? ($club === 'CSC' || !isset($CLUBS[$club])) : !isset($SLOTS[$slot])) redirect('logos.php');
    $label = $club !== null ? admin_club($CLUBS, $club) : $SLOTS[$slot][0];
    $old = $club !== null ? ($saved['clubs'][$club] ?? '') : ($saved[$slot] ?? '');
    $new = $old;

    if (($_POST['action'] ?? '') === 'reset') {
        $new = '';
    } else {
        try {
            [$mw, $mh, $sq] = $club !== null ? [200, 200, false] : [$SLOTS[$slot][2], $SLOTS[$slot][3], $SLOTS[$slot][4]];
            $up = !empty($_FILES['logo']) ? save_logo_image($_FILES['logo'], $mw, $mh, $sq) : null;
            if (!$up) { flash('warning', tr('Choose an image first.')); redirect('logos.php#' . str_replace(':', '-', $slot)); }
            $new = $up;
        } catch (RuntimeException $ex) {
            flash('danger', $label . ': ' . $ex->getMessage());
            redirect('logos.php#' . str_replace(':', '-', $slot));
        }
    }
    if ($club !== null) { if ($new === '') unset($saved['clubs'][$club]); else $saved['clubs'][$club] = $new; }
    else { if ($new === '') unset($saved[$slot]); else $saved[$slot] = $new; }
    reglage_set('logos', $saved);
    if ($old !== '' && $old !== $new) delete_uploaded_image($old);
    flash('success', $new === '' ? tr('%s: original logo restored.', $label) : tr('%s: new logo saved. It is already visible on the site.', $label));
    redirect('logos.php#' . str_replace(':', '-', $slot));
}

/** Chemin utilisable depuis admin/ (les logos d'équipes peuvent être des adresses https://) */
$src = fn(string $p) => preg_match('#^https?://#', $p) ? $p : '../' . $p;

/** Formulaire d'envoi + bouton « logo d'origine » pour un emplacement */
function logo_forms(string $slot, bool $custom, string $label): void { ?>
  <form method="post" enctype="multipart/form-data" class="adm-logo-up">
    <?= csrf_field() ?><input type="hidden" name="slot" value="<?= e($slot) ?>">
    <input type="file" name="logo" accept="image/png,image/webp,image/jpeg" class="form-control-file" required aria-label="<?= e(tr('New logo for %s', $label)) ?>">
    <button class="btn adm-btn btn-sm" type="submit"><i class="fas fa-upload"></i> <?= e(tr('Upload')) ?></button>
  </form>
  <?php if ($custom): ?>
  <form method="post" class="adm-logo-reset" onsubmit="return confirm(<?= trjs('Put back the original logo for %s?', $label) ?>)">
    <?= csrf_field() ?><input type="hidden" name="slot" value="<?= e($slot) ?>"><input type="hidden" name="action" value="reset">
    <button class="btn btn-link btn-sm p-0" type="submit"><i class="fas fa-undo"></i> <?= e(tr('Restore the original logo')) ?></button>
  </form>
  <?php endif;
}

page_header(tr('Logos'), $admin);
?>
<div class="adm-head">
  <h1 class="adm-h1"><i class="fas fa-shield-alt"></i> <?= e(tr('Logos')) ?></h1>
  <a class="btn btn-light" href="../index.php" target="_blank" rel="noopener"><i class="fas fa-external-link-alt"></i> <?= e(tr('View on the site')) ?></a>
</div>
<p class="text-muted small"><?= e(tr('Upload a PNG with a transparent background for the best result (JPG and WEBP also accepted, max %s). Empty margins are removed automatically. The change is visible on the site right away; “Restore the original logo” puts back the logo the site had before.', upload_limit_label())) ?></p>

<div class="adm-card">
  <h2 class="adm-h2"><?= e(tr('CS Constantine logo')) ?></h2>
  <?php foreach ($SLOTS as $slot => [$title, $help]): $custom = csc_logo_ok($saved[$slot] ?? ''); ?>
  <div class="adm-logo-row" id="<?= e($slot) ?>">
    <div class="adm-logo-prev <?= $slot === 'footer' ? 'adm-logo-dark' : '' ?> adm-logo-<?= e($slot) ?>"><img src="<?= e($src(csc_logo($slot))) ?>" alt=""></div>
    <div class="adm-logo-info">
      <b><?= e($title) ?></b> <?php if ($custom): ?><span class="badge badge-success"><?= e(tr('Custom')) ?></span><?php endif; ?>
      <div class="text-muted small mb-2"><?= e($help) ?></div>
      <?php logo_forms($slot, $custom, $title); ?>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<div class="adm-card">
  <h2 class="adm-h2"><?= e(tr('Team logos')) ?></h2>
  <p class="text-muted small"><?= e(tr('Logos of the clubs shown in the matches, the results and the standings. For CS Constantine, change the crest above.')) ?></p>
  <div class="adm-logo-grid">
    <?php foreach ($CLUBS as $code => $c): if ($code === 'CSC') continue; $custom = csc_logo_ok($saved['clubs'][$code] ?? ''); $name = admin_club($CLUBS, $code); ?>
    <div class="adm-logo-team" id="<?= e('club-' . $code) ?>">
      <div class="adm-logo-prev adm-logo-club"><img src="<?= e($src((string)$c['logo'])) ?>" alt=""></div>
      <div class="adm-logo-name"><b><?= e($name) ?></b> <span class="text-muted small"><?= e($c['nom_fr'] ?? '') ?></span>
        <?php if ($custom): ?><span class="badge badge-success"><?= e(tr('Custom')) ?></span><?php endif; ?></div>
      <?php logo_forms('club:' . $code, $custom, $name); ?>
    </div>
    <?php endforeach; ?>
  </div>
</div>
<?php page_footer();
