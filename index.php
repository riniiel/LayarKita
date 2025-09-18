<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>LayarKita 🎬</title>
  <style>
    body {
      font-family: Arial;
      background: url("background.jpg") no-repeat center center fixed;
      background-size: cover;
      text-align: center;
      margin: 0;
      padding: 0;
    }

    header {
      background: rgba(255, 255, 255, 0.8); /* putih transparan */
      color: black;
      padding: 30px 0;
    }

    h1 { margin: 0; }

    .menu {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      margin: 50px 0;
    }

    .menu a {
      background: rgba(255, 255, 255, 0.8); /* putih transparan */
      color: black;
      text-decoration: none;
      padding: 20px 40px;
      margin: 10px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.2);
      font-weight: bold;
      transition: 0.3s;
    }

    .menu a:hover {
      background: white; /* putih solid */
      color: black;
      transform: translateY(-5px);
    }

    footer {
      background: rgba(255, 255, 255, 0.8); /* putih transparan */
      color: black;
      padding: 20px 0;
      position: fixed;
      width: 100%;
      bottom: 0;
    }
  </style>
</head>
<body>
  <header>
    <h1>Selamat Datang di LayarKita 🎬</h1>
  </header>

  <div class="menu">
    <a href="list_film.php">List Film</a>
    <a href="list_jadwal.php">Jadwal & Harga Tiket</a>
    <a href="booking.php">Booking Tiket</a>
  </div>

  <footer>&copy; 2025 LayarKita. All Rights Reserved.</footer>
</body>
</html>
