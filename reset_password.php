<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "registration_demo");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $otp = $_POST['otp'];
    $new_pass = $_POST['new_password'];

    if ($otp == $_SESSION['otp']) {

        $hash = password_hash($new_pass, PASSWORD_DEFAULT);
        $email = $_SESSION['reset_email'];

        mysqli_query($conn, "UPDATE users SET password='$hash' WHERE email='$email'");

        unset($_SESSION['otp']);
        unset($_SESSION['reset_email']);

        $_SESSION['message'] = "✅ Password Reset Success! Login Now.";
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['message'] = "❌ Invalid OTP!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container col-md-5 mt-5">
<div class="card p-4 shadow">

<h2 class="text-center">Reset Password</h2>

<?php
if(isset($_SESSION['message'])) {
    echo "<div class='alert alert-danger'>".$_SESSION['message']."</div>";
    unset($_SESSION['message']);
}
?>

<form method="POST">
<input type="text" name="otp" class="form-control mb-2" placeholder="Enter OTP" required>
<input type="password" name="new_password" class="form-control mb-3" placeholder="New Password" required>
<button class="btn btn-success w-100">Reset Password</button>
</form>

</div>
</div>
</body>
</html>