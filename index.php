<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Medicines Dashboard</title>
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

<!-- Main -->
<div class="main-content">

    <header class="topbar">
        <h1>Medicines Inventory</h1>
        <a href="add_medicine.php" class="btn add-btn">+ Add Medicine</a>
    </header>

    <section class="content-section">

   <table class="medicine-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php
        include("config.php");

        $stmt = $conn->prepare("SELECT * FROM medicines ORDER BY id DESC");
        $stmt->execute();
        $data = $stmt->fetchAll();

        foreach ($data as $row) {
            echo "
            <tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['quantity']}</td>
                <td>{$row['price']}</td>
                <td>
                    <a href='edit.php?id={$row['id']}' class='btn edit-btn'>Edit</a>
                    <a href='delete.php?id={$row['id']}' class='btn delete-btn'
                    onclick='return confirm(\"Delete this item?\")'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </tbody>
</table>

    </section>
</div>

</div>

</body>
</html>
