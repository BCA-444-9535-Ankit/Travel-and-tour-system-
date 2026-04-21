<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

/* APPROVE BOOKING */
if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);
    mysqli_query($conn,"UPDATE bookings SET status='Approved' WHERE id=$id");
}

/* CANCEL BOOKING */
if(isset($_GET['cancel'])){
    $id = intval($_GET['cancel']);
    mysqli_query($conn,"UPDATE bookings SET status='Cancelled' WHERE id=$id");
}

/* FETCH BOOKINGS */
$result = mysqli_query($conn,"
SELECT b.*, u.name, p.title
FROM bookings b
JOIN users u ON b.user_id = u.id
JOIN packages p ON b.package_id = p.id
");

/* CHECK QUERY */
if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Bookings</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#f1f4f9;
    font-family:'Segoe UI',sans-serif;
}

.card{
    border:none;
    border-radius:15px;
}

.table thead{
    background:#212529;
    color:#fff;
}

.status-badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
}

.action-btn{
    border-radius:20px;
}
</style>

</head>
<body>

<div class="container py-5">

<!-- Header with Back Button -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">
        <i class="fa-solid fa-calendar-check me-2"></i>
        Manage Bookings
    </h2>

    <a href="dashboard.php" class="btn btn-outline-dark">
        <i class="fa-solid fa-arrow-left me-1"></i> Back to Dashboard
    </a>
</div>

<div class="card shadow p-3">

<?php if(mysqli_num_rows($result) > 0){ ?>

<div class="table-responsive">
<table class="table table-hover align-middle mb-0">

<thead>
<tr>
<th>User</th>
<th>Package</th>
<th>Date</th>
<th>Status</th>
<th class="text-center">Action</th>
</tr>
</thead>

<tbody>
<?php while($row=mysqli_fetch_assoc($result)){ 

$statusClass="bg-secondary";

if($row['status']=="Approved")
    $statusClass="bg-success";
elseif($row['status']=="Cancelled")
    $statusClass="bg-danger";
elseif($row['status']=="Pending")
    $statusClass="bg-warning text-dark";
?>

<tr>
<td>
    <i class="fa-solid fa-user text-muted me-1"></i>
    <?php echo $row['name']; ?>
</td>

<td>
    <i class="fa-solid fa-box text-muted me-1"></i>
    <?php echo $row['title']; ?>
</td>

<td>
    <i class="fa-regular fa-calendar me-1"></i>
    <?php echo $row['booking_date']; ?>
</td>

<td>
    <span class="badge status-badge <?php echo $statusClass; ?>">
        <?php echo $row['status']; ?>
    </span>
</td>

<td class="text-center">
    <a href="?approve=<?php echo $row['id']; ?>" 
       class="btn btn-success btn-sm action-btn me-2"
       onclick="return confirm('Approve this booking?');">
        <i class="fa-solid fa-check"></i> Approve
    </a>

    <a href="?cancel=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm action-btn"
       onclick="return confirm('Cancel this booking?');">
        <i class="fa-solid fa-xmark"></i> Cancel
    </a>
</td>
</tr>

<?php } ?>
</tbody>

</table>
</div>

<?php } else { ?>

<div class="text-center p-5 text-muted">
    <i class="fa-regular fa-face-smile fa-3x mb-3"></i>
    <h5>No Bookings Found</h5>
</div>

<?php } ?>

</div>
</div>

</body>
</html>