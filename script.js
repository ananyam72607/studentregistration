document.getElementById("registrationForm").addEventListener("submit", function(event) {

    let name = document.getElementById("fullname").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;

    if (name === "" || email === "" || phone === "") {
        alert("Please fill all required fields!");
        event.preventDefault();
    } else {
        alert("Registration form submitted successfully!");
    }

});