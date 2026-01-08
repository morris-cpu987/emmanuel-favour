<?php
include 'includes/db.php';

$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<?php include 'includes/header.php'; ?>

<section class="store-hero">
  <h1>MINISTRY STORE</h1>
  <p>Discover inspiring resources to deepen your faith journey</p>
</section>

<section class="store-section">
  <div class="grid">
    <?php while ($product = $products->fetch_assoc()): ?>
    <div class="product">
      <div class="product-image">
        <img src="<?php echo htmlspecialchars($product['image'] ?: 'https://via.placeholder.com/300'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
      </div>
      <div class="product-info">
        <h4><?php echo htmlspecialchars($product['name']); ?></h4>
        <p><?php echo htmlspecialchars($product['description']); ?></p>
        <span class="price">KES <?php echo number_format($product['price'], 0); ?></span>
        <a href="https://wa.me/254704023923?text=Hi,%20I%20want%20to%20buy%20<?php echo urlencode($product['name']); ?>%20for%20KES%20<?php echo $product['price']; ?>." class="btn buy-btn" target="_blank">Buy Now</a>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>