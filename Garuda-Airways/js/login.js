document.getElementById("loginForm").addEventListener("submit", function (e) {

    e.preventDefault();

    const form = new FormData(this);

    const errorMessage = document.getElementById("loginError");

    // Clear old error
    errorMessage.textContent = "";
    errorMessage.style.display = "none";

    fetch("backend/login.php", {

        method: "POST",
        body: form

    })

    .then(response => response.json())

    .then(data => {

        if (data.success === true) {

            // Direct login - NO POPUP
            window.location.href = "home.php";

        } else {

            // Show error below password
            errorMessage.textContent =
                data.message || "Invalid email or password.";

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