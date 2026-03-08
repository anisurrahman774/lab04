function validateForm() {
    var isValid = true;

    var name = document.getElementById("name").value;
    var age = document.getElementById("age").value;
    var religion = document.getElementById("religion").value;
    var phone = document.getElementById("phone").value;

    document.getElementById("nameError").style.display = "none";
    document.getElementById("ageError").style.display = "none";
    document.getElementById("religionError").style.display = "none";
    document.getElementById("phoneError").style.display = "none";

    if (name.trim() == "") {
        document.getElementById("nameError").style.display = "block";
        isValid = false;
    }

    if (age == "" || age < 18) {
        document.getElementById("ageError").style.display = "block";
        isValid = false;
    }

    if (religion == "") {
        document.getElementById("religionError").style.display = "block";
        isValid = false;
    }

    if (phone == "" || phone.length != 11 || isNaN(phone)) {
        document.getElementById("phoneError").style.display = "block";
        isValid = false;
    }

    return isValid; 
}