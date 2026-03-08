<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>View BioData</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f7f6; text-align: center; padding: 20px;}
        table { width: 80%; margin: 20px auto; border-collapse: collapse; background: white; box-shadow: 0px 4px 8px rgba(0,0,0,0.1);}
        th, td { border: 1px solid #ccc; padding: 10px; text-align: center; }
        th { background-color: #0056b3; color: white; }
        a { text-decoration: none; padding: 6px 12px; color: white; border-radius: 4px; font-size: 14px;}
        .edit-btn { background-color: #28a745; }
        .delete-btn { background-color: #dc3545; }
        .add-btn { background-color: #0056b3; display: inline-block; margin-top: 20px; font-size: 16px;}
    </style>
</head>
<body>
    <h2>All Matrimonial BioData</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Religion</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT * FROM biodata";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['name']}</td>
                    <td>{$row['age']}</td>
                    <td>{$row['religion']}</td>
                    <td>{$row['phone']}</td>
                    <td>
                        <a href='update.php?id={$row['id']}' class='edit-btn'>Edit</a> 
                        <a href='delete.php?id={$row['id']}' class='delete-btn' onclick='return confirm(\"Are you sure you want to delete this?\")'>Delete</a>
                    </td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No records found</td></tr>";
        }
        ?>
    </table>
    <a href="create.php" class="add-btn">Add New BioData</a>
</body>
</html>