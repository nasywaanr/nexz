<?php
class ProductModel {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getAll() {
        $stmt = $this->pdo->query('SELECT * FROM products ORDER BY id DESC');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->pdo->prepare('SELECT * FROM products WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $price, $stock) {
        $stmt = $this->pdo->prepare('INSERT INTO products (name, price, stock) VALUES (?, ?, ?)');
        return $stmt->execute([$name, $price, $stock]);
    }

    public function update($id, $name, $price, $stock) {
        $stmt = $this->pdo->prepare('
            UPDATE products 
            SET name = ?, price = ?, stock = ?, updated_at = NOW() 
            WHERE id = ?
        ');
        return $stmt->execute([$name, $price, $stock, $id]);
    }

    public function delete($id) {
        $stmt = $this->pdo->prepare('DELETE FROM products WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
?>
