<?php
    $nextMode = ($mode ?? 'light') === 'dark' ? 'light' : 'dark';
    $toggleParams = $_GET;
    $toggleParams['mode'] = $nextMode;
    $toggleUrl = (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/') . '?' . http_build_query($toggleParams);
    $toggleLabel = $nextMode === 'dark' ? 'Dark' : 'Light';
    $toggleIcon = $nextMode === 'dark' ? '☾' : '☀';
?>
<script type="text/javascript">
    function openCloseMenu() {
        var x = document.getElementById("burger-menu");
        var btnTop = document.getElementById("header-btn-top");
        var btnCenter = document.getElementById("header-btn-center");
        var btnBottom = document.getElementById("header-btn-bottom");
        var menu = document.querySelector(".header-btn");
        var body = document.querySelector("body");
        if (x.style.display === "flex") {
            x.style.display = "none";
            btnCenter.style.visibility = "visible";
            btnCenter.style.opacity = "100";
            btnTop.style.rotate = "0deg";
            btnTop.style.marginBottom = "4px";
            btnBottom.style.rotate = "0deg";
            btnBottom.style.marginTop = "4px";
            body.style.overflowY = "auto";
        } else {
            x.style.display = "flex";
            btnCenter.style.visibility = "hidden";
            btnCenter.style.opacity = "0";
            btnTop.style.rotate = "45deg";
            btnTop.style.marginBottom = "-2px";
            menu.style.gap = "0px";
            btnBottom.style.rotate = "-45deg";
            btnBottom.style.marginTop = "-2px";
            body.style.overflowY = "hidden";
        }
    }
</script>
<div class="header">
    <a class="header-title boxed" href="/">
        Greedy Spaghetti
    </a>
    <div class="header-menu">
        <a href="/works.php" class="boxed">works</a>
        <a href="/projects.php" class="boxed">projects</a>
        <a href="/random.php" class="boxed">random</a>
        <a href="/about.php" class="boxed">about</a>
        <a href="<?php echo htmlspecialchars($toggleUrl); ?>" class="boxed header-mode-toggle" aria-label="Switch to <?php echo strtolower($toggleLabel); ?> mode"><span class="mode-icon" aria-hidden="true"><?php echo $toggleIcon; ?></span><?php echo $toggleLabel; ?></a>
    </div>
    <div class="header-btn boxed" onClick="openCloseMenu()">
        <div id="header-btn-top"></div>
        <div id="header-btn-center"></div>
        <div id="header-btn-bottom"></div>
    </div>
</div>
<div class="burger-menu" id="burger-menu">
    <a href="/works.php" class="boxed">works</a>
    <a href="/projects.php" class="boxed">projects</a>
    <a href="/random.php" class="boxed">random</a>
    <a href="/about.php" class="boxed">about</a>
    <a href="<?php echo htmlspecialchars($toggleUrl); ?>" class="boxed header-mode-toggle" aria-label="Switch to <?php echo strtolower($toggleLabel); ?> mode"><span class="mode-icon" aria-hidden="true"><?php echo $toggleIcon; ?></span><?php echo $toggleLabel; ?></a>
</div>
