<?php
include 'db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $result = $conn->query("SELECT * FROM biodata WHERE id=$id");
    $row = $result->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $age = $_POST["age"];
    $religion = $_POST["religion"];
    $phone = $_POST["phone"];

    $sql = "UPDATE biodata SET name='$name', age='$age', religion='$religion', phone='$phone' WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        header("Location: read.php"); 
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update BioData</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h2 style="text-align: center; color: #0056b3; margin-top: 0;">Update BioData</h2>
    
    <form method="POST" action="">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="name" value="<?php echo $row['name']; ?>" required>
        </div>
        <div class="form-group">
            <label>Age:</label>
            <input type="number" name="age" value="<?php echo $row['age']; ?>" required>
        </div>
        <div class="form-group">
            <label>Religion:</label>
            <select name="religion" required>
                <option value="Islam" <?php if($row['religion']=='Islam') echo 'selected'; ?>>Islam</option>
                <option value="Hinduism" <?php if($row['religion']=='Hinduism') echo 'selected'; ?>>Hinduism</option>
                <option value="Christianity" <?php if($row['religion']=='Christianity') echo 'selected'; ?>>Christianity</option>
                <option value="Buddhism" <?php if($row['religion']=='Buddhism') echo 'selected'; ?>>Buddhism</option>
            </select>
        </div>
        <div class="form-group">
            <label>Phone Number:</label>
            <input type="text" name="phone" value="<?php echo $row['phone']; ?>" required>
        </div>
        <button type="submit" class="submit-btn">Update BioData</button>
    </form>
</div>
</body>
</html>