<title>Greedy Spaghetti</title>
<link rel="stylesheet" href="/css/header.css">
<link rel="stylesheet" href="/css/footer.css">
<link rel="icon" type="image/x-icon" href="/media/img/favicon.ico">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Raleway:wght@400;500;600;700&display=swap,wght@50..200,200..900');
</style>
<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    mysqli_report(MYSQLI_REPORT_OFF);

    $allowedThemes = ['main', 'wlike', 'third'];
    if (isset($_GET['theme']) && in_array($_GET['theme'], $allowedThemes, true)) {
        $theme = $_GET['theme'];
        $_SESSION['theme'] = $theme;
    } elseif (isset($_SESSION['theme']) && in_array($_SESSION['theme'], $allowedThemes, true)) {
        $theme = $_SESSION['theme'];
    } else {
        $theme = 'main'; // default theme
    }

    if (isset($_GET['mode']) && in_array($_GET['mode'], ['light', 'dark'], true)) {
        $mode = $_GET['mode'];
        $_SESSION['mode'] = $mode;
    } else {
        $mode = $_SESSION['mode'] ?? 'light';
    }
    ?>
<link rel="stylesheet" href="/css/themes/<?php echo htmlspecialchars($theme); ?>.css">
<link rel="stylesheet" href="/css/style.css">
<?php if ($mode === 'dark') { ?>
<link rel="stylesheet" href="/css/dark-mode.css">
<?php } ?>
