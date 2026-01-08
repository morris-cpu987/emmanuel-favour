<?php
include 'includes/db.php';

$sermons = $conn->query("SELECT * FROM sermons ORDER BY created_at DESC");
?>

<?php include 'includes/header.php'; ?>

<section>
  <h2>SERMONS</h2>
  <div class="grid">
    <?php while ($sermon = $sermons->fetch_assoc()): ?>
    <div class="card">
      <h3><?php echo htmlspecialchars($sermon['title']); ?></h3>
      <p><?php echo htmlspecialchars($sermon['description']); ?></p>
      <p><strong>Type:</strong> <?php echo ucfirst($sermon['media_type']); ?></p>
      <?php if (strpos($sermon['media_url'], 'youtube.com') !== false || strpos($sermon['media_url'], 'youtu.be') !== false): ?>
        <button onclick="window.open('<?php echo htmlspecialchars($sermon['media_url']); ?>', '_blank')">Watch on YouTube</button>
      <?php else: ?>
        <button onclick="window.open('<?php echo htmlspecialchars($sermon['media_url']); ?>', '_blank')"><?php echo $sermon['media_type'] == 'video' ? 'Watch' : 'Listen'; ?></button>
      <?php endif; ?>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>