function validateForm() {

    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let mobile = document.getElementById("mobile").value;

    let error = document.getElementById("error");

    // Empty field check
    if (name == "" || email == "" || mobile == "") {
        error.innerHTML = "All fields are required!";
        return false;
    }

    // Email validation
    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

    
    if (!email.match(emailPattern)) {
        error.innerHTML = "Enter valid email!";
        return false;
    }

    // Mobile validation (10 digits)
    let mobilePattern = /^[0-9]{10}$/;
    if (!mobile.match(mobilePattern)) {
        error.innerHTML = "Enter valid 10-digit mobile number!";
        return false;
    }

    alert("Form submitted successfully!");
    return true;
}