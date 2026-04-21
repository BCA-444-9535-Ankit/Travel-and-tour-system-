<?php
session_start();
include('includes/db.php');

/* ===========================
   CHECK LOGIN
=========================== */
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

/* ===========================
   CHECK PACKAGE ID
=========================== */
if (!isset($_GET['package_id']) || !is_numeric($_GET['package_id'])) {
    echo "<script>alert('Invalid package selected.'); window.location.href='index.php#packages';</script>";
    exit();
}

$package_id = (int) $_GET['package_id'];

if ($package_id <= 0) {
    echo "<script>alert('Invalid package selected.'); window.location.href='index.php#packages';</script>";
    exit();
}

/* ===========================
   FETCH PACKAGE DETAILS
=========================== */
$stmt = $conn->prepare("SELECT * FROM packages WHERE id = ?");
$stmt->bind_param("i", $package_id);
$stmt->execute();
$result = $stmt->get_result();
$package = $result->fetch_assoc();

if (!$package) {
    echo "<script>alert('Package not found.'); window.location.href='index.php#packages';</script>";
    exit();
}

$success = "";
$error = "";

/* ===========================
   HANDLE BOOKING FORM
=========================== */
if (isset($_POST['book'])) {

    $user_id = (int) $_SESSION['user_id'];
    $date = trim($_POST['date'] ?? '');
    $persons = (int) ($_POST['persons'] ?? 0);

    if (empty($date)) {
        $error = "Please select booking date.";
    } elseif ($date < date('Y-m-d')) {
        $error = "Past date booking is not allowed.";
    } elseif ($persons < 1) {
        $error = "Number of persons must be at least 1.";
    } else {

        $clean_price = str_replace(',', '', $package['price']);
        $price_per_person = (float) $clean_price;
        $total_amount = $price_per_person * $persons;

        $check = $conn->prepare("SELECT id FROM bookings WHERE user_id = ? AND package_id = ? AND booking_date = ?");
        $check->bind_param("iis", $user_id, $package_id, $date);
        $check->execute();
        $check_result = $check->get_result();

        if ($check_result->num_rows > 0) {
            $error = "You have already booked this package for the selected date.";
        } else {
            $insert = $conn->prepare("INSERT INTO bookings (user_id, package_id, booking_date, persons, total_amount) VALUES (?, ?, ?, ?, ?)");
            $insert->bind_param("iisid", $user_id, $package_id, $date, $persons, $total_amount);

            if ($insert->execute()) {
                $success = "Booking successful! Our team will contact you soon.";
            } else {
                $error = "Something went wrong. Please try again.";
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
    <title>Book Package - TravelEase</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body{
            background:#f4f6f9;
            font-family: Arial, sans-serif;
        }
        .booking-card{
            border-radius:18px;
            overflow:hidden;
        }
        .package-img{
            width:100%;
            height:100%;
            min-height:420px;
            object-fit:cover;
        }
        .price-box{
            background:#fff7e6;
            border:1px solid #ffe08a;
            padding:12px 15px;
            border-radius:10px;
            margin-bottom:15px;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <div class="mb-3">
                <a href="index.php#packages" class="btn btn-secondary">← Back to Packages</a>
            </div>

            <div class="card shadow booking-card">
                <div class="row g-0">

                    <div class="col-md-5">
                        <img src="<?php echo htmlspecialchars($package['image']); ?>" 
                             alt="Package Image" 
                             class="package-img">
                    </div>

                    <div class="col-md-7">
                        <div class="card-body p-4">

                            <h2 class="mb-3"><?php echo htmlspecialchars($package['title']); ?></h2>

                            <?php if (!empty($package['description'])) { ?>
                                <p class="text-muted"><?php echo htmlspecialchars($package['description']); ?></p>
                            <?php } ?>

                            <p><strong>Duration:</strong> <?php echo htmlspecialchars($package['duration']); ?></p>

                            <div class="price-box">
                                <strong>Price Per Person:</strong> ₹<?php echo htmlspecialchars($package['price']); ?>
                            </div>

                            <?php if (!empty($success)) { ?>
                                <div class="alert alert-success"><?php echo $success; ?></div>
                            <?php } ?>

                            <?php if (!empty($error)) { ?>
                                <div class="alert alert-danger"><?php echo $error; ?></div>
                            <?php } ?>

                            <form method="POST">
                                <div class="mb-3">
                                    <label class="form-label">Select Travel Date</label>
                                    <input type="date" 
                                           name="date" 
                                           class="form-control"
                                           min="<?php echo date('Y-m-d'); ?>" 
                                           required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Number of Persons</label>
                                    <input type="number" 
                                           name="persons" 
                                           class="form-control" 
                                           min="1" 
                                           value="1" 
                                           required>
                                </div>

                                <button type="submit" name="book" class="btn btn-warning w-100">
                                    Confirm Booking
                                </button>
                            </form>

                            <div class="mt-3">
                                <small class="text-muted">
                                    After booking, your details will be saved in your booking history.
                                </small>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>