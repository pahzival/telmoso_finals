<?php

require_once 'config.php';
require_once 'auth.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = (int) $_POST['id'];

    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'];

    if ($password !== "") {
        $password_hash = password_hash(
            $password,
            PASSWORD_DEFAULT
        );
        $stmt = $conn->prepare(
            "UPDATE users
             SET username = ?,
                 password_hash = ?,
                 role = ?
             WHERE id = ?"
        );
        $stmt->bind_param(
            "sssi",
            $username,
            $password_hash,
            $role,
            $id
        );
    } else {
        $stmt = $conn->prepare(
            "UPDATE users
             SET username = ?,
                 role = ?
             WHERE id = ?"
        );
        $stmt->bind_param(
            "ssi",
            $username,
            $role,
            $id
        );
    }
    $stmt->execute();

    header("Location: users.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];

    if ($id == $_SESSION['user_id']) {
        die("You cannot delete your own account.");
    }

    $stmt = $conn->prepare(
        "DELETE FROM users WHERE id = ?"
    );

    $stmt->bind_param(
        "i",
        $id
    );

    $stmt->execute();

    header("Location: users.php");
    exit;

}


$result = $conn->query(
    "SELECT *
     FROM users
     ORDER BY id ASC"
);

?>


<!DOCTYPE html>
<html>

<head>
    <title>User Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container">

<h2>👥 User Management</h2>

<table>

<tr>
<th>ID</th>
<th>Username</th>
<th>Email</th>
<th>Role</th>
<th>Actions</th>
</tr>





<?php while ($row = $result->fetch_assoc()): ?>



<tr>



<form method="POST">


<td>

<?= $row['id']; ?>

<input
type="hidden"
name="id"
value="<?= $row['id']; ?>"
>

</td>





<td>


<input

type="text"

name="username"

value="<?= htmlspecialchars($row['username']); ?>"

required

>


</td>





<td>

<?= htmlspecialchars($row['email']); ?>

</td>





<td>


<select name="role">


<option value="user"
<?= $row['role']=="user" ? "selected" : ""; ?>>

User

</option>



<option value="admin"
<?= $row['role']=="admin" ? "selected" : ""; ?>>

Admin

</option>


</select>


<input

type="password"

name="password"

placeholder="New password"

>




<button 
type="submit"
class="edit-btn">

Save

</button>



</form>





<a

href="users.php?delete=<?= $row['id']; ?>"

class="delete-btn"

onclick="return confirm('Delete this user?')"

>

Delete

</a>



</td>



</tr>




<?php endwhile; ?>



</table>



</div>



</body>


</html>