function validateForm() {
    let valid = true;

    document.getElementById("nameError").innerText = "";
    document.getElementById("emailError").innerText = "";
    document.getElementById("dobError").innerText = "";
    document.getElementById("passwordError").innerText = "";

    let name = document.getElementById("full_name").value.trim();
    let email = document.getElementById("email").value.trim();
    let dob = document.getElementById("dob").value.trim();
    let password = document.getElementById("password").value.trim();

    if (name === "") {
        document.getElementById("nameError").innerText = "Full name is required.";
        valid = false;
    }

    if (email === "" ) {
        document.getElementById("emailError").innerText = "Valid email is required.";
        valid = false;
    }

    if (dob === "") {
        document.getElementById("dobError").innerText = "Date of birth is required.";
        valid = false;
    }

    if (password.length < 6) {
        document.getElementById("passwordError").innerText = "Password must be at least 6 characters.";
        valid = false;
    }

    return valid;
}
