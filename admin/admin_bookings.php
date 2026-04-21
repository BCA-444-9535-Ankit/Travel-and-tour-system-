<?php
session_start();
include('includes/db.php');

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    die("Access Denied");
}

// Update booking status
if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);
    mysqli_query($conn,"UPDATE bookings SET status='Approved' WHERE id=$id");
}

if(isset($_GET['cancel'])){
    $id = intval($_GET['cancel']);
    mysqli_query($conn,"UPDATE bookings SET status='Cancelled' WHERE id=$id");
}

$result = mysqli_query($conn,"
SELECT b.*, u.name, p.title
FROM bookings b
JOIN users u ON b.user_id = u.id
JOIN packages p ON b.package_id = p.id
ORDER BY b.id DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Manage Bookings</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-5">
<h2>All Bookings</h2>

<table class="table table-bordered">
<thead>
<tr>
<th>User</th>
<th>Package</th>
<th>Date</th>
<th>Persons</th>
<th>Total</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>
<tbody>

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['booking_date']; ?></td>
<td><?php echo $row['persons']; ?></td>
<td>₹<?php echo $row['total_amount']; ?></td>
<td><?php echo $row['status']; ?></td>
<td>
<a href="?approve=<?php echo $row['id']; ?>" 
   class="btn btn-success btn-sm">Approve</a>
<a href="?cancel=<?php echo $row['id']; ?>" 
   class="btn btn-danger btn-sm">Cancel</a>
</td>
</tr>

<?php } ?>

</tbody>
</table>

</div>
</body>
</html>