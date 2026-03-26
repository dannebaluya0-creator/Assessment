<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $product_id = intval($_POST['product_id']);
    $quantity   = intval($_POST['quantity']);

    // (Customer data collected but not stored yet)
    $customer_name = $_POST['customer_name'];
    $address       = $_POST['address'];
    $email         = $_POST['email'];

    $check = mysqli_query($conn, "SELECT stocks FROM products WHERE product_id = $product_id");
    $row = mysqli_fetch_assoc($check);

    if ($quantity > $row['stocks']) {
        echo "<script>alert('Not enough stock available');</script>";
    } else {
        $new_stock = $row['stocks'] - $quantity;
        mysqli_query($conn, "UPDATE products SET stocks = $new_stock WHERE product_id = $product_id");
        echo "<script>alert('Order successful'); window.location='products.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Products</title>

<link href="JDVP/assets/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="style.css" rel="stylesheet">
</head>

<body>

<nav>
  <div class="nav-left">
    <a href="home.php">Home</a>
    <a href="products.php" class="active">Products</a>
    <a href="about.php">About Us</a>
    <a href="contact.php">Contact Us</a>
  </div>

  <div class="nav-icons">
    <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke-width="2">
      <circle cx="12" cy="7" r="4"></circle>
      <path d="M5.5 21a6.5 6.5 0 0 1 13 0"></path>
    </svg>
    <svg class="icon-svg" viewBox="0 0 24 24" fill="none" stroke-width="2">
      <circle cx="9" cy="20" r="1"></circle>
      <circle cx="17" cy="20" r="1"></circle>
      <path d="M3 3h2l3 12h11l3-8H6"></path>
    </svg>
  </div>
</nav>

<main>
<section class="product-grid">
<?php
$result = mysqli_query($conn, "SELECT * FROM products");
while ($p = mysqli_fetch_assoc($result)):
?>
  <div class="product-card"
       data-id="<?= $p['product_id'] ?>"
       data-name="<?= $p['product_name'] ?>"
       data-price="<?= $p['price'] ?>"
       data-stocks="<?= $p['stocks'] ?>"
       data-img="showimage.php?id=<?= $p['product_id'] ?>">

    <div class="product-img-holder">
      <img src="showimage.php?id=<?= $p['product_id'] ?>" alt="Product">
    </div>

    <p><strong><?= $p['product_name'] ?></strong></p>
    <p>₱<?= number_format($p['price'],2) ?></p>
    <p>Stocks: <?= $p['stocks'] ?></p>

    <div class="btn-group">
      <button onclick="openModal(this.closest('.product-card'))">
        Buy Now
      </button>
    </div>
  </div>
<?php endwhile; ?>
</section>
</main>

<!-- MODAL -->
<div class="modal-bg" id="productModal">
  <div class="modal-box">
    <button class="modal-close" onclick="closeModal()">✕</button>

    <img id="modalImg" alt="Product">
    <h3 id="modalName"></h3>
    <p>Price: ₱<span id="modalPrice"></span></p>
    <p>Stocks: <span id="modalStocks"></span></p>

    <form method="POST">

      <input type="hidden" name="product_id" id="modalProductId">

      <label>Customer Name</label>
      <input type="text" name="customer_name" required>

      <label>Address</label>
      <input type="text" name="address" required>

      <label>Email</label>
      <input type="email" name="email" required>

      <label>Quantity</label>
      <input type="number" name="quantity" id="qty" value="1" min="1">

      <p><strong>Total:</strong> ₱<span id="totalPrice">0.00</span></p>

      <button type="submit" class="btn btn-danger w-100">
        Confirm Order
      </button>

    </form>
  </div>
</div>

<script>
let price = 0;

function openModal(card) {
  price = parseFloat(card.dataset.price);

  document.getElementById('modalName').textContent = card.dataset.name;
  document.getElementById('modalPrice').textContent = price.toFixed(2);
  document.getElementById('modalStocks').textContent = card.dataset.stocks;
  document.getElementById('modalImg').src = card.dataset.img;
  document.getElementById('modalProductId').value = card.dataset.id;

  document.getElementById('qty').value = 1;
  updateTotal();

  document.getElementById('productModal').classList.add('open');
  document.body.classList.add('modal-open');
}

function closeModal() {
  document.getElementById('productModal').classList.remove('open');
  document.body.classList.remove('modal-open');
}

function updateTotal() {
  const qty = parseInt(document.getElementById('qty').value) || 1;
  document.getElementById('totalPrice').textContent = (price * qty).toFixed(2);
}

document.getElementById('qty').addEventListener('input', updateTotal);
</script>

<footer>&copy; 2026 All rights reserved.</footer>
</body>
</html>
