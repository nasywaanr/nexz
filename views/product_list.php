<?php
/**
 * Product List View
 * ----------------------
 * Menampilkan semua produk dalam tabel bergaya modern.
 * Gunakan tema merah pastel agar senada dengan form dan navbar.
 */
?>

<div class="card shadow-sm mt-4">
  <!-- Header Card -->
  <div class="card-header custom-header text-white d-flex justify-content-between align-items-center">
    <h5 class="mb-0"><i class="bi bi-box-seam"></i> Daftar Produk</h5>
    <a href="index.php?action=add" class="btn btn-light btn-sm fw-semibold rounded-pill">
      <i class="bi bi-plus-circle"></i> Tambah Produk
    </a>
  </div>

  <!-- Body Card -->
  <div class="card-body bg-light-subtle">
    <table class="table table-hover align-middle text-center">
      <thead class="table-header">
        <tr>
          <th>No</th>
          <th>Nama Produk</th>
          <th>Rupiah</th>
          <th>Stok</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($products)): ?>
          <?php foreach ($products as $index => $product): ?>
            <tr>
              <td><?= $index + 1 ?></td>
              <td><?= htmlspecialchars($product['name']) ?></td>
              <td class="text-danger fw-semibold">
                Rp <?= number_format($product['price'], 0, ',', '.') ?>
              </td>
              <td>
                <span class="badge bg-light text-danger border border-danger rounded-pill px-3">
                  <?= $product['stock'] ?>
                </span>
              </td>
              <td>
                <a href="index.php?action=edit&id=<?= $product['id'] ?>" class="btn btn-outline-danger btn-sm rounded-pill px-3 me-1">
                  <i class="bi bi-pencil-square"></i> Edit
                </a>
                <a href="index.php?action=delete&id=<?= $product['id'] ?>"
                   class="btn btn-danger btn-sm rounded-pill px-3"
                   onclick="return confirm('Yakin ingin menghapus produk ini?')">
                  <i class="bi bi-trash"></i> Hapus
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="5" class="text-muted">Belum ada produk.</td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
