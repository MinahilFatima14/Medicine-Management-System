<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Medicine</title>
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
        <h1>Add New Medicine</h1>
    </header>

    <section class="content-section">

        <form action="create.php" method="POST" class="form-card">

            <label>Medicine Name</label>
            <input type="text" name="name" required>

            <label>Quantity</label>
            <input type="number" name="quantity" required>

            <label>Price (PKR)</label>
            <input type="number" name="price" required>

            <button type="submit" class="btn add-btn">Add Medicine</button>
        </form>

    </section>
</div>

</div>

</body>
</html>
