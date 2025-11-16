<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "registration_demo");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $result = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if ($user) {
        $_SESSION['reset_email'] = $email;
        $_SESSION['otp'] = rand(100000, 999999);
        $_SESSION['message'] = "✅ OTP Sent: " . $_SESSION['otp'] . " (for demo, show it on screen)";
        header("Location: reset_password.php");
        exit();
    } else {
        $_SESSION['message'] = "❌ Email Not Registered!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container col-md-5 mt-5">
<div class="card p-4 shadow">

<h2 class="text-center">Forgot Password</h2>

<?php
if(isset($_SESSION['message'])) {
    echo "<div class='alert alert-warning'>".$_SESSION['message']."</div>";
    unset($_SESSION['message']);
}
?>

<form method="POST">
<input type="email" name="email" class="form-control mb-3" placeholder="Enter Registered Email" required>
<button class="btn btn-primary w-100">Send OTP</button>
</form>

</div>
</div>
</body>
</html>