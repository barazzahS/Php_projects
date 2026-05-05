<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Events</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-dark bg-dark py-3">
    <div class="container">
      <a class="navbar-brand font-bold" href="index.php" style="font-weight: bolder; font: size 20px;">Campus Events</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="dashboard.php" class="nav-link active">Dashboard</a>
            <?php endif; ?>
          </li>
        </ul>
        <div class="d-flex gap-2">
          <?php if(isset($_SESSION['user_id'])): ?>
              <span class="text-white me-2">
                  Hello, <?php echo $_SESSION['user_name']; ?>
              </span>
              <a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
          <?php else: ?>
              <a href="login.php" class="btn btn-outline-light">Login</a>
              <a href="register.php" class="btn btn-primary">Register</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <div class="container mt-4">