<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "registration_demo");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user'] = $user['name'];
        header("Location: dashboard.php");
        exit();
    } else {
        $_SESSION['message'] = "❌ Invalid Email or Password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container col-md-5 mt-5">
<div class="card p-4 shadow">

<h2 class="text-center">Login</h2>

<?php
if(isset($_SESSION['message'])) {
    echo "<div class='alert alert-danger'>".$_SESSION['message']."</div>";
    unset($_SESSION['message']);
}
?>

<form method="POST">
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button class="btn btn-success w-100">Login</button>
</form>

<p class="text-center mt-3">
Don't have an account? <a href="register.php">Register</a>
</p>
<p class="text-center mt-2">
  <a href="forgot_password.php">Forgot Password?</a>
</p>

</div>
</div>

</body>
</html>