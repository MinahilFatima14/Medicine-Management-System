<?php
include "config.php";

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->execute([$id]);
$medicine = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Medicine</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="dashboard">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>Pharmacy</h2>
        <a href="index.php">Dashboard</a>
        <a href="add_medicine.php">Add Medicine</a>
    </aside>

    <!-- Main Content -->
    <div class="main-content">

        <!-- Topbar -->
        <header class="topbar">
            <h1>Edit Medicine</h1>
            <a href="index.php" class="btn add-btn">← Back</a>
        </header>

        <!-- Edit Form -->
        <section class="content-section">

            <form action="update.php" method="POST" class="form-card">

                <input type="hidden" name="id" value="<?= $medicine['id'] ?>">

                <label>Name</label>
                <input 
                    type="text" 
                    name="name" 
                    value="<?= $medicine['name'] ?>" 
                    required
                >

                <label>Quantity</label>
                <input 
                    type="number" 
                    name="quantity" 
                    value="<?= $medicine['quantity'] ?>" 
                    required
                >

                <label>Price (PKR)</label>
                <input 
                    type="number" 
                    name="price" 
                    value="<?= $medicine['price'] ?>" 
                    required
                >

                <button class="btn add-btn">Update Medicine</button>

            </form>

        </section>

    </div>
</div>

</body>
</html>
