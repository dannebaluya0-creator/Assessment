<?php
include 'db.php';

$id = $_GET['id'] ?? 0;

$sql = "SELECT product_image FROM products WHERE product_id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    header("Content-Type: image/png");
    readfile("showimage.png");
    exit;
}

$row = $result->fetch_assoc();

if (empty($row['product_image'])) {
    header("Content-Type: image/png");
    readfile("showimage.png");
    exit;
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$type = finfo_buffer($finfo, $row['product_image']);
finfo_close($finfo);

header("Content-Type: $type");
echo $row['product_image'];
exit;
?>