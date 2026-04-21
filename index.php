<?php
session_start();
include('includes/db.php');

/* ===========================
   FETCH PACKAGES
=========================== */
$sql = "SELECT * FROM packages ORDER BY id DESC";
$result = mysqli_query($conn, $sql);

/* ===========================
   CONTACT FORM INSERT
=========================== */
if (isset($_POST['send_message'])) {

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
        echo "<script>alert('Message Sent Successfully!');</script>";
    } else {
        echo "<script>alert('Error Sending Message');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>TravelEase - Explore The World</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
body { font-family: 'Poppins', sans-serif; }
.navbar { background: rgba(0,0,0,0.7); }
.hero {
    height: 100vh;
    background: linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),
    url('source/home.jpg') no-repeat;
    background-size: cover;
    background-position: center;
    color: white;
    display: flex;
    align-items: center;
}
.hero h1 { font-size: 60px; font-weight: 700; }
.section-title { font-weight: 700; margin-bottom: 40px; }
.package-card img { height: 200px; object-fit: cover; }
footer { background: #111; color: #fff; padding: 40px 0; }
</style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">TravelEase</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#packages">Packages</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

        <?php if (isset($_SESSION['user_id'])) { ?>

            <li class="nav-item text-white fw-bold ms-3">
                👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?>
            </li>

            <li class="nav-item">
                <a class="btn btn-info ms-3" href="my_bookings.php">My Bookings</a>
            </li>

            <li class="nav-item">
                <a class="btn btn-danger ms-3" href="logout.php">Logout</a>
            </li>

        <?php } else { ?>

            <li class="nav-item">
                <a class="btn btn-warning ms-3" href="login.php">Login</a>
            </li>

        <?php } ?>

      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero text-center" id="home">
  <div class="container">
    <h1>Explore The World With Us</h1>
    <p class="lead mt-3">Discover beautiful destinations at the best price</p>
    <a href="#packages" class="btn btn-warning btn-lg mt-4">View Packages</a>
  </div>
</section>

<!-- Packages Section -->
<section class="py-5" id="packages">
  <div class="container">
    <h2 class="text-center section-title">Popular Packages</h2>
    <div class="row g-4">

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>

      <div class="col-md-4">
        <div class="card package-card shadow h-100">
          <img src="<?php echo htmlspecialchars($row['image']); ?>" class="card-img-top" alt="Package Image">
          <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($row['title']); ?></h5>
            <p class="card-text">
                <?php echo htmlspecialchars($row['duration']); ?> | ₹<?php echo htmlspecialchars($row['price']); ?>
            </p>

            <?php if (isset($_SESSION['user_id'])) { ?>
                <a href="booking.php?package_id=<?php echo $row['id']; ?>" 
                   class="btn btn-dark w-100">Book Now</a>
            <?php } else { ?>
                <a href="login.php" class="btn btn-warning w-100">Login to Book</a>
            <?php } ?>

          </div>
        </div>
      </div>

<?php
    }
} else {
    echo "<p class='text-center'>No packages available</p>";
}
?>

    </div>
  </div>
</section>

<!-- About Section -->
<section class="bg-light py-5" id="about">
  <div class="container text-center">
    <h2 class="section-title">Why Choose Us</h2>
    <p class="lead">We provide affordable packages, 24/7 support, and unforgettable experiences.</p>
    <div class="row mt-4">
      <div class="col-md-4">
        <h4>Best Price Guarantee</h4>
        <p>Affordable travel packages for everyone.</p>
      </div>
      <div class="col-md-4">
        <h4>24/7 Support</h4>
        <p>We are here to help anytime.</p>
      </div>
      <div class="col-md-4">
        <h4>Trusted by Thousands</h4>
        <p>1000+ happy travelers every year.</p>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section class="py-5" id="contact">
  <div class="container">
    <h2 class="text-center section-title">Contact Us</h2>
    <div class="row justify-content-center">
      <div class="col-md-6">

        <form method="POST">
          <input type="text" name="name" class="form-control mb-3" placeholder="Your Name" required>
          <input type="email" name="email" class="form-control mb-3" placeholder="Your Email" required>
          <textarea name="message" class="form-control mb-3" rows="4" placeholder="Your Message" required></textarea>
          <button type="submit" name="send_message" class="btn btn-warning w-100">
              Send Message
          </button>
        </form>

      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="text-center">
  <div class="container">
    <p>© 2026 TravelEase. All Rights Reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>