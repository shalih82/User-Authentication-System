<?php
require 'db.php';
require 'vendor/autoload.php';
$redis = new Predis\Client();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $token = $_POST['token'];
    $user_id = $redis->get($token);
    if(!$user_id) { echo "Invalid session"; exit; }
if($_POST['action'] == 'view'){
        $stmt = $mysqli->prepare("SELECT username, age, dob, contact FROM users WHERE id=?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $stmt->bind_result($username, $age, $dob, $contact);
        $stmt->fetch();
        echo json_encode([
            'username' => $username,
            'age' => $age,
            'dob' => $dob,
            'contact' => $contact
        ]);
    }
    if($_POST['action'] == 'update'){
        $stmt = $mysqli->prepare("UPDATE users SET age=?, dob=?, contact=? WHERE id=?");
        $stmt->bind_param("issi", $_POST['age'], $_POST['dob'], $_POST['contact'], $user_id);
        if($stmt->execute()){
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => $stmt->error]);
        }
    }
}
?>
