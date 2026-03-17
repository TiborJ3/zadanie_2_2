<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Moja stránka</title>
        <link rel="stylesheet" href="css/style.css">
        <link rel="stylesheet" href="css/portfolio.css">
        <link rel="stylesheet" href="css/banner.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    </head>
    <body>
        <?php include "parts/header.php"; ?>;

        <main>
            <section class="banner">
                <div class="container text-white">
                    <h1>Portfólio</h1>
                </div>
            </section>
            <?php
            require_once "parts/functions.php";
            generatePortfolioSlider("img/portfolio");
            ?>

        </main>
        <?php   include "parts/footer.php"; ?>;
    <script src="js/menu.js"></script>
        <script>
            let index = 0;
            const slides = document.querySelectorAll(".slide");

            document.querySelector(".next").onclick = () => {
                slides[index].style.display = "none";
                index = (index + 1) % slides.length;
                slides[index].style.display = "block";
            };

            document.querySelector(".prev").onclick = () => {
                slides[index].style.display = "none";
                index = (index - 1 + slides.length) % slides.length;
                slides[index].style.display = "block";
            };
        </script>
    </body>
</html>