<?php
require 'db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $stmt = $mysqli->prepare("INSERT INTO users(username, password, age, dob, contact) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiss", $_POST['username'], password_hash($_POST['password'], PASSWORD_DEFAULT),
        $_POST['age'], $_POST['dob'], $_POST['contact']);
    if($stmt->execute()){
        echo "Registered successfully";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
