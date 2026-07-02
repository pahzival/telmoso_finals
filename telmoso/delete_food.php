<?php

require_once 'config.php';
require_once 'auth.php';

requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare(
    "SELECT food_name FROM foods WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();


if ($result->num_rows == 0) {
    die("Food not found.");
}

$food = $result->fetch_assoc();

$stmt->close();

$stmt = $conn->prepare(
    "DELETE FROM foods WHERE id = ?"
);

$stmt->bind_param(
    "i",
    $id
);

if ($stmt->execute()) {
    header("Location: index.php?msg=deleted");
    exit;

} else {
    die("Delete failed.");
}

$stmt->close();

?>