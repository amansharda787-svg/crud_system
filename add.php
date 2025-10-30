<?php

require 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $salary = trim($_POST['salary']);


    $stmt = $conn->prepare("INSERT INTO employee (name,email,department,salary) VALUES (?,?,?,?) ");
    $stmt->bind_param('sssd',$name,$email,$department,$salary);


    if($stmt->execute()){

        header('Location: index.php');
        exit();

    } else {

        echo $stmt->error;
    }




}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>add</title>
</head>
<body>
    <form method="post">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Department: <input type="text" name="department" required><br><br>
        Salary: <input type="number" name="salary" required><br><br>
        <button type="submit" >add employe</button>
    </form>
</body>
</html>