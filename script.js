// ===== Lecture 5: JavaScript (Events, addEventListener, DOM) =====

// ---------- 1) Register form ki validation (Form Event: submit) ----------
const registerForm = document.getElementById("registerForm");

// Ye script login page par bhi chalti hai, wahan registerForm nahi hota, is liye pehle check karte hain
if (registerForm) {
    // addEventListener (Recommended Method)
    registerForm.addEventListener("submit", function (e) {
        const pass  = document.getElementById("password").value;
        const cpass = document.getElementById("confirm").value;
        const age   = document.getElementById("age").value;
        const phone = document.getElementById("phone").value;

        // e.preventDefault() form ko submit hone se rok deta hai.
        // Yani ghalti ho to data server tak jata hi nahi, user ko foran browser mein hi alert mil jata hai.
        if (pass.length < 6) {
            alert("Password must be at least 6 characters.");
            e.preventDefault();
        } else if (pass !== cpass) {
            alert("Passwords do not match.");
            e.preventDefault();
        } else if (age < 1 || age > 120) {
            alert("Please enter a valid age.");
            e.preventDefault();
        } else if (phone.length < 10) {
            alert("Please enter a valid phone number.");
            e.preventDefault();
        }
    });
}

// ---------- 2) Show / Hide Password (Click Event + DOM Manipulation) ----------
const showPass = document.getElementById("showPass");

if (showPass) {
    showPass.addEventListener("click", function () {
        const fields = document.querySelectorAll(".pass-field");

        // Lecture 5: forEach se array/list ke har item par kaam
        fields.forEach(function (field) {
            // input ki type "password" se "text" karne par password nazar aane lagta hai.
            field.type = showPass.checked ? "text" : "password";
        });
    });
}
