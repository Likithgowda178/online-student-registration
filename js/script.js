/* ==========================================================
   Online Student Registration System - JavaScript & jQuery
   ========================================================== */

/* ---------------------------------------------
   PART 1: JavaScript form validation
   Attached to the form's onsubmit event.
   --------------------------------------------- */
function validateForm() {
    var errors = [];
    var firstInvalid = null;

    // Clear old error highlighting
    var old = document.querySelectorAll(".input-error");
    for (var i = 0; i < old.length; i++) {
        old[i].classList.remove("input-error");
    }

    function markError(id, message) {
        errors.push(message);
        var el = document.getElementById(id);
        if (el) {
            el.classList.add("input-error");
            if (!firstInvalid) firstInvalid = el;
        }
    }

    // 1. Name must be entered (letters, spaces and dots only)
    var name = document.getElementById("name").value.trim();
    if (name === "") {
        markError("name", "Please enter your name.");
    } else if (!/^[A-Za-z][A-Za-z .]{1,59}$/.test(name)) {
        markError("name", "Name should contain only letters, spaces and dots.");
    }

    // Date of birth must be selected and in the past
    var dob = document.getElementById("dob").value;
    if (dob === "") {
        markError("dob", "Please select your date of birth.");
    } else if (new Date(dob) >= new Date()) {
        markError("dob", "Date of birth must be in the past.");
    }

    // 4. Gender must be selected
    var gender = document.querySelector('input[name="gender"]:checked');
    if (!gender) {
        errors.push("Please select your gender.");
    }

    // 2. Email format
    var email = document.getElementById("email").value.trim();
    var emailPattern = /^[^\s@]+@[^\s@]+\.[A-Za-z]{2,}$/;
    if (email === "") {
        markError("email", "Please enter your email address.");
    } else if (!emailPattern.test(email)) {
        markError("email", "Please enter a valid email address (e.g. name@gmail.com).");
    }

    // 3. Phone number: exactly 10 digits
    var phone = document.getElementById("phone").value.trim();
    if (phone === "") {
        markError("phone", "Please enter your phone number.");
    } else if (!/^[0-9]{10}$/.test(phone)) {
        markError("phone", "Phone number must contain exactly 10 digits.");
    }

    // Address must be entered
    var address = document.getElementById("address").value.trim();
    if (address === "") {
        markError("address", "Please enter your address.");
    }

    // Qualification must be selected
    if (document.getElementById("qualification").value === "") {
        markError("qualification", "Please select your qualification.");
    }

    // 5. Course must be selected
    if (document.getElementById("course").value === "") {
        markError("course", "Please select a course.");
    }

    // 6. Display an alert if anything is missing / invalid
    if (errors.length > 0) {
        alert("Please correct the following:\n\n- " + errors.join("\n- "));
        if (firstInvalid) firstInvalid.focus();
        return false;
    }

    return true;
}

/* ---------------------------------------------
   PART 2: Print functionality (result page)
   --------------------------------------------- */
function printPage() {
    window.print();
}

/* ---------------------------------------------
   PART 3: jQuery interactive features
   --------------------------------------------- */
if (window.jQuery) {
    // ready(): runs once the page (DOM) has loaded
    $(document).ready(function () {

        // Display a welcome message
        var hour = new Date().getHours();
        var greeting = hour < 12 ? "Good morning" : (hour < 17 ? "Good afternoon" : "Good evening");
        $("#welcome-msg")
            .text(greeting + "! Welcome to the Online Student Registration System. Please fill in the form below to register.")
            .fadeIn(800);

        // focus(): highlight the field the user is typing in
        $("input, select, textarea").focus(function () {
            $(this).addClass("highlight");
        });

        // blur(): remove the highlighting when the user leaves the field
        $("input, select, textarea").blur(function () {
            $(this).removeClass("highlight");
            // Clear the red error border once the field has a value
            if ($.trim($(this).val()) !== "") {
                $(this).removeClass("input-error");
            }
        });

        // Allow only digits in the phone field
        $("#phone").on("input", function () {
            $(this).val($(this).val().replace(/[^0-9]/g, ""));
        });

        // toggle(): show / hide the registration guidelines
        $("#toggleInfo").click(function () {
            $("#extraInfo").slideToggle(300);
            var isHidden = $(this).text().indexOf("Show") === 0;
            $(this).text(isHidden ? "Hide registration guidelines ▴" : "Show registration guidelines ▾");
        });

        // click(): display a message when the buttons are clicked
        $("#submitBtn").click(function () {
            $("#clickMsg").text("Checking your details...").hide().fadeIn(200);
        });

        $("#resetBtn").click(function () {
            if (!confirm("Are you sure you want to clear all the entered information?")) {
                return false; // cancel the reset
            }
            $(".input-error").removeClass("input-error");
            $("#clickMsg").text("The form has been cleared.").hide().fadeIn(200);
        });

        // Clear the "checking" message if validation fails
        $("#regForm").on("submit", function () {
            setTimeout(function () {
                if ($(".input-error").length || !$('input[name="gender"]:checked').length) {
                    $("#clickMsg").text("");
                }
            }, 0);
        });

        // Result page: message before printing
        $("#printBtn").click(function () {
            $("#clickMsg").text("Opening the print dialog...").hide().fadeIn(200);
        });
    });
}
