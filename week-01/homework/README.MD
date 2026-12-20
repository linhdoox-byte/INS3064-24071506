Week 01 — Homework 01: Personal Portfolio
Task

Create a self-contained personal portfolio page (portfolio.php) using PHP embedded in HTML5, storing personal data in PHP variables, styling with custom embedded CSS, and displaying a dynamic "Last updated" timestamp using PHP's date() function.

Files
File	Purpose
portfolio.php	Personal portfolio page with PHP variables, custom CSS cards, and dynamic timestamp
How to run
Start Apache in XAMPP Control Panel.
Copy the repository into C:\xampp\htdocs\Web2
Open http://localhost/Web2/week-01/homework/portfolio.php in your browser (or run php -S localhost:8000 inside this folder and open http://localhost:8000/portfolio.php).
What I built
A responsive HTML5 portfolio page using semantic elements (<header>, <main>, <section>, <footer>).
PHP variables and arrays at the top of the file for personal info, education history (2 entries), technical skills (6 skills with proficiency badges and progress bars), and hobbies (4 items).
PHP string concatenation and variable interpolation for the full name, subtitle, bio, and footer text.
Dynamic Last updated timestamp formatted with date('d M Y, H:i') in Vietnam timezone (Asia/Ho_Chi_Minh).
What I learned
How to embed PHP inside HTML using both <?php echo ...; ?> and <?= ... ?> shorthand.
How to organize structured data in PHP associative arrays and render them with foreach.
How to escape output with htmlspecialchars() to keep HTML rendering safe.
Problems and how I solved them
Timezone mismatch in date(): XAMPP defaults to Europe/Berlin time, so I added date_default_timezone_set('Asia/Ho_Chi_Minh'); at the top of portfolio.php to show accurate local time.
Demo video