<?php

require_once 'config.php';
require_once 'auth.php';

requireAdmin();


if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];
$error = "";
$success = "";



$stmt = $conn->prepare(
    "SELECT * FROM foods WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows == 0) {
    die("Food not found.");

}

$food = $result->fetch_assoc();

$stmt->close();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $food_name = trim($_POST['food_name'] ?? '');
    $category  = $_POST['category'] ?? '';
    $price     = $_POST['price'] ?? '';

    if ($food_name === "" || $category === "" || $price === "") {

        $error = "All fields are required.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE foods
             SET food_name = ?,
                 category = ?,
                 price = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ssdi",
            $food_name,
            $category,
            $price,
            $id
        );

        if ($stmt->execute()) {
            $success = "Food updated successfully!";
            $food['food_name'] = $food_name;
            $food['category']  = $category;
            $food['price']     = $price;
        } else {
            $error = "Failed to update food.";

        }
        $stmt->close();
    }

}
?>

<!DOCTYPE html>
<html>


<head>
    <title>Edit Food</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

    <h2>Edit Food</h2>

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
        <label>
            Food Name
        </label>

        <input
            type="text"
            name="food_name"
            value="<?= htmlspecialchars($food['food_name']); ?>"
            required
        >

        <label>Category</label>

        <select name="category" required>


            <option value="Food"<?= ($food['category'] == "Food") ? "selected" : ""; ?>>Food</option>
            <option value="Drink"<?= ($food['category'] == "Drink") ? "selected" : ""; ?>>Drink</option>

        </select>

        <label>Price</label>

        <input type="number" name="price" step="0.01" value="<?= $food['price']; ?>"required>
        <button type="submit">Update Food</button>
    </form>

</div>

</body>
</html>