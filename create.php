<?php
include "config.php";

if (isset($_POST['name'])) {

    $stmt = $conn->prepare("
        INSERT INTO medicines (name, quantity, price)
        VALUES (?, ?, ?)
    ");

    $stmt->execute([
        $_POST['name'],
        $_POST['quantity'],
        $_POST['price']
    ]);

    header("Location: index.php");
    exit();
}
?>
