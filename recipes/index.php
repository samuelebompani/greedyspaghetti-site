<?php session_start(); ?>
<!DOCTYPE html>
    <head>
        <?php include "../components/imports.php"; ?>
        <link rel="stylesheet" href="../css/recipes.css">
        <?php
        $file = file_get_contents("./utils/credentials.txt");
        $secrets = array_map('trim', explode("\n", $file));
        $server = $secrets[0] === 'localhost' ? '127.0.0.1' : $secrets[0];
        $db = $secrets[1];
        $user = $secrets[2];
        $pass = $secrets[3];
        
        // Create connection
        $mysqli = @new mysqli($server, $user, $pass, $db);

        // Check connection
        if ($mysqli->connect_errno) {
            printf("Recipes are temporarily unavailable because the database connection could not be established.");
            exit();
        }
        $mysqli->set_charset("utf8");
        $sql = "Select * from recipe";
        $result = $mysqli->query($sql);
        $lan = $_GET['lan'] ?? 'ita';
        ?>
        <script type="text/javascript">
            function changeLanguage(lan) {
                url = new URL(window.location.href);
                url.searchParams.set("lan", lan);
                console.log(url)
                window.location.href = url.href
            }
        </script>
        
    </head>
    <body>
        <?php include "../components/header.php"; ?>
        <main class="page recipes-page">
            <header class="section-intro">
                <p class="section-kicker">Kitchen notes</p>
                <h1>Recipes</h1>
                <p>A small, evolving collection of favourites worth making again.</p>
            </header>
            <div class="grid-recipes">
                <?php
                    if ($result->num_rows > 0) {
                        // output data of each row
                        while($row = $result->fetch_assoc()) {
                            // set variables depending on the language
                            $isEnglish = $lan==="en";
                            $name = $isEnglish ? $row['name_'] : $row['nome'];
                            $descr = $isEnglish ? $row['descr_short'] : $row['descr_breve'];
                            echo '<article class="boxed grid-item card-recipes">
                                <div class="boxed bg-secondary title-menu-el-recipes">
                                    ' . $name . '</div>
                                <div style="width: 100%; height: 100%;">
                                    <div class="content-menu-el-recipes">
                                        <div class="img-menu-el-recipes-container boxed"
                                            style="background-image: url(\'./uploads/'. $row['image_url'] .'\');">
                                        </div>
                                        <div class="boxed bg-secondary text-menu-el-recipes">
                                            '. $descr .'
                                        </div>
                                        <div class="grid-item-btns">
                                            <div class="language-btns">
                                                <div class="boxed square-btn " onclick="changeLanguage(`en`)">EN</div>
                                                <div class="boxed square-btn " onclick="changeLanguage(`ita`)">ITA</div>
                                            </div>
                                            <a href="/recipes/pages?lan='.$lan.'&id='. $row['id'].'"
                                                class="boxed square-btn recipe-action" aria-label="Open recipe">
                                                <span aria-hidden="true">→</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </article>';
                        }
                    }
                    $mysqli->close(); ?>
            </div>
        </main>
        <?php include "../components/footer.php"; ?>
    </body>
</html>
