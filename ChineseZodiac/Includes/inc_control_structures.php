<!-- inc_control_structures.php -->
 <main class='main-content'>
    <!-- Title -->
    <header>
        <h1>Conditional Statements and Looping Structures</h1>
    </header>

    <!-- Navigation Bar -->
    <nav class="home-links-bar">
        <a href="#if_else">If...Else Statement</a> | 
        <a href="#switch">Switch Statement</a> | 
        <a href="#while_loop">While Loop</a> | 
        <a href="#for_loop">For Loop</a>
    </nav>

    <!-- Section: If...Else Statement -->
    <section>
        <a id="if_else"></a>
        <h2>If...Else Statement</h2>
        <p>This all-in-one form prompts the user to enter a 4-digit birth year, which 
            is validated for numeric input. The browser displays the user’s Chinese 
            zodiac sign and the associated zodiac image using an if...else statement. In this
            script, each if and elseif block contains all of the code to set the correct variables
            and display the correct image and text to the screen. 

        </p>
        <p>
            <a href="BirthYear_ifelse.php" target="blank">[Test the Script]</a>
            <a href="ShowSourceCode.php?source_file=BirthYear_ifelse.php" target="blank">[View the Source Code]</a>
        </p>
    </section>

    <!-- Section: Switch Statement -->
    <section>
        <a id="switch"></a>
        <h2>Switch Statement</h2>
        <p>This is very similar to the if...else statement code in that it asks the user for
            their birth year and uses it to determine the correct image and text to display, however
            this script uses a switch statement. In this script, the code is not repeated in each case
            block. The code is written once and uses variables to determine the correct image and text to display.
        </p>
        <p>
            <a href="BirthYear_switch.php" target="blank">[Test the Script]</a>
            <a href="ShowSourceCode.php?source_file=BirthYear_switch.php" target="blank">[View the Source Code]</a>
        </p>
    </section>

    <!-- Section: While Loop -->
    <section>
        <a id="while_loop"></a>
        <h2>While Loop</h2>
        <p>This script uses a while loop to generate and display the Chinese zodiac 
            signs for a range of years. First, it loops through an associative array to 
            display the images and sign names using a foreach loop. Next, it uses a while 
            loop to iterate though the years starting from 1912 and iterating until it gets 
            to the current year. In each iteration, the year variable is added to the table 
            and then is incremented by one. When 12 years fill a row, a new row is started.
            The loop runs while the year variable is less than or equal to the current year.
        <p>
            <a href="Chinese_Zodiac_while_loop.php" target="blank">[Test the Script]</a>
            <a href="ShowSourceCode.php?source_file=Chinese_Zodiac_while_loop.php" target="blank">[View the Source Code]</a>
        </p>
    </section>

    <!-- Section: For Loop -->
    <section>
        <a id="for_loop"></a>
        <h2>For Loop</h2>
        <p>This script is similar to the while loop script, but it uses a for loop instead. 
            The for loop is structured differently from the while loop. In the while loop, 
            the condition simply checks that the year variable is less than or equal to the 
            current year. In contrast, the for loop includes three components within its 
            parentheses: the initialization, the condition, and the increment. These are 
            collectively known as loop control expressions.
        </p>
        <p>
            <a href="Chinese_Zodiac_for_loop.php" target="blank">[Test the Script]</a>
            <a href="ShowSourceCode.php?source_file=Chinese_Zodiac_for_loop.php" target="blank">[View the Source Code]</a>
        </p>
    </section>
</main>