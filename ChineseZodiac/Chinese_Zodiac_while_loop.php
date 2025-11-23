<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Chinese Zodiac Years Table - While Loop</title>
</head>
<body>
    <h1>Chinese Zodiac Years Table</h1>
    <table>
        <tr>
            <?php
            // Define the zodiac signs and associated image paths
            $zodiacSigns = [
                "Rat" => "Images/Rat.png",
                "Ox" => "Images/Ox.png",
                "Tiger" => "Images/Tiger.png",
                "Rabbit" => "Images/Rabbit.png",
                "Dragon" => "Images/Dragon.png",
                "Snake" => "Images/Snake.png",
                "Horse" => "Images/Horse.png",
                "Goat" => "Images/Goat.png",
                "Monkey" => "Images/Monkey.png",
                "Rooster" => "Images/Rooster.png",
                "Dog" => "Images/Dog.png",
                "Pig" => "Images/Pig.png"
            ];

            // Display the headers with zodiac names and images
            foreach ($zodiacSigns as $sign => $image) {
                echo "<th>$sign<br><img src=\"$image\" alt=\"$sign\" /></th>";
            }
            ?>
        </tr>
        <tr>
            <?php
            $startYear = 1912;
            $currentYear = date("Y");
            $totalSigns = count($zodiacSigns);
            $year = $startYear;

            // Use a while loop to iterate from $startYear to $currentYear
            while ($year <= $currentYear) {
                $zodiacIndex = ($year - $startYear) % $totalSigns;

                // Start a new row if the current year is the first of a zodiac cycle
                if ($zodiacIndex == 0 && $year != $startYear) {
                    echo "</tr><tr>";
                }

                // Display the year under the correct zodiac sign column
                echo "<td>$year</td>";

                // Increment the year
                $year++;
            }
            ?>
        </tr>
    </table>
</body>
</html>