<?php
function pridajPozdrav(){
$hour = date('H');
if ($hour < 12) {
    echo "<h3>Dobré ráno</h3>";
} elseif ($hour < 18) {
    echo "<h3>Dobrý deň</h3>";
} else {
    echo "<h3>Dobrý večer</h3>";
}}

function generateSlides($dir) {
    $files = glob($dir . "/*.jpg");
    $json = file_get_contents("data/datas.json");
    $data = json_decode($json, true);
    $text = $data["text_banner"];

    foreach ($files as $file) {
        echo '<div class="slide fade">';
        echo '<img src="' . $file . '">';
        echo '<div class="slide-text">';
        echo($text[basename($file)]);
        echo '</div>';
        echo '</div>';
    }
}
function QnA(){
    $json = file_get_contents("data/datas.json");
    $data = json_decode($json, true);
    $otazky = $data["otazky"];
    $odpovede = $data["odpovede"];
    echo '<section class="container">';
    for ($i = 0; $i < count($otazky); $i++) {
        echo '<div class="accordion">
            <div class="question">'.
            $otazky[$i].'
            </div>
            <div class="answer">'.
             $odpovede[$i].'
            </div>
        </div>';
        }
    echo '</section>';
}

function generatePortfolioSlider($dir) {
    $json = file_get_contents("data/datas.json");
    $data = json_decode($json, true);

    $slides = $data["portfolio"] ?? [];


    echo '<section class="slider">';

    foreach ($slides as $index => $slide) {
        $image = $slide["image"];
        $text = $slide["text"];

        echo '<div class="slide" style="display:' . ($index === 0 ? 'block' : 'none') . '">';
        echo '<img src="' . $dir . '/' . htmlspecialchars($image) . '">';
        echo '<div class="text">' . htmlspecialchars($text) . '</div>';
        echo '</div>';
    }

    echo '<button class="prev">❮</button>';
    echo '<button class="next">❯</button>';

    echo '</section>';
}