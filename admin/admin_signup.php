<?php
session_start();
include('../includes/db.php');

$message = "";

/* ===============================
   HANDLE ADMIN SIGNUP
=================================*/
if(isset($_POST['register'])){

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if($password != $confirm_password){
        $message = "<div class='alert alert-danger'>Passwords do not match!</div>";
    }
    else{

        // Check if email exists
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s",$email);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $message = "<div class='alert alert-warning'>Email already exists!</div>";
        } 
        else{

            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert admin
            $stmt = $conn->prepare("INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)");
            $role = "admin";
            $stmt->bind_param("ssss",$name,$email,$hashed_password,$role);

            if($stmt->execute()){
                $message = "<div class='alert alert-success'>
                Admin account created successfully! 
                <a href='admin_login.php'>Login Now</a>
                </div>";
            } else {
                $message = "<div class='alert alert-danger'>Something went wrong!</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Signup</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#1f4037,#99f2c8);
    height:100vh;
}
.signup-card{
    border-radius:20px;
}
</style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center vh-100">

<div class="card shadow p-4 signup-card" style="width:400px;">

<h3 class="text-center mb-4">Admin Registration</h3>

<?php echo $message; ?>

<form method="POST" onsubmit="return validateForm()">

<div class="mb-3">
<label>Full Name</label>
<input type="text" id="name" name="name" class="form-control" required>
<small id="nameError" class="text-danger"></small>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" id="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Confirm Password</label>
<input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
<small id="passError" class="text-danger"></small>
</div>

<button type="submit" name="register" class="btn btn-dark w-100">
Create Admin Account
</button>

</form>

<hr>

<p class="text-center">
Already have an account? 
<a href="admin_login.php">Login</a>
</p>

</div>
</div>

<script>

// Block numbers and symbols in name field
document.getElementById("name").addEventListener("keypress", function(e){

    let char = String.fromCharCode(e.which);

    if(!/[a-zA-Z\s]/.test(char)){
        e.preventDefault();
    }

});

// Form validation before submit
function validateForm(){

    let name = document.getElementById("name").value;
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm_password").value;

    let namePattern = /^[A-Za-z\s]+$/;

    let nameError = document.getElementById("nameError");
    let passError = document.getElementById("passError");

    // Name validation
    if(!namePattern.test(name)){
        nameError.innerText = "Name should contain only letters.";
        return false;
    } else{
        nameError.innerText = "";
    }

    // Password match validation
    if(password !== confirmPassword){
        passError.innerText = "Passwords do not match!";
        return false;
    } else{
        passError.innerText = "";
    }

    return true;
}

</script>

</body>
</html>