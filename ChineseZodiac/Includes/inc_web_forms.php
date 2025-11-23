<!-- inc_web_forms.php -->
<main class = 'main-content'>
    <header>
        <!-- Title -->
        <h1>Web Forms</h1>
    </header>
    <!-- Navigation Bar -->
    <nav class="home-links-bar">
        <a href="#alphabetize">Alphabetizing User Input</a> | 
        <a href="#image-gallery">Chinese Zodiac Gallery</a>
    </nav>

    <!-- Section: Web Forms -->
    <section>
        <h1>Processing User Input on a Web Page</h1>
        <p>Processing user input is a critical part of web development because 
            it allows interaction between users and your website. This 
            interaction is typically facilitated through HTML forms that send 
            user-submitted data to a server for processing. Let’s break down 
            the process of creating and handling a web form in more detail:</p>
        <h2>Creating the Web Form</h2>
        <p>
            The web form is the interface where users provide input. It's 
            constructed using HTML elements like text boxes, dropdowns, 
            radio buttons, and more. The form element defines the scope 
            of the form and specifies attributes like:
        </p>
        <ul>
            <li><strong>action:</strong> This attribute specifies the URL 
                of the script that will process the form data.</li>
            <li><strong>method:</strong> It determines how the data will 
                be sent to the server. The two common methods are:
                <ul>
                    <li><strong>POST:</strong> Sends data in the request body. 
                        This is more secure and suitable for handling 
                        sensitive information.</li>
                    <li><strong>GET:</strong> Appends data to the URL as 
                        query parameters. It's useful for non-sensitive 
                        data and for bookmarking or sharing links.</li>
                </ul>
            </li>
        </ul>
        <p>
            Example of a simple (non-working) form:
        </p>
        <pre>
            <form action="process_form.php" method="post">
                <label for="name">Name:</label>
                <input type="text" id="name" name="name">
                <button type="submit">Submit</button>
            </form>
        </pre>

        <h2>Handling User Input</h2>
        <p>
            On the server side, user input is accessed through PHP's 
            superglobal arrays, <code>$_POST</code> and <code>$_GET</code>, 
            depending on the form's method. Handling input involves:
        </p>
        <ul>
            <li><strong>Retrieving the data:</strong> Use the name 
                attributes of the form elements to retrieve values. 
                For example, <code>$name = $_POST['name'];</code>.
            </li>
            <li><strong>Validation:</strong> Ensure the input meets 
                the expected criteria. Validation can involve checking 
                for empty fields, proper formats (e.g., email addresses), 
                or matching predefined options.
            </li>
            <li><strong>Sanitization:</strong> Clean user input to prevent 
                security issues like SQL injection or cross-site scripting (XSS). 
                Functions like <code>htmlspecialchars()</code> and 
                <code>filter_var()</code> are often used.
            </li>
        </ul>
        <p>
            Example of validation and sanitization:
        </p>
        <pre>
            $name = trim($_POST['name']); // Remove extra spaces
            if (empty($name)) {
                echo "Name is required.";
            } else {
                $safeName = htmlspecialchars($name); // Convert special characters to HTML entities
                echo "Hello, " . $safeName;
            }
        </pre>

        <h2>Processing the Data</h2>
        <p>
            Once validated and sanitized, the input data can be used for various operations:
        </p>
        <ul>
            <li>Saving to a database for future use.</li>
            <li>Performing calculations or business logic based on the input.</li>
            <li>Generating dynamic responses, such as search results or personalized content.</li>
        </ul>
        <p>
            After processing the data, a response is sent back to the user, either by displaying a 
            message or redirecting to another page.
        </p>
    </section>

    <!-- Section: Alphabatizing User Input -->
     <section>
        <a id='alphabetize'></a>
        <h2>Alphabetizing User Input</h2>
        <p>
            The <strong>AlphabetizeSigns.php</strong> script is a great example of processing and 
            displaying user input dynamically. Here's how it works:
        </p>
        <ul>
            <li>Users are prompted to enter the 12 zodiac signs in a single text box, separated by commas.
            </li>
            <li>The script retrieves the input, splits it into an array of individual signs using 
                PHP’s <code>explode()</code> function.
            </li>
            <li>The <code>sort()</code> function is used to alphabetically order the array of zodiac signs.
            </li>
            <li>The sorted signs are displayed back to the user in a clean, ordered list format.
            </li>
        </ul>
        <p>
            This script demonstrates the importance of array manipulation functions in PHP and shows 
            how to handle comma-separated input effectively.
        </p>
        <p>
            <a href="AlphabetizeSigns.php" target="_blank">[Test the Script]</a>
            <a href="ShowSourceCode.php?source_file=AlphabetizeSigns.php" target="_blank">[View the Source Code]</a>
        </p>
    </section>


    <!-- Section: Image Gallery -->
    <section>
        <a id='image-gallery'></a>
        <h2>Chinese Zodiac Gallery</h2>
        <p>
            The <strong>ZodiacGallery.php</strong> script displays a gallery of images representing 
            the 12 animals of the Chinese Zodiac. Each image is shown as a thumbnail, and clicking 
            on the thumbnail opens the full-size image in a new tab. This script highlights 
            the use of an associative array to dynamically generate the gallery and hyperlinks.
        </p>
        <p>
            <a href="ZodiacGallery.php" target="_blank">[Test the Script]</a>
            <a href="ShowSourceCode.php?source_file=ZodiacGallery.php" target="_blank">[View the Source Code]</a>
        </p>
    </section>
</body>
</html>