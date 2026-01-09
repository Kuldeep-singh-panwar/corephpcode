<?php
include 'db.php';

$sql = "UPDATE users SET name=?,email=?,contact=?,qualification=? WHERE id=?";
$conn->prepare($sql)->execute([
    $_POST['name'],
    $_POST['email'],
    $_POST['contact'],
    json_encode($_POST['qualification']),
    $_POST['id']
]);
