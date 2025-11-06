<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Navbar Klug</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Ubuntu', sans-serif;
      background-color: #fff;
      color: white;
      overflow-x: hidden;
    }

    /* === NAVBAR === */
    .navbar {
      background: linear-gradient(to right, #46074E, #197BD0);
      height: 80px;
      font-family: 'Ubuntu', sans-serif;
    }

    .navbar-brand {
      font-weight: 700;
      font-size: 2.2rem;
      color: white !important;
      margin-left: 20px;
    }

    .navbar-nav .nav-link {
      color: white !important;
      font-weight: 300;
      font-size: 13px;
      margin-right: 25px;
      position: relative;
      padding-bottom: 5px;
    }

    .navbar-nav .nav-link.active::after {
      content: "";
      position: absolute;
      bottom: 0px;
      left: 10%;
      width: 80%;
      height: 2px;
      background-color: white;
      border-radius: 10px;
    }

    .navbar-nav .nav-link:hover::after {
      content: "";
      position: absolute;
      bottom: 0px;
      left: 10%;
      width: 80%;
      height: 2px;
      background-color: rgba(255, 255, 255, 0.7);
      border-radius: 10px;
    }

    .search-container {
      position: relative;
      margin-right: 15px;
    }

    .search-container input {
      border: none;
      border-bottom: 1px solid rgba(255, 255, 255, 0.6);
      background: transparent;
      color: white;
      font-size: 14px;
      padding-left: 30px;
      width: 160px;
    }

    .search-container input::placeholder {
      color: rgba(255, 255, 255, 0.8);
    }

    .search-container .search-icon {
      position: absolute;
      top: 50%;
      left: 5px;
      transform: translateY(-50%);
      color: rgba(255, 255, 255, 0.7);
      font-size: 16px;
    }

    .btn-online {
      background: rgba(25, 123, 208, 0.9);
      border: 1.5px solid rgba(255, 255, 255, 0.5);
      color: white;
      border-radius: 30px;
      padding: 6px 28px;
      font-size: 14px;
      font-weight: 400;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }

    .btn-online:hover {
      background: #125ea6;
      color: white;
    }

    /* === HERO SECTION === */
    .hero {
      position: relative;
      width: 100%;
      height: 670px;
    }

    .hero img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .hero-overlay {
      position: absolute;
      top: 50%;
      left: 10%;
      transform: translateY(-50%);
      background: linear-gradient(to right, rgba(70, 7, 78, 0.9), rgba(25, 123, 208, 0.9));
      padding: 30px 50px;
      border-radius: 5px;
      max-width: 700px;
      display: flex;
      align-items: center;
      gap: 20px;
      margin-top: 164px;
    }

    .hero-overlay h2 {
      font-size: 20px;
      font-weight: 400;
      color: white;
      margin-bottom: 0;
    }

    .btn-selengkapnya {
      background: transparent;
      border: 1.5px solid white;
      color: white;
      padding: 8px 25px;
      border-radius: 30px;
      font-size: 14px;
      font-weight: 400;
      transition: 0.3s;
      white-space: nowrap;
    }

    .btn-selengkapnya:hover {
      background: rgba(255, 255, 255, 0.2);
    }

    .btn-selengkapnya i {
      margin-left: 8px;
    }

    .tentang-kami {
    background-color: #ffffff;
    padding-top: 80px;
    padding-bottom: 100px;
  }

  .tentang-kami .judul-tentang {
    font-family: 'Ubuntu', sans-serif;
    font-size: 24px;
    font-weight: 400;
    color: #4A4A4A;
    margin-bottom: 30px;
    letter-spacing: 0.5px;
  }

  .tentang-kami .isi-tentang {
    font-family: 'Ubuntu', sans-serif;
    font-weight: 300;
    font-size: 18px;
    line-height: 30px;
    color: #4A4A4A;
    max-width: 700px;
    margin: 0 auto;
  }

  .tentang-kami hr {
    width: 80%;
    margin: 40px auto 0;
    border: 0.5px solid #E0E0E0;
  }

  </style>
</head>

<body>
  <!-- === NAVBAR START === -->
  <nav class="navbar navbar-expand-lg">
    <div class="container">
      <a class="navbar-brand" href="#">klug</a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Layanan Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Artikel</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Hubungi Kami</a></li>
        </ul>

        <form class="d-flex align-items-center" role="search">
          <div class="search-container">
            <i class="bi bi-search search-icon"></i>
            <input class="form-control" type="search" placeholder="Ketik pencarian" aria-label="Search" />
          </div>
          <button class="btn btn-online" type="submit">DAFTAR ON-LINE</button>
        </form>
      </div>
    </div>
  </nav>
  <!-- === NAVBAR END === -->

  <!-- === HERO SECTION === -->
  <section class="hero">
  <img src="http://127.0.0.1:8000/klug.png" alt="klug" style="width: 1264px; height: 670px;">    <div class="hero-overlay">
      <h2>INGIN KULIAH DAN BERKARIR<br>DI LUAR NEGERI ?</h2>
      <button class="btn-selengkapnya">SELENGKAPNYA <i class="bi bi-chevron-down"></i></button>
    </div>

  </section>
<!-- === TENTANG KAMI SECTION === -->
<section class="tentang-kami text-center py-5">
  <div class="container">
    <h2 class="judul-tentang">TENTANG KAMI</h2>
    <p class="isi-tentang">
      INAKLUG adalah Konsultan Pendidikan Internasional di Indonesia yang sudah<br>
      memberangkatkan lebih dari 3000 mahasiswa Indonesia yang ingin kuliah, perjalanan<br>
      wisata dan berkarir di negara maju di dunia.
    </p>
  </div>
</section>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>