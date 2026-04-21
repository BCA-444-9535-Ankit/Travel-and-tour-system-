<?php
session_start();
include('../includes/db.php');

$message = "";

/* ===============================
   HANDLE ADMIN LOGIN
=================================*/
if(isset($_POST['login'])){

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Fetch admin user
    $stmt = $conn->prepare("SELECT id, name, password, role FROM users WHERE email=? AND role='admin'");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows == 1){

        $admin = $result->fetch_assoc();

        // Verify password
        if(password_verify($password, $admin['password'])){

            // Set session
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['user_name'] = $admin['name'];
            $_SESSION['user_role'] = $admin['role'];

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "<div class='alert alert-danger'>Invalid Password!</div>";
        }

    } else {
        $message = "<div class='alert alert-danger'>Admin not found!</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#141E30,#243B55);
    height:100vh;
}
.login-card{
    border-radius:20px;
}
</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4 login-card" style="width:400px;">

<h3 class="text-center mb-4 text-dark">Admin Login</h3>

<?php echo $message; ?>

<form method="POST">

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="login" class="btn btn-dark w-100">
Login
</button>

</form>

<hr>

<p class="text-center">
Don't have admin account? 
<a href="admin_signup.php">Register</a>
</p>

</div>
</div>

</body>
</html>