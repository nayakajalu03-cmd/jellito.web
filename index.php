<?php
require_once __DIR__ . '/config/database.php';

$products = [];
$result = $conn->query("SELECT id, name, description, image, price_label FROM products WHERE is_active = 1 ORDER BY sort_order, id");
if ($result) {
    while ($row = $result->fetch_assoc()) $products[] = $row;
}

$success = false;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $name = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $contact === '' || $message === '') {
        $error = 'Mohon lengkapi semua kolom terlebih dahulu.';
    } else {
        $stmt = $conn->prepare("INSERT INTO inquiries (customer_name, contact, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $contact, $message);
        if ($stmt->execute()) $success = true;
        else $error = 'Pesan belum berhasil dikirim. Silakan coba kembali.';
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Jellito — Sensasi Jelly Lembut, Penuh Keceriaan. Temukan kesegaran dan manisnya jelly pilihan.">
  <title>JELLITO — Sensasi Jelly Lembut</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Fredoka:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <nav class="nav container">
    <a class="brand" href="#beranda" aria-label="Jellito beranda">JELLITO<span class="brand-dot">.</span></a>
    <button class="menu-toggle" id="menuToggle" aria-label="Buka menu" aria-expanded="false"><span></span><span></span><span></span></button>
    <div class="nav-links" id="navLinks">
      <a href="#beranda">Beranda</a>
      <a href="#tentang">Tentang</a>
      <a href="#produk">Produk</a>
      <a href="#galeri">Galeri</a>
      <a class="nav-cta" href="#kontak">Hubungi Kami <span>↗</span></a>
    </div>
  </nav>
</header>

<main>
<section class="hero" id="beranda">
  <div class="hero-glow glow-one"></div><div class="hero-glow glow-two"></div>
  <div class="container hero-grid">
    <div class="hero-copy">
      <span class="eyebrow"><i></i> SWEET • FRESH • JOYFUL</span>
      <h1>Sensasi Jelly<br><span class="gradient-text">Lembut, Penuh</span><br>Keceriaan.</h1>
      <p>Temukan pengalaman menikmati jelly yang segar, lembut, dan manis dalam setiap sajian Jellito.</p>
      <div class="hero-actions">
        <a class="button button-primary" href="#produk">Jelajahi Produk <span>→</span></a>
        <a class="button button-ghost" href="#tentang">Kenali Jellito</a>
      </div>
      <div class="hero-note"><span class="note-star">✳</span><span>Dibuat untuk menemani<br>momen manismu.</span></div>
    </div>
    <div class="hero-visual">
      <div class="orbit orbit-a"></div><div class="orbit orbit-b"></div>
      <div class="hero-sticker sticker-top">SO<br>YUMMY!</div>
      <div class="hero-product">
        <img src="assets/images/jellito-main.jpg" alt="Jelly Jellito dengan topping keju" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
        <div class="image-fallback">JELLITO<span>Jelly • Sweet • Joy</span></div>
      </div>
      <div class="hero-sticker sticker-bottom">♥ SWEET<br>MOMENT</div>
      <span class="spark spark-one">✦</span><span class="spark spark-two">✧</span>
    </div>
  </div>
  <div class="hero-bottom container"><span>MADE WITH JOY</span><span class="scroll-line"></span><span>SCROLL TO EXPLORE</span></div>
</section>

<section class="intro section-pad" id="tentang">
  <div class="container intro-grid">
    <div><span class="eyebrow dark"><i></i> HELLO, JELLY LOVERS!</span><h2>Manisnya rasa,<br><span class="gradient-text">serunya suasana.</span></h2></div>
    <div class="intro-text"><p>Jellito merupakan merek yang ceria dengan cita rasa segar melalui produk jelly pilihan. Kami menghadirkan identitas yang penuh warna dan menyenangkan, agar setiap sajian membawa suasana lebih ceria.</p><a class="text-link" href="#produk">Lihat produk kami <span>↗</span></a></div>
  </div>
  <div class="container value-row">
    <article class="value-card"><span class="value-icon">✦</span><h3>Ceria</h3><p>Identitas penuh warna yang membawa suasana menyenangkan.</p></article>
    <article class="value-card"><span class="value-icon">〰</span><h3>Lembut</h3><p>Sensasi jelly lembut untuk menemani momen manismu.</p></article>
    <article class="value-card"><span class="value-icon">✿</span><h3>Segar</h3><p>Cita rasa segar dalam sajian jelly yang menggugah selera.</p></article>
  </div>
</section>

<section class="products section-pad" id="produk">
  <div class="container">
    <div class="section-heading"><div><span class="eyebrow"><i></i> OUR SWEET COLLECTION</span><h2>Kenalan dengan<br><span class="gradient-text">Jellito!</span></h2></div><p>Kesegaran dan manisnya rasa dalam sajian yang siap menceriakan harimu.</p></div>
    <div class="product-grid">
      <?php if (count($products)): ?>
        <?php foreach ($products as $index => $product): ?>
          <article class="product-card">
            <div class="product-image product-image-<?php echo ($index % 3) + 1; ?>">
              <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" onerror="this.style.display='none';this.nextElementSibling.style.display='grid'">
              <div class="product-placeholder">JELLITO<span>♥</span></div>
              <span class="product-number">0<?php echo $index + 1; ?></span>
            </div>
            <div class="product-info"><div><h3><?php echo htmlspecialchars($product['name']); ?></h3><p><?php echo htmlspecialchars($product['description']); ?></p></div><span class="price-label"><?php echo htmlspecialchars($product['price_label']); ?></span></div>
            <a class="product-link" href="#kontak" data-product="<?php echo htmlspecialchars($product['name']); ?>">Tanyakan produk <span>↗</span></a>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <p>Produk akan segera ditampilkan.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="gallery section-pad" id="galeri">
  <div class="container">
    <div class="section-heading gallery-heading"><div><span class="eyebrow dark"><i></i> A LITTLE EYE CANDY</span><h2>Jelly moments,<br><span class="gradient-text">happy memories.</span></h2></div><p>Intip keseruan dan tampilan sajian Jellito.</p></div>
    <div class="gallery-grid">
      <div class="gallery-item gallery-large"><img src="assets/images/alina.jpeg
      " alt="Sajian jelly Jellito" onerror="this.style.display='none'"><span>Sweet delight</span></div>
      <div class="gallery-item gallery-gradient"><div class="gallery-word">JELLI<br>TO!</div><span>Made to make you smile</span></div>
      <div class="gallery-item gallery-small"><img src="assets/images/alvin.jpeg" alt="Jelly dalam cup" onerror="this.style.display='none'"><span>Little happiness</span></div>
    </div>
  </div>
</section>

<section class="social-section">
  <div class="container social-inner"><div><span class="eyebrow"><i></i> LET'S BE FRIENDS</span><h2>Ikuti keseruan<br>Jellito di Instagram.</h2><p>Dapatkan kabar dan lihat konten terbaru dari Jellito.</p></div><a class="social-button" href="https://www.instagram.com/jellito_id/" target="_blank" rel="noopener"><span class="instagram-icon">◎</span><span><small>FOLLOW US ON INSTAGRAM</small><strong>@jellito_id</strong></span><b>↗</b></a></div>
</section>

<section class="contact section-pad" id="kontak">
  <div class="container contact-grid">
    <div class="contact-copy"><span class="eyebrow dark"><i></i> SAY HELLO</span><h2>Yuk, mulai<br><span class="gradient-text">momen manismu!</span></h2><p>Punya pertanyaan atau ingin mengetahui produk Jellito lebih lanjut? Kirim pesan melalui formulir ini.</p><div class="contact-social">Instagram <a href="https://www.instagram.com/jellito_id/" target="_blank" rel="noopener">@jellito_id ↗</a></div></div>
    <form class="contact-form" method="POST" action="#kontak">
      <?php if ($success): ?><div class="form-alert success">Pesan berhasil disimpan. Terima kasih sudah menghubungi Jellito!</div><?php endif; ?>
      <?php if ($error): ?><div class="form-alert error"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
      <label for="name">Nama kamu</label><input id="name" name="name" type="text" placeholder="Masukkan nama" required>
      <label for="contactInput">Kontak (WhatsApp / email)</label><input id="contactInput" name="contact" type="text" placeholder="Bagaimana kami menghubungimu?" required>
      <label for="message">Pesan</label><textarea id="message" name="message" rows="4" placeholder="Tulis pesanmu di sini..." required></textarea>
      <button class="button button-primary submit-button" type="submit" name="send_message">Kirim Pesan <span>→</span></button>
      <small class="form-footnote">Pesan akan tersimpan ke database Jellito.</small>
    </form>
  </div>
</section>
</main>

<footer class="footer"><div class="container footer-main"><a class="brand footer-brand" href="#beranda">JELLITO<span class="brand-dot">.</span></a><p>Sensasi Jelly Lembut,<br>Penuh Keceriaan.</p><a href="https://www.instagram.com/jellito_id/" target="_blank" rel="noopener">@jellito_id ↗</a></div><div class="container footer-bottom"><span>© <?php echo date('Y'); ?> JELLITO. All sweet moments reserved.</span><a href="#beranda">Kembali ke atas ↑</a></div></footer>
<script src="assets/js/script.js"></script>
</body>
</html>
