<?php
require_once __DIR__ . '/../models/ProductModel.php';
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../functions.php';

/**
 * Class ProductController
 * -------------------------
 * Mengatur semua aksi CRUD produk
 */
class ProductController {
    private $model;

    public function __construct() {
        global $pdo;
        $this->model = new ProductModel($pdo);
    }

    // Tampilkan daftar produk
    public function index() {
        $products = $this->model->getAll();
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/product_list.php';
        include __DIR__ . '/../views/footer.php';
    }

    // Form tambah produk
    public function create() {
        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/product_form.php';
        include __DIR__ . '/../views/footer.php';
    }

    // Simpan produk baru
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $price = (float) ($_POST['price'] ?? 0);
            $stock = (int) ($_POST['stock'] ?? 0);

            if (empty($name)) {
                flash('error', 'Nama produk wajib diisi.');
                redirect('index.php?action=add');
            }

            if ($price < 0 || $stock < 0) {
                flash('error', 'Harga dan stok tidak boleh negatif.');
                redirect('index.php?action=add');
            }

            $this->model->create($name, $price, $stock);
            flash('success', 'Produk berhasil ditambahkan.');
            redirect('index.php');
        }
    }

    // Form edit produk
    public function edit($id = null) {
        if (!$id) {
            flash('error', 'ID produk tidak valid.');
            redirect('index.php');
        }

        $product = $this->model->getById($id);
        if (!$product) {
            flash('error', 'Produk tidak ditemukan.');
            redirect('index.php');
        }

        include __DIR__ . '/../views/header.php';
        include __DIR__ . '/../views/product_form.php';
        include __DIR__ . '/../views/footer.php';
    }

    // Update data produk
    public function update($id = null) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int) ($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $price = (float) ($_POST['price'] ?? 0);
            $stock = (int) ($_POST['stock'] ?? 0);

            if ($id <= 0) {
                flash('error', 'ID produk tidak valid.');
                redirect('index.php');
            }

            if (empty($name)) {
                flash('error', 'Nama produk wajib diisi.');
                redirect('index.php?action=edit&id=' . $id);
            }

            $this->model->update($id, $name, $price, $stock);
            flash('success', 'Produk berhasil diperbarui.');
            redirect('index.php');
        }
    }

    // Hapus produk
    public function delete($id = null) {
        if ($id && $id > 0) {
            $this->model->delete($id);
            flash('success', 'Produk berhasil dihapus.');
        } else {
            flash('error', 'ID produk tidak valid.');
        }
        redirect('index.php');
    }
}
?>
