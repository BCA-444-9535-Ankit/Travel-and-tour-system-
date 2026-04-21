<?php
session_start();
include('../includes/db.php');

// ===============================
// CHECK ADMIN ACCESS
// ===============================
if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

// ===============================
// CHECK PACKAGE ID
// ===============================
if(!isset($_GET['id'])){
    header("Location: manage_packages.php");
    exit();
}

$id = intval($_GET['id']);

// ===============================
// FETCH PACKAGE DATA
// ===============================
$stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

if(!$package){
    die("Package not found");
}

$success = "";

// ===============================
// UPDATE PACKAGE
// ===============================
if(isset($_POST['update'])){

    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];
    $image = $_POST['image'];
    $description = $_POST['description'];

    $stmt = $conn->prepare("
        UPDATE packages 
        SET title=?, duration=?, price=?, image=?, description=? 
        WHERE id=?
    ");

    $stmt->bind_param("sssssi", 
        $title, 
        $duration, 
        $price, 
        $image, 
        $description, 
        $id
    );

    if($stmt->execute()){
        $success = "Package Updated Successfully!";
        
        // Refresh data
        $stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $package = $stmt->get_result()->fetch_assoc();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Package</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:#f4f6f9;}
.card-box{
    border-radius:15px;
}
</style>
</head>
<body>

<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-8">

<div class="card shadow card-box p-4">

<h2 class="mb-4">Edit Travel Package</h2>

<?php if($success != ""){ ?>
<div class="alert alert-success"><?php echo $success; ?></div>
<?php } ?>

<form method="POST">

<div class="mb-3">
<label>Package Title</label>
<input type="text" name="title" 
       value="<?php echo htmlspecialchars($package['title']); ?>" 
       class="form-control" required>
</div>

<div class="mb-3">
<label>Duration</label>
<input type="text" name="duration" 
       value="<?php echo htmlspecialchars($package['duration']); ?>" 
       class="form-control" required>
</div>

<div class="mb-3">
<label>Price</label>
<input type="text" name="price" 
       value="<?php echo htmlspecialchars($package['price']); ?>" 
       class="form-control" required>
</div>

<div class="mb-3">
<label>Image Path</label>
<input type="text" name="image" 
       value="<?php echo htmlspecialchars($package['image']); ?>" 
       class="form-control" required>
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" rows="4" class="form-control"><?php 
echo htmlspecialchars($package['description'] ?? ''); 
?></textarea>
</div>

<button type="submit" name="update" class="btn btn-warning w-100">
Update Package
</button>

<a href="manage_packages.php" class="btn btn-dark w-100 mt-2">
Back to Manage Packages
</a>

</form>

</div>
</div>
</div>
</div>

</body>
</html>