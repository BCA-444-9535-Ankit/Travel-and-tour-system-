<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

$success = "";

if(isset($_POST['add'])){

    $title = $_POST['title'];
    $duration = $_POST['duration'];
    $price = $_POST['price'];

    /* IMAGE UPLOAD */
    $imageName = $_FILES['image']['name'];
    $imageTmp  = $_FILES['image']['tmp_name'];
    $imageSize = $_FILES['image']['size'];

    $uploadDir = "../uploads/";
    $newImageName = time() . "_" . basename($imageName);

    if(move_uploaded_file($imageTmp, $uploadDir . $newImageName)){

        $stmt = $conn->prepare("INSERT INTO packages (title,duration,price,image) VALUES (?,?,?,?)");
        $stmt->bind_param("ssis", $title, $duration, $price, $newImageName);
        $stmt->execute();
        $stmt->close();

        $success = "Package added successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Package - Admin</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(to right, #eef2f3, #dfe9f3);
    font-family:'Segoe UI',sans-serif;
}

.card{
    border:none;
    border-radius:20px;
}

.upload-box{
    border:2px dashed #ccc;
    padding:20px;
    text-align:center;
    border-radius:15px;
    cursor:pointer;
}

.upload-box:hover{
    border-color:#ffc107;
}

#preview{
    max-width:100%;
    margin-top:10px;
    border-radius:10px;
}
</style>
</head>

<body>

<div class="container py-5">

<div class="card shadow-lg p-4 col-md-8 mx-auto">

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">
        <i class="fa-solid fa-plus text-warning me-2"></i>
        Add Travel Package
    </h3>

    <a href="manage_packages.php" class="btn btn-outline-dark">
        <i class="fa-solid fa-arrow-left me-1"></i> Back
    </a>
</div>

<?php if($success != ""){ ?>
<div class="alert alert-success">
    <i class="fa-solid fa-check-circle me-1"></i>
    <?php echo $success; ?>
</div>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

<div class="mb-3">
<label class="form-label">Package Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Duration</label>
<input type="text" name="duration" class="form-control" placeholder="Ex: 5 Days / 4 Nights" required>
</div>

<div class="mb-3">
<label class="form-label">Price (₹)</label>
<input type="number" name="price" class="form-control" required>
</div>

<div class="mb-3">
<label class="form-label">Upload Image</label>

<div class="upload-box" onclick="document.getElementById('image').click();">
    <i class="fa-solid fa-cloud-arrow-up fa-2x text-warning"></i>
    <p class="mt-2 mb-0">Click to choose image</p>
    <input type="file" name="image" id="image" hidden required accept="image/*">
    <img id="preview">
</div>

</div>

<button name="add" class="btn btn-warning w-100">
    <i class="fa-solid fa-plus me-1"></i> Add Package
</button>

</form>

</div>
</div>

<script>
document.getElementById("image").onchange = function(evt){
    const [file] = this.files;
    if(file){
        document.getElementById("preview").src = URL.createObjectURL(file);
    }
}
</script>

</body>
</html>