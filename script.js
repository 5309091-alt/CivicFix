
function validateForm() {

    let name = document.getElementById("name").value;
    let description = document.getElementById("description").value;

    // Check name
    if (name.trim() === "") {
        alert("Please enter your name.");
        return false;
    }

    // Check description
    if (description.trim().length < 10) {
        alert("Complaint description must contain at least 10 characters.");
        return false;
    }

    alert("Your complaint is ready to submit!");

    return true;
}
