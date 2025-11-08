<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <!-- Agar tampilan responsif di semua perangkat -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Nexz | Manajemen Produk</title>

    <!-- 🧱 Bootstrap 5: Framework CSS untuk tampilan modern & responsif -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />

    <!-- 🎨 Bootstrap Icons: ikon tambahan (edit, delete, add, dsb.) -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet"
    />

    <!-- 💅 File CSS kustom: tempat kamu atur tema warna merah elegan -->
    <link rel="stylesheet" href="assets/css/style.css" />
  </head>
  <body>
    <!-- Navbar modern dengan tema merah -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger bg-gradient shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">
          <i class="bi bi-bag-heart-fill me-2"></i>Nexz
        </a>

        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link active" href="index.php?action=list">
                <i class="bi bi-house-door me-1"></i>Home
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="index.php?action=add">
                <i class="bi bi-plus-circle me-1"></i>Tambah Produk
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
