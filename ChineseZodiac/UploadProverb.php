<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Upload Proverb</title>
</head>
<body>
<?php
// Define the target file path
$proverbsFile = __DIR__ . "/proverbs.txt";

// Ensure the proverbs.txt file exists and has write permissions
if (!file_exists($proverbsFile)) {
    touch($proverbsFile); // Create the file if it doesn't exist
    chmod($proverbsFile, 0666); // Set read/write permissions
}

// Initialize message variables
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $proverb = trim($_POST['proverb'] ?? ''); // Get the submitted proverb and trim whitespace

    // Check if the text area is not empty
    if (!empty($proverb)) {
        // Open the file for appending
        $fileHandle = fopen($proverbsFile, "a");
        if ($fileHandle) {
            // Append the new proverb to the file
            fwrite($fileHandle, $proverb . PHP_EOL);
            fclose($fileHandle);
            $message = "Proverb added successfully.";
        } else {
            $message = "Error: Unable to open the file for writing.";
        }
    } else {
        $message = "Please enter a valid Chinese proverb.";
    }
}
?>
    <h1>Add a Chinese Proverb</h1>
    <form action="" method="POST">
        <label for="proverb">Enter a Chinese Proverb:</label><br>
        <textarea name="proverb" id="proverb" required></textarea><br>
        <button type="submit">Add Chinese Proverb</button>
    </form>

    <!-- Display the result message -->
    <?php if (!empty($message)): ?>
        <p class="<?= strpos($message, 'successfully') !== false ? 'message' : 'error'; ?>">
            <?= htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>
</body>
</html>
