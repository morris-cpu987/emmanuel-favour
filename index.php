<?php
include 'includes/db.php';

// Fetch latest 3 sermons
$sermons = $conn->query("SELECT * FROM sermons ORDER BY created_at DESC LIMIT 3");

// Fetch latest 3 bible studies
$bible_studies = $conn->query("SELECT * FROM bible_studies ORDER BY created_at DESC LIMIT 3");

// Fetch 3 products
$products = $conn->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 3");

// Fetch all active partners
$partners = $conn->query("SELECT * FROM partners WHERE status = 'active'");
?>

<?php include 'includes/header.php'; ?>

<!-- HERO -->
<section class="hero">
  <div class="slide active" style="background-image: url('uploads/Img-5.jpg');">
    <div class="hero-content">
      <h1>REVELATION FOR<br><span style="color: #ffd700;">TRANSFORMATION</span></h1>
      <p>For God and my generation</p>
      <a href="sermons.php" class="btn">WATCH SERMONS</a>
    </div>
  </div>
  <div class="slide" style="background-image: url('uploads/Screenshot_20240418-100402.png');">
    <div class="hero-content">
      <h1>BUILDING<br><span style="color: #ff6b6b;">CAPACITY</span></h1>
      <p style="color: black;"></p>
      <a href="bible-study.php" class="btn">EXPLORE BIBLE STUDY</a>
    </div>
  </div>
  <div class="slide" style="background-image: url('uploads/Img-16.jpg');">
    <div class="hero-content">
      <h1>JOIN OUR<br><span style="color: #4ecdc4;">SPIRITUAL JOURNEY</span></h1>
      <p>"You can never fake capacity,<br>pay the price and get what is real"
    </p>
      <a href="https://wa.me/254704023923" class="btn">GET IN TOUCH</a>
    </div>
  </div>
</section>

<!-- ABOUT -->
<section>
  <h2>ABOUT EMMANUEL FAVOUR</h2>
  <div class="about">
    <img src="uploads/Img-20.jpg" alt="Pastor">
    <div>
      <p>
        Emmanuel Favour is a young, Kingdom-minded leader and a transformative speaker with a strong passion for leadership, mentorship, and societal impact. He is a University Lecturer, Financial Consultant, and a sought-after youth opinion leader in faith, corporate strategy, business, entrepreneurship, and related fields across Kenya.
      </p>
      <br>
      <a href="about.php" class="btn">READ MORE</a>
    </div>
  </div>
</section>

<!-- SERMONS -->
<section class="gray" id="sermons">
  <h2>LATEST SERMONS</h2>
  <div class="grid">
    <?php while ($sermon = $sermons->fetch_assoc()): ?>
    <div class="card">
      <h3><?php echo htmlspecialchars($sermon['title']); ?></h3>
      <p><?php echo htmlspecialchars(substr($sermon['description'], 0, 100)); ?>...</p>
      <button onclick="window.location.href='sermons.php'">Watch</button>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<!-- BIBLE STUDY -->
<section>
  <h2>BIBLE STUDY</h2>
  <div class="grid">
    <?php while ($study = $bible_studies->fetch_assoc()): ?>
    <div class="card">
      <h3><?php echo htmlspecialchars($study['title']); ?></h3>
      <p><?php echo htmlspecialchars(substr($study['content'], 0, 100)); ?>...</p>
      <button onclick="window.location.href='bible-study.php?id=<?php echo $study['id']; ?>'">Read</button>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<!-- STORE -->
<section class="gray">
  <h2>MINISTRY STORE</h2>
  <div class="grid">
    <?php while ($product = $products->fetch_assoc()): ?>
    <div class="product">
      <img src="<?php echo htmlspecialchars($product['image'] ?: 'https://via.placeholder.com/300'); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
      <h4><?php echo htmlspecialchars($product['name']); ?></h4>
      <span>KES <?php echo number_format($product['price'], 0); ?></span>
      <button onclick="window.location.href='store.php'">Shop Now</button>
    </div>
    <?php endwhile; ?>
  </div>
</section>

<!-- PARTNERS -->
<section>
  <h2>OUR MINISTRY PARTNERS</h2>
  <div class="partners-grid">
    <?php while ($partner = $partners->fetch_assoc()): ?>
    <img src="<?php echo htmlspecialchars($partner['logo'] ?: 'https://via.placeholder.com/120x60'); ?>" alt="<?php echo htmlspecialchars($partner['name']); ?>" onclick="window.open('<?php echo htmlspecialchars($partner['website']); ?>', '_blank')">
    <?php endwhile; ?>
  </div>
</section>

<!-- CTA -->
<section class="cta">
  <h2>JOIN US & GET INVOLVED</h2>
  <p>Be part of our mission to transform lives for Christ.</p>
  <br>
  <a href="contact.php" class="btn">CONTACT US</a>
</section>

<?php include 'includes/footer.php'; ?>

<!-- APPOINTMENT POPUP -->
<div id="appointment-popup" class="popup-modal">
  <div class="popup-content">
    <span class="close-btn">&times;</span>
    <h3>Book an Appointment</h3>
    <p>Schedule a personal meeting with Pastor Emmanuel for guidance and prayer.</p>
    <a href="https://wa.me/1234567890?text=Hi,%20I%20want%20to%20book%20an%20appointment." class="btn" target="_blank">Book via WhatsApp</a>
  </div>
</div>