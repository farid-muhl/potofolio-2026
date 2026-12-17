<?php
declare(strict_types=1);
session_start();
if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
$status = $_GET['status'] ?? '';
$success = $status === 'success';
$error = $status === 'error';
?>
<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#050505">
  <title>PORTOFOLIO — FARID</title>
  <link rel="icon" type="image/png" href="assets/images/favicon.png">
  <link rel="apple-touch-icon" href="assets/images/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700;800;900&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="progress"><i id="progressBar"></i></div>
  <header><a class="brand" href="#home">PORTO<span>.</span></a><button id="menuToggle" aria-label="Buka menu">☰</button>
    <nav id="nav"><a href="#about">ABOUT</a><a href="#tools">TOOLS</a><a href="#photography">PHOTOGRAPHY</a><a
        href="#graphic">GRAPHIC DESIGN</a><a href="#projects">PROJECTS</a><a href="#contact">CONTACT ↗</a></nav>
  </header>
  <main>
    <section class="hero" id="home">
      <div class="watermark">2026</div>
      <div class="hero-inner reveal">
        <p class="eyebrow">PORTFOLIO FARID <span>— 2026</span></p>
        <h1>PORTO<br>FOLIO<span>.</span></h1>
        <div class="hero-bottom">
          <p class="mono">PHOTOGRAPHY<br>GRAPHIC DESIGN<br>CREATIVE WORKS</p><a class="circle"
            href="#about">EXPLORE<br><b>↘</b></a>
        </div>
      </div>
      <small class="side mono">SELECTED WORKS / 2026</small><a class="scroll mono" href="#about">— SCROLL TO EXPLORE</a>
    </section>

    <section class="about section-pad" id="about">
      <p class="kicker reveal">01 / ABOUT ME</p>
      <div class="about-grid">
        <div class="reveal">
          <p class="eyebrow">A LITTLE INTRODUCTION</p>
          <h2>HELLO,<br>I'M <em>Muhammad Farid.</em></h2>
          <p class="body">Saya adalah kreator visual yang tertarik pada fotografi, desain grafis, dan eksplorasi ide.
            Saya senang mengubah gagasan menjadi karya visual yang memiliki cerita dan karakter.</p>
          <div class="tags"><span>PHOTOGRAPHY</span><span>GRAPHIC DESIGN</span><span>CREATIVE</span></div>
          <div class="social-links">
            <a href="https://www.instagram.com/farid.muhl/" target="_blank" rel="noopener noreferrer">INSTAGRAM ↗</a>
            <a href="https://www.linkedin.com/in/muhammad-farid-mohlasin-533a63321?utm_source=share_via&utm_content=profile&utm_medium=member_android"
              target="_blank" rel="noopener noreferrer">LINKEDIN ↗</a>
            <a href="https://wa.me/6287872534056" target="_blank" rel="noopener noreferrer">WHATSAPP ↗</a>
          </div>
          <p class="small-meta mono">BASED IN INDONESIA<br>AVAILABLE FOR COLLABORATION</p>
        </div>
        <div class="frame portrait reveal" data-label="PORTRAIT">
          <img src="assets/images/portrait.jpeg" alt="Portrait" loading="lazy"><label>Muhammad Farid Mohlasin</label>
        </div>
      </div>
      <div class="about-mark">ME</div>
    </section>
    <section class="tools section-pad" id="tools">
      <p class="kicker reveal">02 / TOOLS & EXPERTISE</p>
      <div class="tools-grid">
        <h2 class="reveal">TOOLS<br><em>I USE.</em></h2>
        <div class="tool-list reveal">
          <div class="tool-card"><img src="assets/images/logo.photoshop.png" alt="Adobe Photoshop logo"><span>ADOBE
              PHOTOSHOP</span></div>
          <div class="tool-card"><img src="assets/images/logo-lightroom.png" alt="Adobe Lightroom logo"><span>ADOBE
              LIGHTROOM</span></div>
          <div class="tool-card"><img src="assets/images/logo-illustrator.png" alt="Adobe Illustrator logo"><span>ADOBE
              ILLUSTRATOR</span></div>
          <div class="tool-card"><img src="assets/images/logo-indesign.png" alt="Adobe InDesign logo"><span>ADOBE
              INDESIGN</span></div>
          <div class="tool-card"><img src="assets/images/logo-figma.png" alt="Figma logo"><span>FIGMA</span>
          </div>
          <div class="tool-card"><img src="assets/images/logo-canva.jpg" alt="canva logo"><span>CANVA</span></div>
          <div class="tool-card"><img src="assets/images/logo-capcut.png" alt="CapCut logo"><span>CAPCUT</span></div>
          <div class="tool-card">
            <div class="tool-generic" aria-hidden="true">＋</div><span>OTHER CREATIVE TOOLS</span>
          </div>
        </div>
      </div><small class="mono">TOOLS & SOFTWARE USED IN MY CREATIVE PROCESS</small>
    </section>

    <section class="chapter" id="photography">
      <div class="chapter-mark">PHOTO</div>
      <div class="chapter-copy reveal">
        <p class="eyebrow">03 / VISUAL STORIES</p>
        <h2>PHOTO<br>GRAPHY<span>.</span></h2>
        <p class="body">Momen, perspektif, dan cerita yang ditangkap melalui lensa.</p>
      </div><small class="side mono">SELECTED PHOTOGRAPHS — 2026</small>
    </section>
    <section class="gallery section-pad">
      <div class="heading reveal">
        <div>
          <p class="eyebrow">03A / THE COLLECTION</p>
          <h2>PHOTOGRAPHY <em>ARCHIVE</em></h2>
        </div><small class="mono">01 — 06 / PHOTO SERIES</small>
      </div>
      <div class="photo-grid">
        <div class="frame tall reveal"><img src="assets/images/photo-01.jpg" alt="Photography 01"
            loading="lazy"><label>01 / 06</label></div>
        <div class="frame wide reveal"><img src="assets/images/photo-02.jpeg" alt="Photography 02"
            loading="lazy"><label>02 / 06</label></div>
        <div class="frame reveal"><img src="assets/images/photo-03.jpeg" alt="Photography 03" loading="lazy"><label>03 /
            06</label></div>
        <div class="frame reveal"><img src="assets/images/photo-04.jpeg" alt="Photography 04" loading="lazy"><label>04 /
            06</label></div>
        <div class="frame wide reveal"><img src="assets/images/photo-05.jpeg" alt="Photography 05"
            loading="lazy"><label>05 / 06</label></div>
        <div class="frame tall reveal"><img src="assets/images/photo-06.jpeg" alt="Photography 06"
            loading="lazy"><label>06 / 06</label></div>
      </div>
    </section>

    <section class="quote">
      <p class="quote-mark">“</p>
      <h2>EVERY FRAME<br>HAS A <em>STORY.</em></h2><small class="mono">A PERSONAL APPROACH TO VISUAL
        STORYTELLING</small>
    </section>

    <section class="chapter" id="graphic">
      <div class="chapter-mark">DESIGN</div>
      <div class="chapter-copy reveal">
        <p class="eyebrow">04 / VISUAL COMMUNICATION</p>
        <h2>GRAPHIC<br>DESIGN<span>.</span></h2>
        <p class="body">Eksplorasi bentuk, tipografi, warna, dan komposisi untuk menyampaikan pesan.</p>
      </div><small class="side mono">SELECTED DESIGN WORKS — 2026</small>
    </section>
    <section class="gallery section-pad">
      <div class="heading reveal">
        <div>
          <p class="eyebrow">04A / DESIGN COLLECTION</p>
          <h2>DESIGN <em>ARCHIVE</em></h2>
        </div><small class="mono">01 — 06 / DESIGN SERIES</small>
      </div>
      <div class="design-grid">
        <div class="frame design-tall reveal"><img src="assets/images/design-01.png" alt="Design 01"
            loading="lazy"><label>01 / 06</label></div>
        <div class="frame reveal"><img src="assets/images/design-02.png" alt="Design 02" loading="lazy"><label>02 /
            06</label></div>
        <div class="frame reveal"><img src="assets/images/design-03.png" alt="Design 03" loading="lazy"><label>03 /
            06</label></div>
        <div class="frame design-wide reveal"><img src="assets/images/design-04.jpg" alt="Design 04"
            loading="lazy"><label>04 / 06</label></div>
        <div class="frame reveal"><img src="assets/images/design-05.jpg" alt="Design 05" loading="lazy"><label>05 /
            06</label></div>
        <div class="frame reveal"><img src="assets/images/design-06.jpg" alt="Design 06" loading="lazy"><label>06 /
            06</label></div>
      </div>
    </section>

    <section class="projects section-pad" id="projects">
      <div class="heading reveal">
        <div>
          <p class="eyebrow">05 / SELECTED WORKS</p>
          <h2>FEATURED <em>PROJECTS</em></h2>
        </div><small class="mono">A FEW THINGS I'VE MADE</small>
      </div>
      <div class="project-list">
        <article class="project reveal"><span class="mono">01</span>
          <div>
            <h3>Kinetic Hydration Intelligent Delivery Robot</h3>
            <p>Robot yang dirancang untuk memberikan hidrasi secara cerdas dan efisien. dalam projek ini saya sebagai
              software engineer.</p>
          </div>
          <div class="frame thumb"><img src="assets/project-01.jpeg" alt="Project One" loading="lazy"></div>
          <b>↗</b>
        </article>
        <article class="project reveal"><span class="mono">02</span>
          <div>
            <h3>Aplikasi Kayu Pro</h3>
            <p>Aplikasi yang dirancang khusus guna memenuhi kebutuhan manajemen Produksi Pabrik Kayu. dalam projek ini
              saya sebagai UI/UX Designer.</p>
          </div>
          <div class="frame thumb"><img src="assets/project-02.png" alt="Project Two" loading="lazy"></div>
          <b>↗</b>
        </article>
        <article class="project reveal"><span class="mono">03</span>
          <div>
            <h3>Smart Trafficlight</h3>
            <p>Sistem pencahayan lampu lalu lintas Otomatis yang disesuaiakn dari padatnya kendaraan. dalam projek ini
              saya bertanggung jawab dalam pemahaman konsep desain dan wairing</p>
          </div>
          <div class="frame thumb"><img src="assets/project-03.jpeg" alt="Project Three" loading="lazy"></div>
          <b>↗</b>
        </article>
      </div>
    </section>

    <section class="contact section-pad" id="contact">
      <div class="contact-mark">HELLO</div>
      <p class="kicker reveal">06 / GET IN TOUCH</p>
      <div class="contact-layout">
        <div class="contact-copy reveal">
          <p class="eyebrow">HAVE A PROJECT IN MIND?</p>
          <h2>LET'S<br>WORK <em>TOGETHER.</em></h2>
          <p class="body">Kirim pesan melalui formulir ini.</p>
          <a href="mailto:yourmail@example.com">FARID.MUHLASSIN98@GMAIL.COM ↗</a>
        </div>
        <form class="contact-form reveal" action="send.php" method="post" autocomplete="on">
          <?php if ($success): ?>
            <div class="notice success" role="status">Pesan berhasil disimpan. Terima kasih!</div><?php endif; ?>
          <?php if ($error): ?>
            <div class="notice error" role="alert">Pesan gagal dikirim. Periksa input dan coba lagi.</div><?php endif; ?>
          <input type="hidden" name="csrf" value="<?= htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') ?>">
          <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
          <label>NAMA<input name="name" maxlength="100" required placeholder="Nama lengkap"></label>
          <label>EMAIL<input type="email" name="email" maxlength="190" required placeholder="nama@email.com"></label>
          <label>SUBJEK<input name="subject" maxlength="150" required placeholder="Tujuan pesan"></label>
          <label>PESAN<textarea name="message" rows="5" maxlength="5000" required
              placeholder="Tuliskan pesan Anda..."></textarea></label>
          <button class="button" type="submit">KIRIM PESAN <span>↗</span></button>
        </form>
      </div>
      <footer class="mono"><span>© 2026 — Muhammad Farid Mohlasin</span><span>CREATED WITH CURIOSITY.</span><a
          href="#home">BACK TO TOP ↑</a></footer>
    </section>
  </main>
  <script src="script.js"></script>
</body>

</html>