<?php

require_once 'config.php';
require_once 'auth.php';

requireAdmin();

$error = "";
$success = "";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $food_name = trim($_POST['food_name'] ?? '');
    $category  = $_POST['category'] ?? '';
    $price     = $_POST['price'] ?? '';

    if ($food_name === "" || $category === "" || $price === "") {
        $error = "All fields are required.";
        
    } else {

        $stmt = $conn->prepare(
            "INSERT INTO foods(food_name, category, price)
             VALUES (?, ?, ?)"
        );

        $stmt->bind_param(
            "ssd",
            $food_name,
            $category,
            $price
        );

        if ($stmt->execute()) {
            $success = "Food added successfully!";
        } else {
            $error = "Failed to add food.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Food</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container">

    <h2>🍔 Add Food</h2>

    <a href="index.php" class="add-btn"> ← Back to Dashboard</a>

    <?php if ($error): ?>
        <div class="error">
            <?= htmlspecialchars($error); ?>
        </div>

    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success">
            <?= htmlspecialchars($success); ?>
        </div>

    <?php endif; ?>

    <form method="POST">
        <label>Food Name</label>


        <input type="text" name="food_name" placeholder="Enter food name">

        <label>Category</label>

        <select name="category" required>
            <option value=""> Category</option>
            <option value="Food">Food</option>
            <option value="Drink">Drink</option>
        </select>

        <label>Price</label>

        <input type="number" name="price" step="0.01" placeholder="Enter price" required>
        <button type="submit">Add Food</button>
    </form>

</div>

</body>
</html> 