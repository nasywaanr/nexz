<?php
require_once 'controllers/ProductController.php';

$controller = new ProductController();
$action = $_GET['action'] ?? '';

// Routing sederhana untuk tiap aksi
switch ($action) {
  case '':
  case 'list':
    $controller->index();
    break;

  case 'add':
    $controller->create(); // tampilkan form tambah produk
    break;

  case 'store':
    $controller->store();  // proses simpan produk baru
    break;

  case 'edit':
    $controller->edit($_GET['id'] ?? null); // tampilkan form edit
    break;

  case 'update':
    $controller->update($_GET['id'] ?? null); // proses update produk
    break;

  case 'delete':
    $controller->delete($_GET['id'] ?? null); // hapus produk
    break;

  default:
    // Pesan alert dalam card (bukan cuma teks polos)
    echo '
    <!DOCTYPE html>
    <html lang="id">
    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>Nexz | Aksi Tidak Dikenal</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
      <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" />
      <style>
        :root {
          --main-red: #e85a5a; /* Merah soft elegan */
          --light-red: #fff5f5;
        }
        body {
          background-color: var(--light-red);
          font-family: "Poppins", sans-serif;
        }
        .card {
          max-width: 600px;
          margin: 100px auto;
          border-radius: 15px;
          box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
          border: none;
        }
        .card-header {
          background-color: var(--main-red);
          color: white;
          font-weight: bold;
          border-top-left-radius: 15px;
          border-top-right-radius: 15px;
        }
      </style>
    </head>
    <body>
      <div class="container">
        <div class="card text-center">
          <div class="card-header">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> Aksi Tidak Dikenal
          </div>
          <div class="card-body">
            <p class="lead mb-4">Aksi yang kamu pilih tidak dikenali oleh sistem.</p>
            <a href="index.php" class="btn btn-danger">
              <i class="bi bi-arrow-left"></i> Kembali ke Beranda
            </a>
          </div>
        </div>
      </div>
    </body>
    </html>';
    break;
}
?>
