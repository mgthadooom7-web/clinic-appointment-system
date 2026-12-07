// document.addEventListener("DOMContentLoaded", () => {
//     const signupForm = document.getElementById("signupForm");
//     const fullnameField = document.getElementById("fullname");
//     const emailField = document.getElementById("email");
//     const passwordField = document.getElementById("password");
//     const confirmPasswordField = document.getElementById("confirm-password");
//     const errorMessage = document.getElementById("errorMessage");
// });




//     signupForm.addEventListener("submit", function(event) {
//         event.preventDefault();

//         const fullname = fullnameField.value.trim();
//         const email = emailField.value.trim();
//         const password = passwordField.value.trim();
//         const confirmPassword = confirmPasswordField.value.trim();

//         if (!fullname || !email || !password || !confirmPassword) {
//             showError("Please fill in all fields.");
//             return;
//         }

//         if (!validateEmail(email)) {
//             showError("Invalid email format.");
//             return;
//         }

//         if (password.length < 6) {
//             showError("Password must be at least 6 characters.");
//             return;
//         }

//         if (password !== confirmPassword) {
//             showError("Passwords do not match.");
//             return;
//         }

//         errorMessage.style.display = "none";
//         alert("Sign-Up Successful!");
//         signupForm.reset();
//     });

//     function showError(message) {
//         errorMessage.textContent = message;
//         errorMessage.style.display = "block";
//     }

//     function validateEmail(email) {
//         const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\\.[a-zA-Z]{2,}$/;
//         return emailPattern.test(email);
//     }
// 

document.addEventListener("DOMContentLoaded", function () {
    const signupForm = document.getElementById("signupForm");
    if (!signupForm) return;

    signupForm.addEventListener("submit", function (event) {
        const password = document.getElementById("password").value;
        const confirmPasswordField = document.getElementById("confirm-password");
        const confirmPassword = confirmPasswordField ? confirmPasswordField.value : null;
        const email = document.getElementById("email").value;

        const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        const passwordPattern = /^.{6,}$/; // At least 6 characters

        let errorMessage = "";

        if (!emailPattern.test(email)) {
            errorMessage += "❌ Invalid email format. Must contain '@'.\n";
        }

        if (password.length < 6) {
            errorMessage += "❌ Password must be at least 6 characters long.\n";
        }

        if (confirmPassword !== null && password !== confirmPassword) {
            errorMessage += "❌ Passwords do not match.\n";
        }

        if (errorMessage) {
            alert(errorMessage); // Alert Box ပြမယ်
            event.preventDefault(); // Form ကို submit မလုပ်နိုင်အောင် တားမယ်
        }
    });

    document.querySelectorAll("[data-password-toggle]").forEach((button) => {
        const input = document.getElementById(button.dataset.passwordToggle);
        if (!input) return;
        button.addEventListener("click", () => {
            const isHidden = input.type === "password";
            input.type = isHidden ? "text" : "password";
            button.setAttribute("aria-label", isHidden ? "Hide password" : "Show password");
            button.querySelector("i")?.classList.toggle("bx-hide", !isHidden);
            button.querySelector("i")?.classList.toggle("bx-show", isHidden);
        });
    });
    
});
