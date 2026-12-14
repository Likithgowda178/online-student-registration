# Online Student Registration System

Web Technologies – Programming Assignment 2 (Likith P, 1BI24CS111, BIT Bengaluru).

An online student registration form built with HTML, CSS, JavaScript, jQuery and **PHP**. The form is
validated with JavaScript, submitted to PHP with `$_POST`, and the details are shown on a formatted,
printable acknowledgement page. Every successful registration is also saved to `data/registrations.csv`.

**Live site:** _add the hosted URL here_

## Pages
- `index.php` – Registration form (personal, contact and educational details, hobbies, guidelines)
- `result.php` – Acknowledgement page (registration ID, submitted details, Print button), or a list of errors if validation fails

## Technologies
- **HTML5** – form controls (`text`, `date`, `email`, `tel`, `radio`, `checkbox`, `select`, `textarea`), `fieldset`/`legend`, semantic `header`, `main`, `footer`, tables
- **CSS3** – `css/style.css`, hover effects, responsive layout and print styles
- **JavaScript** – `js/script.js` (`validateForm()` with `alert()` on errors, `printPage()` using `window.print()`)
- **jQuery** – `ready()` welcome message, `focus()`/`blur()` field highlighting, `click()` button messages, `slideToggle()` for guidelines
- **PHP** – `result.php` (`$_POST` processing, `htmlspecialchars()`, server-side validation, registration ID, saving to a CSV file with `fopen()`/`fputcsv()`)

## Stored registrations
Each successful registration is appended as one row of `data/registrations.csv` (the folder and file are created
automatically, with a heading row the first time). Open it in Excel or any text editor to see every registered student.
`data/.htaccess` stops Apache/XAMPP from serving the file to visitors; PHP's built-in server ignores `.htaccess`.

## Run locally
PHP files must be served by a PHP-enabled server (double-clicking `index.php` will not work).

- **XAMPP:** copy `Online_Registration` into `C:\xampp\htdocs\`, start Apache, open <http://localhost/Online_Registration/>.
- **PHP built-in server:** run `php -S localhost:8000` inside this folder, then open <http://localhost:8000/>.
