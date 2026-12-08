<?php session_start(); ?>
<!DOCTYPE html>

<head>
    <?php include "./components/imports.php"; ?>
    <link rel="stylesheet" href="./css/home.css">
</head>

<body>
    <?php include "./components/header.php"; ?>
    <main class="home-page">
        <section class="home-hero">
            <p class="home-eyebrow">Samuele · developer</p>
            <h1 class="big-title">Things<br>i do</h1>
            <p class="home-copy">A small collection of websites, experiments, games, and things still taking shape.</p>
            <div class="grid-item-btns theme-picker" aria-label="Choose a color palette">
                <a href="?theme=main" class="boxed large-button square-btn theme-choice theme-rose"><span></span>Rose</a>
                <a href="?theme=wlike" class="boxed large-button square-btn theme-choice theme-blue"><span></span>Blue</a>
                <a href="?theme=third" class="boxed large-button square-btn theme-choice theme-green"><span></span>Green</a>
            </div>
        </section>
    </main>
    <?php include "./components/footer.php"; ?>
</body>
</html>
