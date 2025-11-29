<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pilih Role - Toko Roti</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body, html {
      margin: 0;
      padding: 0;
      height: 100%;
      font-family: 'Poppins', sans-serif;
      overflow-x: hidden;
    }

    /* Background Video */
    .video-bg {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      object-fit: cover;
      z-index: -1;
    }

    /* Logo + Judul */
    .logo-section {
      text-align: center;
      margin-top: 20px;
      position: relative;
      z-index: 2;
    }
    .logo-section img {
      width: 200px; /* logo gede */
      height: auto;
    }
    .logo-section h1 {
      font-size: 36px;
      font-weight: 700;
      margin-top: 10px;
      color: #fff;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
    }

    /* Role card (gambar tombol) */
    .role-card {
      text-align: center;
      transition: transform 0.2s;
    }
    .role-card img {
      width: 250px;
      height: 250px;
      border-radius: 20px;
      object-fit: contain;
      margin-bottom: 8px;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    .role-card img:hover {
      transform: scale(1.08);
      box-shadow: 0 6px 20px rgba(0,0,0,0.5);
    }
    .role-text {
      font-size: 22px;
      font-weight: 700;
      color: #fff;
      text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
    }

    /* Container tengah */
    .main-content {
      margin-top: 40px;
      text-align: center;
      position: relative;
      z-index: 2;
    }
  </style>
</head>
<body>

  <!-- Background Video -->
  <video autoplay muted loop class="video-bg">
    <source src="video_bread.mp4" type="video/mp4">
  </video>

  <!-- Logo + Judul -->
  <div class="logo-section">
    <img src="img/logo1.png" alt="Logo">
    <h1>Pilih Role</h1>
  </div>

  <!-- Pilihan Role -->
  <div class="container main-content">
    <div class="row justify-content-center g-2">

      <!-- Users -->
      <div class="col-6 col-md-4">
        <a href="no_meja.php" class="role-card d-block">
          <img src="img/user.png" alt="Users">
          <div class="role-text">Users</div>
        </a>
      </div>

      <!-- Admin -->
      <div class="col-6 col-md-4">
        <a href="login.php" class="role-card d-block">
          <img src="img/admin.jpg" alt="Admin">
          <div class="role-text">Admin</div>
        </a>
      </div>

    </div>
  </div>

</body>
</html>
