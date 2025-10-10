<?php 
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us | GB Online Bookstore</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Custom CSS -->
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Poppins', sans-serif;
    }
    .navbar-brand {
      font-weight: 600;
      color: #0d6efd !important;
    }
    .contact-header {
      text-align: center;
      margin-top: 60px;
    }
    .contact-header h1 {
      font-weight: 700;
      color: #212529;
    }
    .contact-header p {
      color: #6c757d;
      font-size: 1.1rem;
    }
    .contact-card {
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      padding: 30px;
      margin-top: 30px;
    }
    .form-control:focus {
      border-color: #0d6efd;
      box-shadow: none;
    }
    .contact-info {
      background: #0d6efd;
      color: white;
      padding: 25px;
      border-radius: 15px;
    }
    footer {
      background: #212529;
      color: #fff;
      text-align: center;
      padding: 15px 0;
      margin-top: 60px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
      <a class="navbar-brand" href="index.php">GB Bookstore</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" 
              data-bs-target="#navbarNav" aria-controls="navbarNav" 
              aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
          <li class="nav-item">
            <?php if (isset($_SESSION['user_id'])) { ?>
              <a class="nav-link" href="admin.php">Admin</a>
            <?php } else { ?>
              <a class="nav-link" href="login.php">Login</a>
            <?php } ?>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Header -->
  <div class="container contact-header">
    <h1>Contact Us</h1>
    <p>We’d love to hear from you. Get in touch for support, queries, or feedback.</p>

    <?php if (isset($_SESSION['success'])): ?>
      <div class="alert alert-success text-center mt-4">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
      </div>
    <?php elseif (isset($_SESSION['error'])): ?>
      <div class="alert alert-danger text-center mt-4">
        <?= $_SESSION['error']; unset($_SESSION['error']); ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- Contact Form & Info -->
  <div class="container mt-5">
    <div class="row g-4">
      <!-- Form -->
      <div class="col-md-7">
        <div class="contact-card">
          <form action="send_message.php" method="POST">
            <div class="mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" name="name" id="name" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" name="email" id="email" class="form-control" required>
            </div>

            <div class="mb-3">
              <label for="message" class="form-label">Your Message</label>
              <textarea name="message" id="message" rows="5" class="form-control" required></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary w-100 py-2">Send Message</button>
          </form>
        </div>
      </div>

      <!-- Contact Info -->
      <div class="col-md-5">
        <div class="contact-info h-100 d-flex flex-column justify-content-center">
          <h4>Reach Us At</h4>
          <p class="mt-3"><strong>Email:</strong> support@gbbookstore.com</p>
          <p><strong>Phone:</strong> +977 9842378928</p>
          <p><strong>Address:</strong> Khwopa College of Engineering, Bhaktapur, Nepal</p>
          <p><strong>Office Hours:</strong> Sun–Fri, 9 AM – 5 PM</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <footer>
    <p>© <?= date("Y"); ?> GB Online Bookstore | All Rights Reserved.</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
<?php
if (isset($_SESSION['success'])) {
  echo "<div style='color: green; text-align:center; font-weight:600; margin:10px;'>" . $_SESSION['success'] . "</div>";
  unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
  echo "<div style='color: red; text-align:center; font-weight:600; margin:10px;'>" . $_SESSION['error'] . "</div>";
  unset($_SESSION['error']);
}
?>

</html>
