document.getElementById("edit-btn").addEventListener("click", function() {
    document.querySelectorAll(".profile-info input").forEach(input => input.disabled = false);
    document.getElementById("save-btn").classList.remove("hidden");
});

document.getElementById("save-btn").addEventListener("click", function() {
    document.querySelectorAll(".profile-info input").forEach(input => input.disabled = true);
    document.getElementById("save-btn").classList.add("hidden");
    alert("Profile updated successfully!");
});

document.getElementById("file-input").addEventListener("change", function(event) {
    let reader = new FileReader();
    reader.onload = function() {
        document.getElementById("profile-img").src = reader.result;
    };
    reader.readAsDataURL(event.target.files[0]);
});

document.getElementById("logout-btn").addEventListener("click", function() {
    if (confirm("Are you sure you want to log out?")) {
        window.location.href = "from.php";
    }
});
