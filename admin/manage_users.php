<?php
session_start();
include('../includes/db.php');

if(!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

/* DELETE USER */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM users WHERE id=$id");
}

/* FETCH USERS */
$result = mysqli_query($conn,"SELECT * FROM users");

/* ERROR CHECK (IMPORTANT) */
if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Manage Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#f1f4f9;
    font-family:'Segoe UI', sans-serif;
}

.page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:25px;
}

.card{
    border:none;
    border-radius:15px;
}

.table thead{
    background:#212529;
    color:#fff;
}

.role-badge{
    padding:6px 12px;
    border-radius:20px;
    font-size:13px;
}
</style>

</head>
<body>

<div class="container py-5">

    <div class="page-header">
        <h2 class="fw-bold">
            <i class="fa-solid fa-users me-2"></i>
            Manage Users
        </h2>
        <a href="dashboard.php" class="btn btn-dark">
            <i class="fa fa-arrow-left"></i> Back
        </a>
    </div>

    <div class="card shadow p-3">

        <?php if(mysqli_num_rows($result) > 0){ ?>

        <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th class="text-center">Action</th>
            </tr>
            </thead>

            <tbody>
            <?php while($row = mysqli_fetch_assoc($result)){ ?>

            <?php
                $roleClass = "bg-secondary";
                if($row['role'] == "admin") $roleClass = "bg-danger";
                elseif($row['role'] == "user") $roleClass = "bg-primary";
            ?>

            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td>
                    <span class="badge <?php echo $roleClass; ?>">
                        <?php echo ucfirst($row['role']); ?>
                    </span>
                </td>
                <td class="text-center">
                    <a href="?delete=<?php echo $row['id']; ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Delete this user?');">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                </td>
            </tr>

            <?php } ?>
            </tbody>

        </table>
        </div>

        <?php } else { ?>

            <div class="text-center p-5 text-muted">
                <h5>No Users Found</h5>
            </div>

        <?php } ?>

    </div>

</div>

</body>
</html>