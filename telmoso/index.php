<?php
require_once 'config.php';
require_once 'auth.php';

requireLogin();

$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';
$sort = $_GET['sort'] ?? '';

$sql = "SELECT * FROM foods WHERE 1=1";

if ($search != '') {
    $search = $conn->real_escape_string($search);
    $sql .= " AND food_name LIKE '%$search%'";
}

if ($category != '') {
    $category = $conn->real_escape_string($category);
    $sql .= " AND category='$category'";
}

if ($sort == "low") {
    $sql .= " ORDER BY price ASC";
} elseif ($sort == "high") {
    $sql .= " ORDER BY price DESC";
} else {
    $sql .= " ORDER BY id DESC";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>🍔 Food Ordering System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if (file_exists("navbar.php")) {
    include "navbar.php";
}
?>

<div class="container">

    <h2>Food Ordering Dashboard</h2>

    <p style="text-align:center;color:white;">
        Welcome,
        <b><?= htmlspecialchars(getUsername()); ?></b>
        (<?= ucfirst($_SESSION['role']); ?>)
    </p>

    <?php if (isAdmin()): ?>

        <a href="add_food.php" class="add-btn">+ Add Food</a>
        <a href="users.php" class="add-btn">Users</a>
        <a href="orders.php" class="add-btn">Orders</a>

    <?php else: ?>

        <a href="my_orders.php" class="add-btn">My Orders</a>

    <?php endif; ?>

    <form method="GET" class="filters">

        <input
            type="text"
            name="search"
            placeholder="Search food..."
            value="<?= htmlspecialchars($search) ?>"
        >

        <select name="category">
            <option value="">All</option>

            <option value="Food"
                <?= ($category == "Food") ? 'selected' : ''; ?>>
                Food
            </option>

            <option value="Drink"
                <?= ($category == "Drink") ? 'selected' : ''; ?>>
                Drink
            </option>
        </select>

        <select name="sort">
            <option value="">Default</option>

            <option value="low"
                <?= ($sort == "low") ? 'selected' : ''; ?>>
                Price Low → High
            </option>

            <option value="high"
                <?= ($sort == "high") ? 'selected' : ''; ?>>
                Price High → Low
            </option>
        </select>
        <button type="submit">Filter</button>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Price</th>

            <?php if (isAdmin()): ?>
                <th>Actions</th>
            <?php else: ?>
                <th>Quantity</th>
                <th>Order</th>
            <?php endif; ?>
        </tr>

        <?php while ($row = $result->fetch_assoc()): ?>

            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['food_name']) ?></td>
                <td><?= htmlspecialchars($row['category']) ?></td>
                <td>₱<?= number_format($row['price'], 2) ?></td>

                    <td>
                        <a class="product-edit-btn" href="edit_food.php?id=<?= $row['id'] ?>">Edit</a>
                        <a class="product-delete-btn" href="delete_food.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this food?')">Delete</a>
                    </td>

                <?php else: ?>
                    <form action="order.php" method="POST">
                        <input
                            type="hidden"
                            name="food_id"
                            value="<?= $row['id'] ?>"
                        >
                        <td>
                            <input
                                type="number"
                                name="quantity"
                                value="1"
                                min="1"
                                style="width:60px;"
                            >
                        </td>
                        <td>
                            <button type="submit">
                                Order
                            </button>
                        </td>
                    </form>
                <?php endif; ?>
            </tr>

        <?php endwhile; ?>

    </table>

</div>

</body>
</html>