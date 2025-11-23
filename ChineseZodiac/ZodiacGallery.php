<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
   "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <title>Zodiac Gallery</title>
        <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
    </head>
    <body>
    <h1>Chinese Zodiac Image Gallery</h1>
    <p>Click on a thumbnail below to view the full-size Chinese Zodiac image.</p>
    <div class="gallery">
        <?php
        // Associative array with image filenames as keys and captions as values
        $zodiacImages = [
            "Rat.png" => "Rat",
            "Ox.png" => "Ox",
            "Tiger.png" => "Tiger",
            "Rabbit.png" => "Rabbit",
            "Dragon.png" => "Dragon",
            "Snake.png" => "Snake",
            "Horse.png" => "Horse",
            "Goat.png" => "Goat",
            "Monkey.png" => "Monkey",
            "Rooster.png" => "Rooster",
            "Dog.png" => "Dog",
            "Pig.png" => "Pig"
        ];

        // Path to the Images folder
        $imagesDir = "Images/";

        // Thumbnail dimensions (less than half the original image size)
        $thumbnailWidth = 40;
        $thumbnailHeight = 40;

        // Generate the gallery
        foreach ($zodiacImages as $filename => $caption) {
            $thumbnailSrc = $imagesDir . $filename; // Thumbnail and full-size share the same source
            $fullImageSrc = $imagesDir . $filename; // Full-size image

            echo "<div class='gallery-item'>";
            echo "<a href='$fullImageSrc' target='_blank'>";
            echo "<img src='$thumbnailSrc' alt='$caption' width='$thumbnailWidth' height='$thumbnailHeight'>";
            echo "<p>$caption</p>";
            echo "</a>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>