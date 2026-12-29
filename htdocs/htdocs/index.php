<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#21172f">
  <title>My Photobooth — Capture the Moment</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css?v=20261126fix1">
</head>
<body>
  <header class="topbar">
    <a class="brand" href="#" aria-label="My Photobooth">
      <span class="brand-mark">✳</span><span>memento<span class="brand-dot">.</span></span>
    </a>
    <span class="topbar-note"><span class="live-dot"></span> YOUR PERSONAL PHOTO STUDIO</span>
  </header>

  <main class="app-shell">
    <section class="intro">
      <p class="eyebrow">MAKE IT A MOMENT</p>
      <h1>Little moments,<br><em>lasting memories.</em></h1>
      <p class="intro-copy">Atur sesi foto, pilih gaya favorit, lalu simpan photostrip-mu.</p>
    </section>

    <section id="studioPage" class="studio-grid">
      <div class="studio-main">
        <div class="section-heading">
          <div><span class="step-label">01 / STUDIO</span><h2>Siap berpose?</h2></div>
          <span class="camera-status"><span class="live-dot"></span> CAMERA STUDIO</span>
        </div>

        <div class="camera-card">
          <div class="camera-frame">
            <video id="video" autoplay playsinline></video>
            <canvas id="canvas" hidden></canvas>
            <div id="camera-message" class="camera-message">Menghubungkan kamera...</div>
            <div id="countdownOverlay" class="countdown-overlay" hidden>
              <span class="countdown-caption">GET READY</span>
              <strong id="countdownNumber">3</strong>
              <span id="shotProgress">SHOT 1 / 4</span>
            </div>
            <div class="frame-corner corner-tl"></div><div class="frame-corner corner-tr"></div>
            <div class="frame-corner corner-bl"></div><div class="frame-corner corner-br"></div>
          </div>
          <div class="camera-footer">
            <span id="status" class="status">Kamera sedang disiapkan...</span>
            <span class="camera-hint">● LIVE PREVIEW</span>
          </div>
        </div>

        <div class="settings-card">
          <div class="settings-title"><div><span class="step-label">02 / PENGATURAN</span><h3>Atur sesi fotomu</h3></div><span class="settings-icon">⚙</span></div>
          <div class="setting-grid">
            <div class="setting-group">
              <label for="photoCount">JUMLAH FOTO</label>
              <div class="choice-row" id="photoCountChoices">
                <button type="button" class="choice" data-count="2">2 <small>FOTO</small></button>
                <button type="button" class="choice active" data-count="4">4 <small>FOTO</small></button>
                <button type="button" class="choice" data-count="6">6 <small>FOTO</small></button>
              </div>
              <p class="setting-help">Foto diambil otomatis secara berurutan.</p>
            </div>
            <div class="setting-group">
              <label for="countdownSelect">HITUNGAN MUNDUR</label>
              <select id="countdownSelect" class="select-control">
                <option value="3">3 detik</option>
                <option value="5" selected>5 detik</option>
                <option value="10">10 detik</option>
              </select>
              <p class="setting-help">Jeda sebelum setiap jepretan.</p>
            </div>
          </div>
          <div class="action-row">
            <button id="captureButton" class="button button-primary" type="button" disabled><span>✦</span> Mulai Sesi Foto</button>
            <button id="retakeButton" class="button button-ghost" type="button" hidden>↺ Ulangi Sesi</button>
          </div>
        </div>

        <section id="editorCard" class="editor-card" hidden>
          <div class="section-heading editor-heading">
            <div><span class="step-label">03 / CREATIVE ROOM</span><h2>Sentuhan akhirmu.</h2></div>
            <span class="edit-tag">PHOTO EDITOR</span>
          </div>
          <div class="editor-layout">
            <div class="preview-wrap">
              <img id="stripPreview" alt="Pratinjau photostrip">
              <span id="previewCount" class="preview-count">4 FRAMES</span>
            </div>
            <div class="edit-controls">
              <label class="control-label">FILTER FAVORIT</label>
              <div class="filter-grid">
                <button type="button" class="filter-choice active" data-filter="none"><span class="filter-swatch swatch-original"></span>Original</button>
                <button type="button" class="filter-choice" data-filter="mono"><span class="filter-swatch swatch-mono"></span>Mono</button>
                <button type="button" class="filter-choice" data-filter="warm"><span class="filter-swatch swatch-warm"></span>Warm</button>
                <button type="button" class="filter-choice" data-filter="dream"><span class="filter-swatch swatch-dream"></span>Dream</button>
                <button type="button" class="filter-choice" data-filter="vivid"><span class="filter-swatch swatch-vivid"></span>Vivid</button>
              </div>
              <div class="slider-control"><div><label for="brightness">Kecerahan</label><output id="brightnessValue">100%</output></div><input id="brightness" type="range" min="70" max="130" value="100"></div>
              <div class="slider-control"><div><label for="contrast">Kontras</label><output id="contrastValue">100%</output></div><input id="contrast" type="range" min="70" max="140" value="100"></div>
              <div class="slider-control"><div><label for="saturation">Saturasi</label><output id="saturationValue">100%</output></div><input id="saturation" type="range" min="0" max="160" value="100"></div>
              <div class="editor-actions">
                <button id="resetEditButton" class="button button-ghost" type="button">Reset edit</button>
                <button id="saveButton" class="button button-primary" type="button">Lanjut simpan <span>→</span></button>
              </div>
            </div>
          </div>
        </section>
      </div>

      <aside class="side-panel">
        <div class="side-card strip-info">
          <span class="step-label">YOUR PHOTO STRIP</span>
          <div class="mini-strip" id="miniStrip">
            <div class="mini-frame">✳</div><div class="mini-frame">✳</div><div class="mini-frame">✳</div><div class="mini-frame">✳</div>
          </div>
          <h3>Make it yours.</h3>
          <p>Pilih jumlah jepretan dan biarkan kamera menangkap setiap ekspresi.</p>
          <div class="side-divider"></div>
          <div class="feature-line"><span>01</span><p>Auto capture berurutan</p></div>
          <div class="feature-line"><span>02</span><p>Filter & penyesuaian foto</p></div>
          <div class="feature-line"><span>03</span><p>Photostrip siap dikirim</p></div>
        </div>
        <div class="side-card gallery-card">
          <div class="gallery-heading"><div><span class="step-label">MEMORY WALL</span><h3>Galeri terbaru</h3></div><span>✧</span></div>
          <div id="gallery" class="gallery"><p class="empty-gallery">Memuat galeri...</p></div>
        </div>
      </aside>
    </section>

    <section id="emailPage" class="email-page" hidden>
      <button id="backToEditor" class="back-link" type="button">← Kembali ke editor</button>
      <div class="email-card">
        <div class="email-art"><div class="email-art-top">MEMENTO PHOTOBOOTH</div><img id="emailPreview" alt="Photostrip yang akan dikirim"><div class="email-art-bottom">A LITTLE MEMORY FOR YOU ✳</div></div>
        <div class="email-content">
          <span class="step-label">04 / SAVE YOUR MEMORY</span>
          <h2>Ke mana<br><em>kami kirim?</em></h2>
          <p>Masukkan email aktif. Tautan photostrip-mu akan dikirim setelah foto berhasil disimpan.</p>
          <form id="emailForm" class="email-form">
            <label for="recipientEmail">ALAMAT EMAIL</label>
            <input type="email" id="recipientEmail" name="recipient_email" placeholder="nama@email.com" autocomplete="email" required>
            <p id="emailError" class="email-error" role="alert"></p>
            <button id="confirmSaveButton" class="button button-primary submit-button" type="submit">Simpan & kirim foto <span>→</span></button>
          </form>
          <p class="privacy-note">♧ Email hanya digunakan untuk mengirim tautan foto.</p>
        </div>
      </div>
    </section>

    <section id="successPage" class="success-page" hidden>
      <div class="success-card"><div class="success-icon">✓</div><span class="step-label">MEMORY SAVED</span><h2>It’s a wrap!</h2><p id="successMessage">Photostrip berhasil disimpan.</p><button id="newSessionButton" class="button button-primary" type="button">Buat sesi foto baru <span>↗</span></button></div>
    </section>
  </main>

  <footer class="site-footer"><span>memento<span class="brand-dot">.</span></span><p>Capture the now. Keep it forever.</p><small>© 2026 MY PHOTOBOOTH</small></footer>
  <script src="script.js?v=20261126fix1"></script>
</body>
</html>