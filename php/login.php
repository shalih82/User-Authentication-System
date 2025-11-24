<?php
require 'db.php';
require 'vendor/autoload.php'; // For Redis
$redis = new Predis\Client();

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $stmt = $mysqli->prepare("SELECT id, password FROM users WHERE username=?");
    $stmt->bind_param("s", $_POST['username']);
    $stmt->execute();
    $stmt->bind_result($id, $hash);
    if($stmt->fetch() && password_verify($_POST['password'], $hash)){
        $token = bin2hex(random_bytes(16));
        $redis->set($token, $id);
        echo json_encode(['status'=>'success', 'token'=>$token]);
    } else {
        echo json_encode(['status'=>'fail']);
    }
}
?>
