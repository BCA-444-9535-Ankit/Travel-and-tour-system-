<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT b.id, b.package_id, b.user_id, b.booking_date, 
           b.persons, b.total_amount, b.status,
           p.title, p.image
    FROM bookings b
    JOIN packages p ON b.package_id = p.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$stmt->store_result();
$result_count = $stmt->num_rows;

$stmt->bind_result(
    $id,
    $package_id,
    $user_id_db,
    $booking_date,
    $persons,
    $total_amount,
    $status,
    $title,
    $image
);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background: #f4f6f9;
}

.page-title{
    font-weight:600;
    color:#333;
}

.booking-card{
    border:none;
    border-radius:12px;
    overflow:hidden;
}

.table thead{
    background:#212529;
    color:white;
}

.package-img{
    width:80px;
    height:60px;
    object-fit:cover;
    border-radius:8px;
}

.status-badge{
    padding:6px 12px;
    font-size:14px;
    border-radius:20px;
}

.empty-box{
    text-align:center;
    padding:60px;
    color:#777;
}
</style>

</head>

<body>

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="page-title">
            <i class="fa-solid fa-suitcase-rolling me-2"></i>
            My Bookings
        </h3>

        <a href="index.php" class="btn btn-dark">
            <i class="fa fa-home"></i> Home
        </a>
    </div>

    <!-- Card -->
    <div class="card shadow booking-card">
        <div class="card-body p-0">

        <?php if($result_count > 0){ ?>

        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

            <thead>
            <tr>
                <th>Package</th>
                <th>Date</th>
                <th>Persons</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
            </thead>

            <tbody>

            <?php while($stmt->fetch()){ 

                // Status color logic
                $statusClass = "bg-success";

                if($status == "Pending")
                    $statusClass = "bg-warning text-dark";
                elseif($status == "Cancelled")
                    $statusClass = "bg-danger";
            ?>

            <tr>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?php echo $image; ?>" class="package-img">
                        <div>
                            <strong><?php echo $title; ?></strong>
                        </div>
                    </div>
                </td>

                <td>
                    <i class="fa-regular fa-calendar"></i>
                    <?php echo $booking_date; ?>
                </td>

                <td>
                    <i class="fa-solid fa-users"></i>
                    <?php echo $persons; ?>
                </td>

                <td class="fw-bold text-success">
                    ₹<?php echo $total_amount; ?>
                </td>

                <td>
                    <span class="badge status-badge <?php echo $statusClass; ?>">
                        <?php echo $status; ?>
                    </span>
                </td>
            </tr>

            <?php } ?>

            </tbody>

        </table>
        </div>

        <?php } else { ?>

            <div class="empty-box">
                <i class="fa-regular fa-face-smile fa-3x mb-3"></i>
                <h5>No bookings yet</h5>
                <p>Start exploring amazing travel packages.</p>
                <a href="index.php" class="btn btn-primary">Browse Packages</a>
            </div>

        <?php } ?>

        </div>
    </div>

</div>

</body>
</html>