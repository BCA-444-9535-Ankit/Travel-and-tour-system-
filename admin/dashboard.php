<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

/* ===============================
   DASHBOARD STATS (IMPORTANT)
   =============================== */

$user_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM users");
$user_data = mysqli_fetch_assoc($user_query);
$total_users = $user_data['total'];

$booking_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM bookings");
$booking_data = mysqli_fetch_assoc($booking_query);
$total_bookings = $booking_data['total'];

$package_query = mysqli_query($conn,"SELECT COUNT(*) as total FROM packages");
$package_data = mysqli_fetch_assoc($package_query);
$total_packages = $package_data['total'];

?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background: #f1f4f9;
    font-family: 'Segoe UI', sans-serif;
}

.sidebar{
    height:100vh;
    background: linear-gradient(180deg,#0f2027,#203a43,#2c5364);
    color:#fff;
    padding-top:30px;
    position:fixed;
    width:240px;
}

.sidebar a{
    color:#dcdcdc;
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px 25px;
    text-decoration:none;
    transition:0.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,0.15);
    color:#fff;
    padding-left:30px;
}

.main-content{
    margin-left:240px;
    padding:40px;
}

.dashboard-card{
    border:none;
    border-radius:18px;
    color:#fff;
    transition:0.3s;
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.users-card{ background: linear-gradient(45deg,#1d976c,#93f9b9); }
.bookings-card{ background: linear-gradient(45deg,#4568dc,#b06ab3); }
.packages-card{ background: linear-gradient(45deg,#ff8008,#ffc837); }

.icon-box{
    font-size:40px;
    opacity:0.8;
}
</style>

</head>
<body>

<div class="sidebar">
    <h4 class="text-center mb-4">
        <i class="fa-solid fa-user-shield me-2"></i>
        Admin Panel
    </h4>
    <hr class="text-light">

    <a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
    <a href="manage_users.php"><i class="fa-solid fa-users"></i> Manage Users</a>
    <a href="manage_bookings.php"><i class="fa-solid fa-calendar-check"></i> Manage Bookings</a>
    <a href="manage_packages.php"><i class="fa-solid fa-box"></i> Manage Packages</a>
    <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
</div>

<div class="main-content">

    <h2 class="fw-bold mb-4">
        <i class="fa-solid fa-gauge-high me-2"></i>
        Dashboard Overview
    </h2>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="card dashboard-card users-card shadow p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Users</h6>
                        <h2 class="fw-bold"><?php echo $total_users; ?></h2>
                    </div>
                    <div class="icon-box">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card bookings-card shadow p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Bookings</h6>
                        <h2 class="fw-bold"><?php echo $total_bookings; ?></h2>
                    </div>
                    <div class="icon-box">
                        <i class="fa-solid fa-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card packages-card shadow p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6>Total Packages</h6>
                        <h2 class="fw-bold"><?php echo $total_packages; ?></h2>
                    </div>
                    <div class="icon-box">
                        <i class="fa-solid fa-box-open"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>