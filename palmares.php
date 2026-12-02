<?php require_once __DIR__ . '/Data/lang.php'; ?>
<!doctype html>
<html lang="<?= $LANG ?>" dir="<?= $DIR ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" href="<?php require_once __DIR__ . '/Data/logos.php'; echo csc_logo_attr('favicon'); ?>" type="image/png">
    <link rel="stylesheet" href="css/custom.css">
    <link rel="stylesheet" href="css/responsive.css">
    <link rel="stylesheet" href="css/color.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/fontawesome.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">
    <link rel="stylesheet" href="css/prettyPhoto.css">
    <link rel="stylesheet" href="css/audioplayer.css">
    <title><?= L('Honours — Club Sportif Constantinois', 'الألقاب — النادي الرياضي القسنطيني') ?></title>
</head>
<body>
<div class="wrapper">
    <?php require 'header.php'; ?>
    <?php require 'palmares_section.php'; ?>
    <?php require 'footer.php'; ?>
</div>
<script src="js/jquery-3.3.1.min.js"></script>
<script src="js/jquery-migrate-3.0.1.js"></script>
<script src="js/popper.min.js"></script>
<script src="js/bootstrap.min.js"></script>
<script src="js/mobile-nav.js"></script>
<script src="js/owl.carousel.min.js"></script>
<script src="js/jquery.prettyPhoto.js"></script>
<script src="js/jquery.countdown.js"></script>
<script src="js/audioplayer.min.js"></script>
<script src="js/custom.js"></script>
</body>
</html>