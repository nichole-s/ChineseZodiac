<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Upload Image</title>
</head>
<body>
<?php
// Define the target directory
$targetDirectory = __DIR__ . "/Images/";

// Check if the directory exists; if not, create it with write permissions
if (!is_dir($targetDirectory)) {
    mkdir($targetDirectory, 0777, true); // Creates the directory with write access
}

// Initialize message variable
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        // Get the uploaded file information
        $fileTmpPath = $_FILES['image']['tmp_name'];
        $fileName = basename($_FILES['image']['name']);
        $fileSize = $_FILES['image']['size'];
        $fileType = $_FILES['image']['type'];

        // Ensure the file is an image
        $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
        if (in_array($fileType, $allowedMimeTypes)) {
            // Set the target file path
            $targetFilePath = $targetDirectory . $fileName;

            // Move the file to the target directory
            if (move_uploaded_file($fileTmpPath, $targetFilePath)) {
                $message = "File uploaded successfully to: $targetFilePath";
            } else {
                $message = "Error moving the file to the target directory.";
            }
        } else {
            $message = "Only JPEG, PNG, and GIF image formats are allowed.";
        }
    } else {
        $message = "Error uploading the file. Please try again.";
    }
}
?>
    <h1>Upload an Image</h1>
    <form action="" method="POST" enctype="multipart/form-data">
        <label for="image">Select an image to upload:</label><br>
        <input type="file" name="image" id="image" accept="image/*" required><br>
        <button type="submit">Upload Image</button>
    </form>

    <!-- Display the upload message -->
    <?php if (!empty($message)): ?>
        <p class="<?= strpos($message, 'successfully') !== false ? 'message' : 'error'; ?>">
            <?= htmlspecialchars($message); ?>
        </p>
    <?php endif; ?>
</body>
</html>
