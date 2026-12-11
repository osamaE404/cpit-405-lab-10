<?php
// Student: Osama Gharawi. Student ID: add your ID before submission.
declare(strict_types=1);
require_once __DIR__ . '/Database.php';
function products(): array { return database()->query('SELECT id, name, price, quantity FROM products ORDER BY id')->fetchAll(); }
function updateProduct(int $id, int $quantity): bool {
    $statement = database()->prepare('UPDATE products SET quantity = ? WHERE id = ?');
    $statement->execute([$quantity, $id]);
    $exists = database()->prepare('SELECT id FROM products WHERE id = ?');
    $exists->execute([$id]); return $exists->fetch() !== false;
}
function deleteProduct(int $id): bool { $statement = database()->prepare('DELETE FROM products WHERE id = ?'); $statement->execute([$id]); return $statement->rowCount() > 0; }
