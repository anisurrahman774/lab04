<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $age = $_POST["age"];
    $religion = $_POST["religion"];
    $phone = $_POST["phone"];

    $sql = "INSERT INTO biodata (name, age, religion, phone) VALUES ('$name', '$age', '$religion', '$phone')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('BioData Submitted Successfully!');</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Matrimonial BioData Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="form-container">
    <h2 style="text-align: center; color: #0056b3; margin-top: 0;">Matrimonial BioData</h2>
    
    <!-- ডেটাবেসের ডাটা দেখার লিংক -->
    <a href="read.php" style="display:block; text-align:center; margin-bottom:15px; color: #0056b3; font-weight: bold;">View Saved BioData</a>

    <form id="bioForm" method="POST" action="" onsubmit="return validateForm()">

        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" id="name" name="name" placeholder="Enter Full Name">
            <span id="nameError" class="error-message">Name is required</span>
        </div>

        <div class="form-group">
            <label>Age:</label>
            <input type="number" id="age" name="age" placeholder="Enter Age">
            <span id="ageError" class="error-message">Valid age (18 or older) is required</span>
        </div>

        <div class="form-group">
            <label>Religion:</label>
            <select id="religion" name="religion">
                <option value="">--Select Religion--</option>
                <option value="Islam">Islam</option>
                <option value="Hinduism">Hinduism</option>
                <option value="Christianity">Christianity</option>
                <option value="Buddhism">Buddhism</option>
            </select>
            <span id="religionError" class="error-message">Please select your religion</span>
        </div>

        <div class="form-group">
            <label>Phone Number:</label>
            <input type="text" id="phone" name="phone" placeholder="Enter 11-digit Number">
            <span id="phoneError" class="error-message">Enter a valid 11-digit phone number</span>
        </div>

        <button type="submit" class="submit-btn">Submit BioData</button>

    </form>
</div>

<script src="java.js"></script>

</body>
</html>