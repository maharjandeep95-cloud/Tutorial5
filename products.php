<?php
require 'session_config.php';
require 'connect.php';

$q = trim($_GET['q'] ?? '');

$stmt = $pdo->prepare('SELECT * FROM Products WHERE ProductName LIKE ?');
$stmt->execute(['%' . $q . '%']);
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Products</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>My Shop</h1>
    <nav>
        <a href="products.php">Products</a>
        <?php if (isset($_SESSION['username'])): ?>
            Hello, <?= htmlspecialchars($_SESSION['username']) ?>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </nav>
</header>
<main>
<h2>Products</h2>
<form method="get">
    <input type="search" name="q" value="<?= htmlspecialchars($q) ?>">
    <button type="submit">Search</button>
</form>
<?php if (!$products): ?>
    <p>No products found.</p>
<?php endif; ?>
<table>
    <tr><th>Image</th><th>Name</th><th>Price</th></tr>
    <?php foreach ($products as $row): ?>
    <tr>
        <td>
            <?php if ($row['ProductImage']): ?>
                <img src="uploads/<?= htmlspecialchars($row['ProductImage']) ?>"
                     alt="<?= htmlspecialchars($row['ProductName']) ?>" width="80">
            <?php endif; ?>
        </td>
        <td><?= htmlspecialchars($row['ProductName']) ?></td>
        <td><?= htmlspecialchars($row['Price']) ?></td>
    </tr>
    <?php endforeach; ?>
</table>
</main>
<footer><p>&copy; 5CS045 Full Stack Web Development</p></footer>
</body>
</html>
