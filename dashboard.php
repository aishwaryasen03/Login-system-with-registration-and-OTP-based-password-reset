<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5 text-center">
<h1>Hello, <?php echo $_SESSION['user']; ?> 🎉</h1>
<p>You are successfully logged in.</p>

<a href="logout.php" class="btn btn-danger mt-3">Logout</a>
</div>

</body>
</html>