<?php
require_once 'config.php';
require_once 'auth.php';

requireLogin();

$user_id = $_SESSION['user_id'];

$sql = "
SELECT
    orders.id,
    orders.total,
    orders.status,
    orders.ordered_at,
    foods.food_name,
    foods.category,
    order_items.quantity,
    order_items.price
FROM orders
JOIN order_items ON orders.id = order_items.order_id
JOIN foods ON order_items.food_id = foods.id
WHERE orders.user_id = ?
ORDER BY orders.ordered_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">
    <h2>My Orders</h2>

    <a href="index.php" class="add-btn">← Back to Dashboard</a>
    
    <table>

        <tr>
            <th>Order #</th>
            <th>Food</th>
            <th>Category</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>

        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>

            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['food_name']); ?></td>
                <td><?= htmlspecialchars($row['category']); ?></td>
                <td>₱<?= number_format($row['price'],2); ?></td>
                <td><?= $row['quantity']; ?></td>
                <td>₱<?= number_format($row['total'],2); ?></td>
                <td><?= $row['status']; ?></td>
                <td><?= $row['ordered_at']; ?></td>
            </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="8">No orders found.</td>
            </tr>

        <?php endif; ?>

    </table>

</div>

</body>
</html>