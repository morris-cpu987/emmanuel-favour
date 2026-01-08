<?php
include 'includes/db.php';

$partners = $conn->query("SELECT * FROM partners WHERE status = 'active' ORDER BY created_at DESC");
?>

<?php include 'includes/header.php'; ?>

<section>
  <h2>MINISTRY PARTNERS</h2>
  <div class="partners-grid">
    <?php while ($partner = $partners->fetch_assoc()): ?>
    <div>
      <img src="<?php echo htmlspecialchars($partner['logo'] ?: 'https://via.placeholder.com/120x60'); ?>" alt="<?php echo htmlspecialchars($partner['name']); ?>" onclick="window.open('<?php echo htmlspecialchars($partner['website']); ?>', '_blank')">
      <h4><?php echo htmlspecialchars($partner['name']); ?></h4>
      <p><?php echo htmlspecialchars($partner['description']); ?></p>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>