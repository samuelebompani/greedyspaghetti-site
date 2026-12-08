<?php session_start(); ?>
<!DOCTYPE html>
    <head>
        <?php include "./components/imports.php"; ?>
    </head>
    <body>
        <?php include "./components/header.php"; ?>
        <main class="page about-page">
            <header class="section-intro">
                <p class="section-kicker">A quick introduction</p>
                <h1>About</h1>
            </header>
            <div class="boxed grid-item">
                <h2>About me</h2>
                <div>
                Hey there! I'm Samuele, a developer, and this is my personal site where I showcase my projects. Some are just fun experiments and half-finished ideas, while others are projects I'm more passionate about.<br>Feel free to explore and have fun!
                    
                </div>
                <div class="marginy-10">
                    <a href="https://github.com/samuelebompani">
                        <img src="/media/img/github-mark.svg" width=50 height=50 class=""/>
                    </a>
                </div>
            </div>
            <div class="boxed grid-item">
                <h2>Why Greedy Spaghetti?</h2>
                <p>
                    Since I don't really have an answer for this question, I asked ChatGPT:<br><br>
                    
                    At first glance, “Greedy Spaghetti” might sound like a playful food reference, but it's actually a metaphor for our approach to tackling complex problems with a hunger for creative solutions. Just as spaghetti can be twisted and turned to form endless shapes, our methodology embraces flexibility and curiosity. We dive into challenges with a mindset of experimentation, seeking to explore every angle and opportunity, much like a plate of spaghetti eagerly awaiting its next bite. In essence, “Greedy Spaghetti” represents our commitment to a dynamic and innovative problem-solving process, where every strand of thought contributes to a flavorful and satisfying outcome.
                </p>
            </div>     
        </main>
        <?php include "./components/footer.php"; ?>
    </body>
</html>
