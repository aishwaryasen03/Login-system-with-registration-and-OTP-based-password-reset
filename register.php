<?php
$conn = mysqli_connect("localhost", "root", "", "registration_demo");

session_start(); // to store messages

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password != $confirm_password) {
        $_SESSION['message'] = "❌ Passwords do not match!";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (name, email, phone, password) VALUES ('$name', '$email', '$phone', '$hashed_password')";
        
        if (mysqli_query($conn, $sql)) {
            $_SESSION['message'] = "✅ Registration Successful! Please Login.";
            header("Location: login.php");
            exit();
        } else {
            $_SESSION['message'] = "⚠️ Email already exists!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container col-md-5 mt-5">
<div class="card p-4 shadow">

<h2 class="text-center">Register</h2>

<?php
if(isset($_SESSION['message'])) {
    echo "<div class='alert alert-info'>".$_SESSION['message']."</div>";
    unset($_SESSION['message']);
}
?>

<form method="POST">

<input type="text" name="name" class="form-control mb-2" placeholder="Full Name" required>
<input type="email" name="email" class="form-control mb-2" placeholder="Email Address" required>
<input type="text" name="phone" class="form-control mb-2" placeholder="Phone Number" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<input type="password" name="confirm_password" class="form-control mb-3" placeholder="Confirm Password" required>

<button class="btn btn-primary w-100">Register</button>
</form>

<p class="text-center mt-3">
Already have an account? <a href="login.php">Login</a>
</p>

</div>
</div>

</body>
</html>