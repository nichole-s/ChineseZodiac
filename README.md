# Chinese Zodiac – PHP Web Application

A dynamic PHP web application that determines a user’s Chinese Zodiac animal and element based on their birth year. This project was built as part of a scripting languages course and demonstrates server-side logic, user input processing, control structures, and templated HTML/CSS output.

---

## Features

- Input form for the user’s birth year  
- PHP logic to calculate:
  - Chinese Zodiac animal (12-year cycle)  
  - Zodiac element (Wood, Fire, Earth, Metal, Water)  
- Dynamic results page that displays the user’s sign and element  
- Basic input validation for non-numeric or invalid values  
- Clean HTML/CSS layout for form and result pages  

---

## Tech Stack

- Backend: PHP  
- Frontend: HTML, CSS  
- Server: Apache (local development environment)  

---

## How It Works

1. The user enters a birth year into a form.  
2. The form submission is handled by a PHP script.  
3. PHP validates the input and then:
   - Uses modulo arithmetic to determine the correct zodiac animal.  
   - Uses the year’s position in the cycle to determine the associated element.  
4. The result page displays:
   - The user’s animal sign  
   - The element  
   - Explanatory text about their sign and/or element (if included).  

---

## Concepts Demonstrated

- Working with forms in PHP (GET/POST)  
- Conditional statements and switch/case logic  
- Arrays or mappings from year cycle to animal and element  
- Reusable includes for headers/footers (if implemented)  
- Basic error handling and user-friendly feedback  

---

## Getting Started

1. Clone the repository:

    git clone https://github.com/nichole-s/ChineseZodiac  
    cd ChineseZodiac

2. Set up locally:

    - Place the project folder in your local web root (for example, `htdocs` in XAMPP/WAMP).  
    - Start Apache in your local server stack.

3. Open in your browser:

    http://localhost/ChineseZodiac

No database setup is required.

---

## My Role

I implemented the full application, including:

- PHP logic for calculating the Chinese Zodiac animal and element  
- Form handling and input validation  
- Dynamic result rendering in PHP  
- HTML and CSS for layout and styling  
- Error messages and user guidance for invalid input  

---

## Future Enhancements

- Add detailed descriptions for each animal and element  
- Include compatibility comparisons between different signs  
- Add a small API endpoint for zodiac lookups based on year  
- Enhance styling and animation for a more engaging UI  

---

## License

This project is for educational and portfolio demonstration purposes.

