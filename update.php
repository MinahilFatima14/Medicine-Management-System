<?php
include "config.php";

$stmt = $conn->prepare("
    UPDATE medicines 
    SET name=?, quantity=?, price=? 
    WHERE id=?
");

$stmt->execute([
    $_POST['name'],
    $_POST['quantity'],
    $_POST['price'],
    $_POST['id']
]);

header("Location: index.php");
exit();
?>
