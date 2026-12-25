<?php
require 'connect.php';
require 'blade.php';




$q = trim($_GET['q'] ?? '');
$search = '%' . $q . '%';
$perPage = 10;


$count = $pdo->prepare(
    'SELECT COUNT(*) FROM Products WHERE ProductName LIKE ?'
);
$count->execute([$search]);
$totalPages = max(1, (int) ceil($count->fetchColumn() / $perPage));


$page = (int) ($_GET['page'] ?? 1);
$page = min(max(1, $page), $totalPages);
$offset = ($page - 1) * $perPage;


$stmt = $pdo->prepare(
    'SELECT * FROM Products WHERE ProductName LIKE ?
     ORDER BY ProductID LIMIT ? OFFSET ?'
);
$stmt->bindValue(1, $search);
$stmt->bindValue(2, $perPage, PDO::PARAM_INT);
$stmt->bindValue(3, $offset, PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();
?>
echo $blade->run('products', [
    'products' => $products,
    'q' => $q,
]);

