// ===== Lecture 5: JavaScript (Events, addEventListener, DOM) =====
// Ye ek hi file saare pages par lagi hai. Har kaam se pehle check karte hain ke wo element us page par hai ya nahi.

// ---------- 1) Register form ki validation (Form Event: submit) ----------
const registerForm = document.getElementById("registerForm");

if (registerForm) {
    // Lecture 5: addEventListener (Recommended Method)
    registerForm.addEventListener("submit", function (e) {
        const pass  = document.getElementById("password").value;
        const cpass = document.getElementById("confirm").value;
        const age   = document.getElementById("age").value;
        const phone = document.getElementById("phone").value;
        const role  = document.getElementById("role").value;
        const spec  = document.getElementById("specialization").value;

        // e.preventDefault() form ko submit hone se rok deta hai, yani ghalti ho to data server tak jata hi nahi.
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
        } else if (role === "doctor" && spec === "") {
            alert("Please select your specialization.");
            e.preventDefault();
        }
    });
}

// ---------- 2) Doctor chunne par Specialization box dikhana (Change Event + DOM) ----------
const roleSelect = document.getElementById("role");
const specBox    = document.getElementById("specBox");

if (roleSelect && specBox) {
    roleSelect.addEventListener("change", function () {
        // NAYI CHEEZ (Roman Urdu): style.display se kisi element ko dikhaya ya chhupaya ja sakta hai.
        specBox.style.display = (roleSelect.value === "doctor") ? "block" : "none";
    });
}

// ---------- 3) Show / Hide Password (Click Event) ----------
const showPass = document.getElementById("showPass");

if (showPass) {
    showPass.addEventListener("click", function () {
        const fields = document.querySelectorAll(".pass-field");

        // Lecture 5: forEach se list ke har item par kaam
        fields.forEach(function (field) {
            // input ki type "password" se "text" karne par password nazar aane lagta hai.
            field.type = showPass.checked ? "text" : "password";
        });
    });
}

// ---------- 4) "Kya aap waqai ye karna chahte hain?" confirm box ----------
// NAYI CHEEZ (Roman Urdu): Jis form par class="confirm-form" ho (jaise Delete / Reject / Cancel),
// submit se pehle confirm() box aata hai. Message form ke data-message attribute se milta hai.
// "Cancel" dabane par e.preventDefault() form ko jaane se rok deta hai.
const confirmForms = document.querySelectorAll(".confirm-form");

confirmForms.forEach(function (form) {
    form.addEventListener("submit", function (e) {
        if (!confirm(form.dataset.message)) {
            e.preventDefault();
        }
    });
});


