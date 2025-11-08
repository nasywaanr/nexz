<?php
/**
 * Product Form View
 * ----------------------
 * Digunakan untuk menambah atau mengedit data produk.
 * Form ini otomatis menyesuaikan action berdasarkan mode (add/edit).
 */
?>
<div class="card shadow-sm">
 <div class="card-header custom-header text-white">
    <h5 class="mb-0">
      <?= isset($product) ? 'Edit Product' : 'Add New Product' ?>
    </h5>
  </div>

  <div class="card-body">
    <!-- Form kirim data ke controller (store/update) -->
    <form
      action="index.php?action=<?= isset($product) ? 'update&id=' . $product['id'] : 'store' ?>"
      method="POST"
    >
      <!-- Input nama produk -->
      <div class="mb-3">
        <label for="name" class="form-label">Product Name</label>
        <input
          type="text"
          id="name"
          name="name"
          class="form-control"
          required
          value="<?= isset($product) ? htmlspecialchars($product['name']) : '' ?>"
        />
      </div>

      <!-- Input harga produk -->
      <div class="mb-3">
        <label for="price" class="form-label">Price</label>
        <input
          type="number"
          id="price"
          name="price"
          step="0.01"
          class="form-control"
          required
          value="<?= isset($product) ? $product['price'] : '' ?>"
        />
      </div>

      <!-- Input stok produk -->
      <div class="mb-3">
        <label for="stock" class="form-label">Stock</label>
        <input
          type="number"
          id="stock"
          name="stock"
          class="form-control"
          required
          value="<?= isset($product) ? $product['stock'] : '' ?>"
        />
      </div>

      <!-- Tombol aksi -->
      <div class="d-flex justify-content-between">
        <a href="index.php" class="btn btn-secondary">Back</a>
        <button type="submit" class="btn custom-save-btn">
          <?= isset($product) ? 'Update' : 'Save' ?>
        </button>
      </div>
    </form>
  </div>
</div>
