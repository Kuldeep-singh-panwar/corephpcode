<?php
include 'db.php';

$data = [
    $_POST['name'],
    $_POST['email'],
    $_POST['contact'],
    json_encode($_POST['qualification'])
];

$sql = "INSERT INTO users (name,email,contact,qualification) VALUES (?,?,?,?)";
$conn->prepare($sql)->execute($data);
