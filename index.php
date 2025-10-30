<?php

require 'db.php';

$result = $conn->query('SELECT * FROM employee ORDER BY id DESC');


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>table</title>
</head>
<body>
    <h2>Curd system</h2>
    <hr>
    <button><a href="add.php">Add employee</a></button><br>

    <table>
        <tr>
            <th>ID</th>
            <th>NAME</th>
            <th>EMAIL</th>
            <th>DEPARTMENT</th>
            <th>SALARY</th>
            <th>ACTION</th>
            
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['department'] ?></td>
            <td><?= $row['salary'] ?></td>
            <td>
                <button><a href="edit.php?id=<?= $row['id'] ?>">edit</a></button>
                <button><a href="delete.php?id=<?= $row['id'] ?>">delete</a></button>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>


</body>
</html>