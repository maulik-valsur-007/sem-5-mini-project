document.getElementById("registerForm").addEventListener("submit", function(e) {

    e.preventDefault();

    const form = new FormData(this);

    const errorMessage = document.getElementById("registerError");

    // Clear previous error
    errorMessage.textContent = "";
    errorMessage.style.display = "none";


    const password = form.get("password");
    const confirm = form.get("confirm_password");


    // Check password match

    if (password !== confirm) {

        errorMessage.textContent =
            "Passwords do not match!";

        errorMessage.style.display = "block";

        return;
    }


    // Send registration data

    fetch("backend/register.php", {

        method: "POST",

        body: form

    })

    .then(response => response.json())

    .then(data => {

        if (data.success) {

            // No popup
            window.location.href = "index.html";

        } else {

            // Show error on page
            errorMessage.textContent =
                data.message || "Registration failed.";

            errorMessage.style.display = "block";

        }

    })

    .catch(error => {

        console.log(error);

        errorMessage.textContent =
            "Server Error. Please try again.";

        errorMessage.style.display = "block";

    });

});