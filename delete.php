<?php
include 'db.php';
$conn->prepare("DELETE FROM users WHERE id=?")->execute([$_GET['id']]);
