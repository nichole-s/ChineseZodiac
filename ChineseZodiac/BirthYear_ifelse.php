<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Your Chinese Zodiac Sign</title>
</head>
<body>
<?php
// Ensure statistics directory exists
$statsDir = __DIR__ . "/statistics";
if (!is_dir($statsDir)) {
    mkdir($statsDir, 0777, true);
}

// Function to find zodiac sign by year
function getZodiacSign($year) {
    $zodiacOrder = ['Rat', 'Ox', 'Tiger', 'Rabbit', 'Dragon', 'Snake', 'Horse', 'Goat', 'Monkey', 'Rooster', 'Dog', 'Pig'];
    $index = ($year - 1924) % 12; // Base year: 1924
    if ($index < 0) {
        $index += 12; // Ensure a positive index for years before 1924
    }
    return $zodiacOrder[$index];
}

// Initialize variables
$message = '';
$image = '';
$counterMessage = '';

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $birthYear = $_POST['birth_year'] ?? '';

    // Validate input
    if (is_numeric($birthYear) && (int)$birthYear > 0) {
        $birthYear = (int)$birthYear;
        $zodiacSign = getZodiacSign($birthYear);

        if ($zodiacSign === 'Rat') {
            // Update counter file
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            // Set messages and image
            $message = "You were born under the sign of the Rat.";
            $image = "<img src='./Images/Rat.png' alt='Rat' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Ox') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Ox.";
            $image = "<img src='./Images/Ox.png' alt='Ox' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Tiger') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Tiger.";
            $image = "<img src='./Images/Tiger.png' alt='Tiger' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Rabbit') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Rabbit.";
            $image = "<img src='./Images/Rabbit.png' alt='Rabbit' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Dragon') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Dragon.";
            $image = "<img src='./Images/Dragon.png' alt='Dragon' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Snake') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Snake.";
            $image = "<img src='./Images/Snake.png' alt='Snake' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Horse') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Horse.";
            $image = "<img src='./Images/Horse.png' alt='Horse' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Goat') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Goat.";
            $image = "<img src='./Images/Goat.png' alt='Goat' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Monkey') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Monkey.";
            $image = "<img src='./Images/Monkey.png' alt='Monkey' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Rooster') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Rooster.";
            $image = "<img src='./Images/Rooster.png' alt='Rooster' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Dog') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Dog.";
            $image = "<img src='./Images/Dog.png' alt='Dog' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } elseif ($zodiacSign === 'Pig') {
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            $message = "You were born under the sign of the Pig.";
            $image = "<img src='./Images/Pig.png' alt='Pig' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";
        } else {
            $message = "Sorry, we couldn't determine your zodiac sign.";
        }
    } else {
        $message = "Please enter a valid numeric year.";
    }
}
?>
    <h1>Find Your Zodiac Sign</h1>
    <form method="POST" action="">
        <label for="birth_year">Enter your birth year:</label>
        <input type="text" id="birth_year" name="birth_year" required>
        <button type="submit">Submit</button>
    </form>

    <?php if ($message): ?>
        <h2><?= htmlspecialchars($message); ?></h2>
        <?= $image; ?>
        <p><?= htmlspecialchars($counterMessage); ?></p>
    <?php endif; ?>
</body>
</html>
