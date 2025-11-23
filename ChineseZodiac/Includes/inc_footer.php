<!-- inc_footer.php -->
<footer class="footer">
    <p>&copy; <?php echo date("Y"); ?> Chinese Zodiac Website</p>
    <p>A randomly displayed Chinese proverb read from a text file:</p>
    <?php
    // Path to the proverbs.txt file in the parent directory of Includes
    $proverbsFile = dirname(__DIR__) . "/proverbs.txt";

    // Check if the file exists
    if (file_exists($proverbsFile)) {
        // Read the file contents into an array
        $proverbs = file($proverbsFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        // Count the number of proverbs
        $ProverbCount = count($proverbs);

        // Check if there are any proverbs
        if ($ProverbCount > 0) {
            // Generate a random index
            $randomIndex = rand(0, $ProverbCount - 1);

            // Display a random proverb
            echo "<p>\"" . htmlspecialchars($proverbs[$randomIndex]) . "\"</p>";
        } else {
            // If the file is empty
            echo "<p>No proverbs available to display.</p>";
        }
    } else {
        // If the file does not exist
        echo "<p>The proverbs file does not exist. Please add some proverbs to display.</p>";
    }

    // Function to get valid dragon images from the Images folder
    function getDragonImages($imagesDir) {
        $dragonImages = [];

        // Check if the directory exists
        if (is_dir($imagesDir)) {
            // Open the directory
            $dirHandle = opendir($imagesDir);

            if ($dirHandle) {
                // Loop through directory contents
                while (($file = readdir($dirHandle)) !== false) {
                    // Regular expression to match filenames like Dragon1.gif, Dragon2.jpg, etc.
                    if (preg_match('/^Dragon\d+\.(gif|jpg|png)$/i', $file)) {
                        $dragonImages[] = $file;
                    }
                }

                // Close the directory handle
                closedir($dirHandle);
            }
        }

        return $dragonImages;
    }

    /* Function to resize and display the image - I wanted to add this because 
    that way any image can be resized to 100px x 100px. This was a lot more 
    in depth than I expected - but thanks to the holiday I had extra time!
    Next time though, I think I'll resize using CSS unless a user is uploading the photo */
    function displayResizedImage($filePath, $width, $height) {
        // Get image info
        $imageInfo = getimagesize($filePath);
        if (!$imageInfo) {
            return false; // Not a valid image
        }

        // Determine the image type
        $imageType = $imageInfo[2];
        $sourceImage = null;

        // Create a GD image resource from the source file
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                $sourceImage = imagecreatefromjpeg($filePath);
                break;
            case IMAGETYPE_PNG:
                $sourceImage = imagecreatefrompng($filePath);
                break;
            case IMAGETYPE_GIF:
                $sourceImage = imagecreatefromgif($filePath);
                break;
            default:
                return false; // Unsupported image type
        }

        // Create a blank image with the desired dimensions
        $resizedImage = imagecreatetruecolor($width, $height);

        // Preserve transparency for PNG and GIF
        if ($imageType == IMAGETYPE_PNG || $imageType == IMAGETYPE_GIF) {
            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);
            $transparent = imagecolorallocatealpha($resizedImage, 0, 0, 0, 127);
            imagefilledrectangle($resizedImage, 0, 0, $width, $height, $transparent);
        }

        // Resize the image
        imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, $width, $height, $imageInfo[0], $imageInfo[1]);

        // Output the image as a data URL
        ob_start();
        switch ($imageType) {
            case IMAGETYPE_JPEG:
                imagejpeg($resizedImage);
                break;
            case IMAGETYPE_PNG:
                imagepng($resizedImage);
                break;
            case IMAGETYPE_GIF:
                imagegif($resizedImage);
                break;
        }
        $imageData = ob_get_clean();
        echo '<img src="data:' . $imageInfo['mime'] . ';base64,' . base64_encode($imageData) . '" alt="Random Dragon" width="' . $width . '" height="' . $height . '" />';

        // Free up memory
        imagedestroy($sourceImage);
        imagedestroy($resizedImage);
    }

    // Path to the Images folder
    $imagesDir = dirname(__DIR__) . "/Images";

    // Get the dragon images
    $dragonImages = getDragonImages($imagesDir);

    // Check if there are any dragon images
    if (count($dragonImages) > 0) {
        // Shuffle the array of images
        shuffle($dragonImages);

        // Select the first image from the shuffled array
        $randomDragonImage = $imagesDir . "/" . $dragonImages[0];

        // Display the resized image
        displayResizedImage($randomDragonImage, 100, 100);
    } else {
        // If no dragon images are found
        echo "<p>No dragon images available to display.</p>";
    }
    ?>
</footer>

