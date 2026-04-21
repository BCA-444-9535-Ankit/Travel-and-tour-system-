<?php
// Database Connection (PORT 3307)
$host = "localhost";
$user = "root";
$pass = "";
$db   = "tour_travels";
//$port = 3307;

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

$message = "";

// Handle Registration
if(isset($_POST['register'])){

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check Password Match
    if($password !== $confirm_password){
        $message = "<div class='alert alert-danger'>Passwords do not match!</div>";
    }
    else{

        // Check Email Exists
        $check = $conn->prepare("SELECT id FROM users WHERE email=?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0){
            $message = "<div class='alert alert-danger'>Email already registered!</div>";
        }
        else{

            // Hash Password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert User
            $stmt = $conn->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $stmt->bind_param("sss", $name, $email, $hashed_password);

            if($stmt->execute()){
                $message = "<div class='alert alert-success'>Registration Successful! <a href='login.php'>Login Now</a></div>";
            } else {
                $message = "<div class='alert alert-danger'>Something went wrong!</div>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up | TravelEase</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body{
    font-family:'Poppins',sans-serif;
    height:100vh;
    background:linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.6)),
    url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
    background-size:cover;
    background-position:center;
    display:flex;
    align-items:center;
    justify-content:center;
}

.auth-card{
    background:#fff;
    padding:40px;
    border-radius:15px;
    width:100%;
    max-width:450px;
}

.auth-title{
    font-weight:700;
}

.btn-warning{
    background:#ffc107;
    border:none;
}
</style>
</head>

<body>

<div class="auth-card shadow">

<h3 class="text-center auth-title mb-4">Create Account</h3>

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
<input type="password" name="password" class="form-control" required>
</div>

<div class="mb-3">
<label>Confirm Password</label>
<input type="password" name="confirm_password" class="form-control" required>
</div>

<button type="submit" name="register" class="btn btn-warning w-100">
Sign Up
</button>

<div class="text-center mt-3">
Already have an account?
<a href="login.php">Login</a>
</div>

</form>

</div>

<script>
// Block numbers and special characters while typing
document.getElementById("name").addEventListener("keypress", function(e){

    let char = String.fromCharCode(e.which);

    if(!/[a-zA-Z\s]/.test(char)){
        e.preventDefault();
    }

});

// Validate before form submit
function validateForm(){

    let name = document.getElementById("name").value;
    let pattern = /^[A-Za-z\s]+$/;
    let error = document.getElementById("nameError");

    if(!pattern.test(name)){
        error.innerText = "Name should contain only letters.";
        return false;
    }

    error.innerText = "";
    return true;
}
</script>

</body>
</html>