<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$role = $_SESSION['role'] ?? '';
$username = $_SESSION['username'] ?? '';
?>

<div class="navbar">

    <div class="nav-left">

        <a href="index.php" class="nav-brand">🍔 Food Ordering</a>

        <a href="index.php">Dashboard</a>

        <?php if ($role === 'admin'): ?>

            <a href="add_food.php">Add Food</a>
            <a href="users.php">Users</a>
            <a href="orders.php">Orders</a>

        <?php else: ?>
            <a href="my_orders.php">My Orders</a>
        <?php endif; ?>

    </div>

    <div class="nav-right">
        <?php if (isset($_SESSION['user_id'])): ?>

            <span class="nav-user">
                <?= htmlspecialchars($username); ?>
                <span class="badge <?= $role == 'admin' ? 'badge-admin' : 'badge-user'; ?>">
                    <?= ucfirst(htmlspecialchars($role)); ?>
                </span>
            </span>

            <a href="logout.php" class="nav-logout">
                Logout
            </a>

        <?php else: ?>
            <a href="login.php">Login</a>

        <?php endif; ?>

    </div>

</div>