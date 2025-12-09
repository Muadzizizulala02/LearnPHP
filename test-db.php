<?php
$pdo = new PDO('sqlite:' . __DIR__ . '/data/data.sqlite');

$stmt = $pdo->query("SELECT * FROM post");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($rows);
echo "</pre>";
