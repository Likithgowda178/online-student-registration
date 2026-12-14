<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Online Student Registration System</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- jQuery library (CDN) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>

<header class="site-header">
    <img src="images/logo.svg" alt="Logo" class="logo">
    <div>
        <h1>Online Student Registration System</h1>
        <p class="subtitle">Academic Year <?php echo date('Y') . '–' . (date('Y') + 1); ?></p>
    </div>
</header>

<!-- Welcome message shown by jQuery ready() -->
<div id="welcome-msg" class="welcome" style="display:none;"></div>

<main class="container">
    <form id="regForm" class="card" action="result.php" method="POST" onsubmit="return validateForm()" novalidate>
        <h2>Registration Form</h2>
        <p class="note">Fields marked <span class="req">*</span> are required.</p>

        <!-- Personal details -->
        <fieldset>
            <legend>Personal Details</legend>

            <div class="form-group">
                <label for="name">Full Name <span class="req">*</span></label>
                <input type="text" id="name" name="name" placeholder="e.g. Likith P" maxlength="60">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="dob">Date of Birth <span class="req">*</span></label>
                    <input type="date" id="dob" name="dob">
                </div>

                <div class="form-group">
                    <label>Gender <span class="req">*</span></label>
                    <div class="option-group">
                        <label class="option"><input type="radio" name="gender" value="Male"> Male</label>
                        <label class="option"><input type="radio" name="gender" value="Female"> Female</label>
                        <label class="option"><input type="radio" name="gender" value="Other"> Other</label>
                    </div>
                </div>
            </div>
        </fieldset>

        <!-- Contact details -->
        <fieldset>
            <legend>Contact Details</legend>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">Email Address <span class="req">*</span></label>
                    <input type="email" id="email" name="email" placeholder="example@gmail.com">
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number <span class="req">*</span></label>
                    <input type="tel" id="phone" name="phone" placeholder="10-digit mobile number" maxlength="10">
                </div>
            </div>

            <div class="form-group">
                <label for="address">Address <span class="req">*</span></label>
                <textarea id="address" name="address" rows="3" placeholder="House no., street, city, PIN code"></textarea>
            </div>
        </fieldset>

        <!-- Educational details -->
        <fieldset>
            <legend>Educational Details</legend>

            <div class="form-row">
                <div class="form-group">
                    <label for="qualification">Qualification <span class="req">*</span></label>
                    <select id="qualification" name="qualification">
                        <option value="">-- Select Qualification --</option>
                        <option value="10th / SSLC">10th / SSLC</option>
                        <option value="12th / PUC">12th / PUC</option>
                        <option value="Diploma">Diploma</option>
                        <option value="Undergraduate">Undergraduate</option>
                        <option value="Postgraduate">Postgraduate</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="course">Course <span class="req">*</span></label>
                    <select id="course" name="course">
                        <option value="">-- Select Course --</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Information Science">Information Science</option>
                        <option value="Electronics and Communication">Electronics and Communication</option>
                        <option value="Electrical and Electronics">Electrical and Electronics</option>
                        <option value="Mechanical Engineering">Mechanical Engineering</option>
                        <option value="Civil Engineering">Civil Engineering</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label>Hobbies</label>
                <div class="option-group">
                    <label class="option"><input type="checkbox" name="hobbies[]" value="Reading"> Reading</label>
                    <label class="option"><input type="checkbox" name="hobbies[]" value="Sports"> Sports</label>
                    <label class="option"><input type="checkbox" name="hobbies[]" value="Music"> Music</label>
                    <label class="option"><input type="checkbox" name="hobbies[]" value="Coding"> Coding</label>
                    <label class="option"><input type="checkbox" name="hobbies[]" value="Travelling"> Travelling</label>
                </div>
            </div>
        </fieldset>

        <!-- Show / hide extra information using jQuery toggle() -->
        <button type="button" id="toggleInfo" class="link-btn">Show registration guidelines ▾</button>
        <div id="extraInfo" class="info-box" style="display:none;">
            <ul>
                <li>Enter your name exactly as it appears on your marks card.</li>
                <li>Use a valid email address; confirmation details are shown after submission.</li>
                <li>Phone number must contain exactly 10 digits.</li>
                <li>You can print your registration details from the result page.</li>
            </ul>
        </div>

        <div class="btn-row">
            <button type="submit" id="submitBtn" class="btn btn-primary">Submit</button>
            <button type="reset" id="resetBtn" class="btn btn-secondary">Reset</button>
        </div>
        <p id="clickMsg" class="click-msg"></p>
    </form>
</main>

<footer class="site-footer">
    &copy; <?php echo date('Y'); ?> Online Student Registration System &middot; Web Technology Assignment 2
</footer>

<script src="js/script.js"></script>
</body>
</html>
