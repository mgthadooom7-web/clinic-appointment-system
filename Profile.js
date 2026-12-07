// Profile Image Upload
document.getElementById("file-input")?.addEventListener("change", function(event) {
    let reader = new FileReader();
    reader.onload = function() {
        document.getElementById("profile-img").src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
});

// Logout Confirmation
document.getElementById("logout-btn")?.addEventListener("click", function() {
    if (confirm("Are you sure you want to log out?")) {
        window.location.href = "logout.php";
    }
});

// Dark Mode Toggle
document.getElementById("dark-mode-toggle")?.addEventListener("click", function() {
    document.body.classList.toggle("dark-mode");
});
