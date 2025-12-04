<?php
include "config.php";

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM medicines WHERE id = ?");
$stmt->execute([$id]);

header("Location: index.php");
exit();
?>
