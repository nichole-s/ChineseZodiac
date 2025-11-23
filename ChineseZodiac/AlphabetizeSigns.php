<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN"
   "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
        <title>Alphabetize Signs</title>
        <meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />
    </head>
    <body>
    <h1>Zodiac Sign Sorter</h1>
    <p>Enter the 12 zodiac signs in random order, separated by commas. After you submit, the signs will be sorted alphabetically and displayed as an ordered list.</p>

    <div class="form-container">
        <form action="" method="post">
            <label for="zodiacSigns">Enter Zodiac Signs:</label><br>
            <input type="text" id="zodiacSigns" name="zodiacSigns" placeholder="e.g., Aries, Taurus, Gemini, ..." size="50"><br><br>
            <input type="submit" name="submit" value="Sort Signs">
        </form>
    </div>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["submit"])) {
        $zodiacSignsInput = trim($_POST["zodiacSigns"]);
        
        // Validate input
        if (empty($zodiacSignsInput)) {
            echo "<p class='error'>Please enter the zodiac signs.</p>";
        } else {
            // Split the input into an array
            $zodiacSigns = array_map('trim', explode(',', $zodiacSignsInput));

            // Check if the input has exactly 12 signs
            if (count($zodiacSigns) !== 12) {
                echo "<p class='error'>You must enter exactly 12 zodiac signs separated by commas.</p>";
            } else {
                // Alphabetize the signs
                sort($zodiacSigns);

                // Display the sorted signs
                echo "<h2>Sorted Zodiac Signs</h2>";
                echo "<ol>";
                foreach ($zodiacSigns as $sign) {
                    echo "<li>" . htmlspecialchars($sign) . "</li>";
                }
                echo "</ol>";
            }
        }
    }
    ?>
</body>
</html>