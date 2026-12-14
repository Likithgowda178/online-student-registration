<?php
/* ==========================================================
   result.php - Processes the submitted registration form
   ========================================================== */

date_default_timezone_set('Asia/Kolkata');

// If the page is opened directly (not by submitting the form), go back to the form
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Helper: read a POST value, trim it and make it safe for HTML output
function clean($key)
{
    return htmlspecialchars(trim($_POST[$key] ?? ''), ENT_QUOTES, 'UTF-8');
}

// 1-2. Receive and retrieve the submitted values using $_POST
$name          = clean('name');
$dob           = clean('dob');
$gender        = clean('gender');
$email         = clean('email');
$phone         = clean('phone');
$address       = clean('address');
$qualification = clean('qualification');
$course        = clean('course');

// Hobbies come as an array (checkboxes)
$hobbies = [];
if (isset($_POST['hobbies']) && is_array($_POST['hobbies'])) {
    foreach ($_POST['hobbies'] as $hobby) {
        $hobbies[] = htmlspecialchars(trim($hobby), ENT_QUOTES, 'UTF-8');
    }
}

// 3. Server-side validation of the required information
$errors = [];

if ($name === '') {
    $errors[] = 'Full name is required.';
}

$dobDate = DateTime::createFromFormat('Y-m-d', $dob);
if ($dob === '' || !$dobDate) {
    $errors[] = 'A valid date of birth is required.';
} elseif ($dobDate >= new DateTime('today')) {
    $errors[] = 'Date of birth must be in the past.';
}

if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
    $errors[] = 'Gender is required.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'A valid email address is required.';
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    $errors[] = 'Phone number must contain exactly 10 digits.';
}

if ($address === '') {
    $errors[] = 'Address is required.';
}

if ($qualification === '') {
    $errors[] = 'Qualification is required.';
}

if ($course === '') {
    $errors[] = 'Course is required.';
}

$success = empty($errors);

// Extra details for the success page
if ($success) {
    $age            = $dobDate->diff(new DateTime('today'))->y;
    $dobFormatted   = $dobDate->format('d F Y');
    $registrationId = 'REG' . date('Y') . strtoupper(substr(md5($email . microtime()), 0, 6));
    $submittedOn    = date('d M Y, h:i A');
    $hobbiesText    = $hobbies ? implode(', ', $hobbies) : 'Not specified';

    // 6. Store the registration permanently in a CSV file (data/registrations.csv)
    $saved = saveRegistration([
        $registrationId,
        date('Y-m-d H:i:s'),
        raw('name'),
        raw('dob'),
        raw('gender'),
        raw('email'),
        raw('phone'),
        raw('address'),
        raw('qualification'),
        raw('course'),
        implode(', ', array_map('trim', (array) ($_POST['hobbies'] ?? []))),
    ]);
}

// Helper: the trimmed value exactly as typed (no HTML escaping), for storing in the file
function raw($key)
{
    return trim($_POST[$key] ?? '');
}

// Appends one registration as a row of data/registrations.csv; returns true if it was written
function saveRegistration(array $row)
{
    $dir  = __DIR__ . '/data';
    $file = $dir . '/registrations.csv';

    if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
        return false;
    }

    $handle = fopen($file, 'a');
    if ($handle === false) {
        return false;
    }

    flock($handle, LOCK_EX); // stop two submissions writing at the same moment

    // Write the column headings the first time the file is created
    if (filesize($file) === 0) {
        fputcsv($handle, ['Registration ID', 'Submitted On', 'Full Name', 'Date of Birth', 'Gender',
                          'Email', 'Phone', 'Address', 'Qualification', 'Course', 'Hobbies'], ',', '"', '');
    }

    // Stop spreadsheet programs treating a value like "=SUM(...)" as a formula
    foreach ($row as $i => $value) {
        if ($value !== '' && strpos('=+-@', $value[0]) !== false) {
            $row[$i] = "'" . $value;
        }
    }

    $ok = fputcsv($handle, $row, ',', '"', '') !== false;

    flock($handle, LOCK_UN);
    fclose($handle);

    return $ok;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $success ? 'Registration Successful' : 'Registration Failed'; ?> | Online Student Registration System</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<header class="site-header">
    <img src="images/logo.svg" alt="Logo" class="logo">
    <div>
        <h1>Online Student Registration System</h1>
        <p class="subtitle">Registration Acknowledgement</p>
    </div>
</header>

<main class="container">
    <div class="card">

    <?php if ($success): ?>

        <!-- 4-5. Display the submitted information, formatted with HTML & CSS -->
        <div class="success-banner">
            <div class="success-icon">&#10003;</div>
            <h2>REGISTRATION SUCCESSFUL</h2>
            <p class="reg-id">
                Registration ID: <strong><?php echo $registrationId; ?></strong>
                &nbsp;|&nbsp; Submitted on: <?php echo $submittedOn; ?>
            </p>
        </div>

        <table class="details-table">
            <tr class="section-row"><th colspan="2">Personal Details</th></tr>
            <tr><th>Full Name</th><td><?php echo $name; ?></td></tr>
            <tr><th>Date of Birth</th><td><?php echo $dobFormatted; ?> (Age: <?php echo $age; ?>)</td></tr>
            <tr><th>Gender</th><td><?php echo $gender; ?></td></tr>

            <tr class="section-row"><th colspan="2">Contact Details</th></tr>
            <tr><th>Email Address</th><td><?php echo $email; ?></td></tr>
            <tr><th>Phone Number</th><td>+91 <?php echo $phone; ?></td></tr>
            <tr><th>Address</th><td><?php echo nl2br($address); ?></td></tr>

            <tr class="section-row"><th colspan="2">Educational Details</th></tr>
            <tr><th>Qualification</th><td><?php echo $qualification; ?></td></tr>
            <tr><th>Course</th><td><?php echo $course; ?></td></tr>
            <tr><th>Hobbies</th><td><?php echo $hobbiesText; ?></td></tr>
        </table>

        <div class="success-footer">
            Thank you, <?php echo $name; ?>! Your registration is successful.
        </div>

        <?php if (!$saved): ?>
            <p class="save-warning no-print">
                Note: your details could not be saved on the server. Please print this page and keep it.
            </p>
        <?php endif; ?>

        <div class="btn-row no-print">
            <button type="button" id="printBtn" class="btn btn-blue" onclick="printPage()">Print</button>
            <a href="index.php" class="btn btn-primary">New Registration</a>
        </div>

    <?php else: ?>

        <div class="success-banner error-banner">
            <h2>Registration Failed</h2>
            <p class="reg-id">Please go back and correct the following information:</p>
        </div>

        <ul class="error-list">
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>

        <div class="btn-row">
            <a href="javascript:history.back()" class="btn btn-blue">Go Back</a>
        </div>

    <?php endif; ?>

        <p id="clickMsg" class="click-msg no-print"></p>
    </div>
</main>

<footer class="site-footer">
    &copy; <?php echo date('Y'); ?> Online Student Registration System &middot; Web Technology Assignment 2
</footer>

<script src="js/script.js"></script>
</body>
</html>
