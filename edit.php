<?php

require 'db.php';

if(!isset($_GET['id'])) die('id minging');
$id = $_GET['id'];


$stmt = $conn->prepare('SELECT * FROM employee WHERE id=? ');
$stmt->bind_param('i',$id);
$stmt->execute();
$emp = $stmt->get_result()->fetch_assoc();

if(!$emp) echo 'no employe';


if($_SERVER['REQUEST_METHOD'] == 'POST') {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $department = trim($_POST['department']);
    $salary = trim($_POST['salary']);


    $stmt = $conn->prepare('UPDATE employee SET name=?,email=?,department=?,salary=? WHERE id=? ');
    $stmt->bind_param('sssdi', $name,$email,$department,$salary,$id);


    if( $stmt->execute()){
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
    <title>edit</title>
</head>
<body>
    <form method="post">
         Name: <input type="text" value="<?= $emp['name'] ?>" name="name" required><br><br>
        Email: <input type="email" value="<?= $emp['email'] ?>" name="email" required><br><br>
        Department: <input type="text" value="<?= $emp['department'] ?>" name="department" required><br><br>
        Salary: <input type="number" value="<?= $emp['salary'] ?>" name="salary" required><br><br>
        <button type="submit" >Update</button>
    </form>
</body>
</html>