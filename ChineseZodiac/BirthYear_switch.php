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

// Define the multidimensional array for animal signs
$AnimalSigns = [
    "Rat" => ["Start Date" => 1900, "End Date" => 2020, "President" => "George Washington"],
    "Ox" => ["Start Date" => 1901, "End Date" => 2021, "President" => "Barack Obama"],
    "Tiger" => ["Start Date" => 1902, "End Date" => 2022, "President" => "Dwight Eisenhower"],
    "Rabbit" => ["Start Date" => 1903, "End Date" => 2023, "President" => "John Adams"],
    "Dragon" => ["Start Date" => 1904, "End Date" => 2024, "President" => "Abraham Lincoln"],
    "Snake" => ["Start Date" => 1905, "End Date" => 2025, "President" => "John Kennedy"],
    "Horse" => ["Start Date" => 1906, "End Date" => 2026, "President" => "Theodore Roosevelt"],
    "Goat" => ["Start Date" => 1907, "End Date" => 2027, "President" => "James Madison"],
    "Monkey" => ["Start Date" => 1908, "End Date" => 2028, "President" => "Harry Truman"],
    "Rooster" => ["Start Date" => 1909, "End Date" => 2029, "President" => "Grover Cleveland"],
    "Dog" => ["Start Date" => 1910, "End Date" => 2030, "President" => "George Walker Bush"],
    "Pig" => ["Start Date" => 1911, "End Date" => 2031, "President" => "Ronald Reagan"],
];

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
$signMessage = '';

// Form submission handling
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $birthYear = $_POST['birth_year'] ?? '';

    // Validate input
    if (is_numeric($birthYear) && (int)$birthYear > 0) {
        $birthYear = (int)$birthYear;
        $zodiacSign = getZodiacSign($birthYear);

        if ($zodiacSign) {
            // Update counter file
            $counterFile = $statsDir . "/$birthYear.txt";
            $count = file_exists($counterFile) ? (int)file_get_contents($counterFile) : 0;
            $count++;
            file_put_contents($counterFile, $count);

            // Set messages and image
            $message = "You were born under the sign of the $zodiacSign.";
            $image = "<img src='./Images/{$zodiacSign}.png' alt='{$zodiacSign}' />";
            $counterMessage = "You are visitor $count to enter $birthYear.";

            // Generate the additional message using $AnimalSigns
            if (isset($AnimalSigns[$zodiacSign])) {
                $startYear = $AnimalSigns[$zodiacSign]["Start Date"];
                $endYear = $AnimalSigns[$zodiacSign]["End Date"];
                $president = $AnimalSigns[$zodiacSign]["President"];

                $signMessage = "If your Chinese zodiac sign is the $zodiacSign, you share a zodiac sign with President $president. ";
                $signMessage .= "Years of the $zodiacSign include ";

                for ($i = $startYear; $i < $endYear; $i += 12) {
                    $signMessage .= $i . ", ";
                }
                $signMessage .= "and $endYear.";
            }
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
        <p><?= htmlspecialchars($signMessage); ?></p>
    <?php endif; ?>
</body>
</html>

