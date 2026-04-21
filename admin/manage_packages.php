<?php
session_start();
include('../includes/db.php');

/* ===============================
   ADMIN CHECK
=================================*/
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

/* ===============================
   DELETE PACKAGE (SECURE)
=================================*/
if(isset($_GET['delete'])){
    
    $id = intval($_GET['delete']);

    $stmt = $conn->prepare("DELETE FROM packages WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: manage_packages.php");
    exit();
}

/* ===============================
   FETCH PACKAGES
=================================*/
$result = $conn->query("SELECT * FROM packages ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manage Packages - Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(to right, #eef2f3, #dfe9f3);
    font-family: 'Segoe UI', sans-serif;
}

.card{
    border-radius:20px;
    border:none;
}

.table thead{
    background:#212529;
    color:#fff;
}

.action-btn{
    border-radius:20px;
}

.price-badge{
    background:#198754;
    color:#fff;
    padding:6px 12px;
    border-radius:20px;
    font-size:14px;
}

.add-btn{
    border-radius:25px;
}

.back-btn{
    border-radius:25px;
}
</style>
</head>

<body>

<div class="container py-5">

<div class="card shadow-lg p-4">

<!-- Header Section -->
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
    
    <div>
        <h3 class="fw-bold mb-1">
            <i class="fa-solid fa-suitcase-rolling me-2 text-primary"></i>
            Manage Travel Packages
        </h3>
        <small class="text-muted">Admin Control Panel</small>
    </div>

    <div class="mt-2 mt-md-0">
        <a href="dashboard.php" class="btn btn-outline-dark back-btn me-2">
            <i class="fa-solid fa-arrow-left me-1"></i> Dashboard
        </a>

        <a href="add_package.php" class="btn btn-warning add-btn">
            <i class="fa-solid fa-plus me-1"></i> Add Package
        </a>
    </div>

</div>

<div class="table-responsive">

<table class="table table-hover align-middle text-center">

<thead>
<tr>
<th>ID</th>
<th>Title</th>
<th>Duration</th>
<th>Price</th>
<th width="220">Action</th>
</tr>
</thead>

<tbody>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>
<td class="fw-bold text-secondary">
    #<?php echo $row['id']; ?>
</td>

<td class="text-start">
    <i class="fa-solid fa-box text-muted me-1"></i>
    <?php echo htmlspecialchars($row['title']); ?>
</td>

<td>
    <i class="fa-regular fa-clock text-muted me-1"></i>
    <?php echo htmlspecialchars($row['duration']); ?>
</td>

<td>
    <span class="price-badge">
        ₹ <?php echo number_format($row['price']); ?>
    </span>
</td>

<td>
    <a href="edit_package.php?id=<?php echo $row['id']; ?>" 
       class="btn btn-primary btn-sm action-btn me-2">
       <i class="fa-solid fa-pen"></i> Edit
    </a>

    <a href="?delete=<?php echo $row['id']; ?>" 
       class="btn btn-danger btn-sm action-btn"
       onclick="return confirm('Are you sure you want to delete this package?');">
       <i class="fa-solid fa-trash"></i> Delete
    </a>
</td>
</tr>

<?php } ?>

<?php if($result->num_rows == 0){ ?>
<tr>
<td colspan="5" class="text-center text-muted py-4">
    <i class="fa-regular fa-face-smile fa-2x mb-2"></i>
    <br>No Packages Found
</td>
</tr>
<?php } ?>

</tbody>
</table>

</div>

</div>

</div>

</body>
</html>