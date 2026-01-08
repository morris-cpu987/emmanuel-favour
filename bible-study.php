<?php
include 'includes/db.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM bible_studies WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $study = $stmt->get_result()->fetch_assoc();
    if ($study) {
        include 'includes/header.php';
        echo '<section><h2>' . htmlspecialchars($study['title']) . '</h2><p>' . nl2br(htmlspecialchars($study['content'])) . '</p><br><a href="bible-study.php" class="btn">Back to Studies</a></section>';
        include 'includes/footer.php';
        exit;
    }
}

$studies = $conn->query("SELECT * FROM bible_studies ORDER BY created_at DESC");
?>

<?php include 'includes/header.php'; ?>

<section>
  <h2>BIBLE STUDY</h2>
  <div class="grid">
    <?php while ($study = $studies->fetch_assoc()): ?>
    <div class="card">
      <h3><?php echo htmlspecialchars($study['title']); ?></h3>
      <p><?php echo htmlspecialchars(substr($study['content'], 0, 150)); ?>...</p>
      <button onclick="window.location.href='bible-study.php?id=<?php echo $study['id']; ?>'">Read More</button>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<?php include 'includes/footer.php'; ?>