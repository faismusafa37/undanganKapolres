<?php
include 'config.php';

// Ambil parameter untuk pesan sukses/error
$success = isset($_GET['success']) ? $_GET['success'] : 0;
$error = isset($_GET['error']) ? $_GET['error'] : 0;

// Query untuk mengambil data messages dengan sorting terbaru
$query = "SELECT * FROM messages ORDER BY created_at DESC";
$data = mysqli_query($conn, $query);

// Debug: cek apakah query berhasil
if (!$data) {
    die("Query error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Undangan Pisah Sambut Kapolres Metropolitan Jakarta Selatan</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="mobile-web-app-capable" content="yes">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
  <style>
    /* Additional styles for messages slider */
    .messages-slider-container {
      width: 100%;
      overflow: hidden;
      position: relative;
      margin: 30px 0;
      padding: 0 5px;
    }
    
    .messages-slider-wrapper {
      display: flex;
      transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
      width: 100%;
    }
    
    .messages-slide {
      flex: 0 0 100%;
      max-width: 100%;
      padding: 10px 5px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      min-height: 300px;
    }
    
    /* Message card styles for slider */
    .messages-slide .message-card {
      background: rgba(255, 255, 255, 0.05);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(212, 175, 55, 0.2);
      border-radius: 16px;
      padding: 25px;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .messages-slide .message-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 5px;
      height: 100%;
      background: linear-gradient(to bottom, var(--gold), var(--gold-light));
      border-radius: 5px 0 0 5px;
    }
    
    .messages-slide .message-card:hover {
      transform: translateY(-5px);
      background: rgba(212, 175, 55, 0.08);
      border-color: var(--gold);
      box-shadow: 0 12px 35px rgba(212, 175, 55, 0.2);
    }
    
    /* Message header */
    .message-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 22px;
      flex-wrap: wrap;
      gap: 15px;
      padding-bottom: 18px;
      border-bottom: 1px solid rgba(212, 175, 55, 0.15);
    }
    
    .message-user {
      display: flex;
      align-items: center;
      gap: 16px;
    }
    
    .message-avatar {
      width: 54px;
      height: 54px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--gold), var(--gold-light));
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--navy);
      font-weight: 800;
      font-size: 20px;
      flex-shrink: 0;
      box-shadow: 0 6px 15px rgba(212, 175, 55, 0.3);
      border: 2px solid rgba(255, 255, 255, 0.1);
    }
    
    .message-name {
      font-weight: 700;
      font-size: 19px;
      color: var(--white);
      line-height: 1.3;
      margin-bottom: 4px;
    }
    
    .message-badge {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 10px 24px;
      border-radius: 30px;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      border: 2px solid transparent;
      position: relative;
      overflow: hidden;
      min-width: 120px;
      justify-content: center;
    }
    
    .badge-hadir {
      background: rgba(16, 185, 129, 0.15);
      color: var(--success);
      border-color: rgba(16, 185, 129, 0.3);
      box-shadow: 0 4px 15px rgba(16, 185, 129, 0.2);
    }
    
    .badge-tidak {
      background: rgba(245, 158, 11, 0.15);
      color: var(--warning);
      border-color: rgba(245, 158, 11, 0.3);
      box-shadow: 0 4px 15px rgba(245, 158, 11, 0.2);
    }
    
    .message-badge i {
      font-size: 18px;
    }
    
    /* Message body */
    .message-body {
      margin: 25px 0;
      position: relative;
      min-height: 60px;
    }
    
    .message-text-box {
      display: flex !important;
      min-height: 80px;
      background: rgba(255, 255, 255, 0.08);
      border: 2px solid rgba(212, 175, 55, 0.3);
      border-radius: 14px;
      padding: 25px 30px;
      align-items: flex-start;
    }
    
    .message-text {
      display: block !important;
      color: #e5e7eb !important;
      font-size: 17px !important;
      line-height: 1.9 !important;
      visibility: visible !important;
      opacity: 1 !important;
      flex: 1;
      white-space: pre-wrap;
      word-wrap: break-word;
      font-family: 'Inter', sans-serif !important;
    }
    
    .quote-icon {
      color: rgba(212, 175, 55, 0.4);
      font-size: 28px;
      margin-right: 15px;
      margin-top: 5px;
    }
    
    .empty-message {
      display: flex !important;
      justify-content: center;
      align-items: center;
      min-height: 70px;
      background: rgba(255, 255, 255, 0.03);
      border: 2px dashed rgba(212, 175, 55, 0.2);
      border-radius: 14px;
      padding: 25px 30px;
      gap: 10px;
    }
    
    .empty-message i {
      color: rgba(212, 175, 55, 0.3);
      font-size: 24px;
    }
    
    .empty-message span {
      color: #9ca3af;
      font-size: 15px;
      font-style: italic;
    }
    
    /* Message footer */
    .message-footer {
      display: flex;
      align-items: center;
      gap: 10px;
      margin-top: 25px;
      padding-top: 20px;
      border-top: 1px solid rgba(212, 175, 55, 0.15);
      color: var(--gray-300);
      font-size: 14px;
      font-weight: 500;
    }
    
    .message-footer i {
      font-size: 14px;
      opacity: 0.8;
    }
    
    /* Slider controls */
    .messages-slider-controls {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 20px;
      margin-top: 25px;
    }
    
    .messages-slider-btn {
      background: rgba(212, 175, 55, 0.1);
      border: 1px solid rgba(212, 175, 55, 0.3);
      color: var(--gold);
      width: 44px;
      height: 44px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      font-size: 18px;
    }
    
    .messages-slider-btn:hover {
      background: var(--gold);
      color: var(--navy);
      transform: scale(1.1);
    }
    
    .messages-slider-dots {
      display: flex;
      gap: 10px;
    }
    
    .messages-slider-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: rgba(212, 175, 55, 0.3);
      cursor: pointer;
      transition: all 0.3s ease;
    }
    
    .messages-slider-dot.active {
      background: var(--gold);
      transform: scale(1.2);
    }
    
    /* No messages */
    .no-messages {
      text-align: center;
      padding: 70px 50px;
      background: rgba(255, 255, 255, 0.03);
      border-radius: 20px;
      border: 2px dashed rgba(212, 175, 55, 0.3);
      margin: 20px 0;
    }
    
    .no-messages i {
      font-size: 70px;
      color: var(--gold);
      margin-bottom: 30px;
      opacity: 0.4;
    }
    
    .no-messages h3 {
      font-size: 22px;
      color: var(--white);
      font-weight: 700;
      margin-bottom: 15px;
    }
    
    .no-messages p {
      font-size: 16px;
      color: var(--gray-300);
      max-width: 450px;
      margin: 0 auto;
      line-height: 1.8;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .messages-slide {
        gap: 15px;
        padding: 10px 2px;
      }
      
      .messages-slide .message-card {
        padding: 20px;
      }
      
      .message-avatar {
        width: 44px;
        height: 44px;
        font-size: 18px;
      }
      
      .message-name {
        font-size: 17px;
      }
      
      .message-badge {
        padding: 8px 16px;
        min-width: 100px;
        font-size: 13px;
      }
      
      .message-text-box {
        padding: 20px;
        min-height: 70px;
      }
      
      .message-text {
        font-size: 16px !important;
        line-height: 1.7 !important;
      }
      
      .quote-icon {
        font-size: 24px;
        margin-right: 12px;
      }
      
      .messages-slider-btn {
        width: 40px;
        height: 40px;
        font-size: 16px;
      }
      
      .messages-slider-dot {
        width: 8px;
        height: 8px;
      }
    }
    
    @media (max-width: 576px) {
      .messages-slide .message-card {
        padding: 18px;
      }
      
      .message-header {
        flex-direction: column;
        align-items: stretch;
      }
      
      .message-badge {
        align-self: flex-start;
      }
      
      .message-text-box {
        padding: 18px;
        min-height: 60px;
      }
      
      .message-text {
        font-size: 15px !important;
        line-height: 1.6 !important;
      }
      
      .messages-slider-controls {
        gap: 15px;
      }
      
      .messages-slider-btn {
        width: 36px;
        height: 36px;
        font-size: 14px;
      }
      
      .messages-slider-dot {
        width: 8px;
        height: 8px;
      }
    }
    
    /* Loading animation for slider */
    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(-40px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }
    
    .message-card.new-message {
      animation: slideIn 0.7s cubic-bezier(0.4, 0, 0.2, 1);
    }
  </style>
</head>
<body>

<div class="slider">

  <!-- HALAMAN 1 - HERO -->
  <section class="slide hero">
    <div class="animate-fade">
      <h3>YOU ARE INVITED</h3>
      <h1>ACARA PISAH SAMBUT<br>KAPOLRES METROPOLITAN<br>JAKARTA SELATAN</h1>
      <p>
        <strong>Brigjen Pol. Nicolas Ary Lilipaly S.I.K., M.H., M.Si.</strong><br>
        <span style="color: var(--gold); margin: 10px 0; display: inline-block;">kepada</span><br>
        <strong>Kombes Pol. I Putu Yuni Setiawan, S.I.K., M.H.</strong>
      </p>

      <h2 class="save-date">SAVE THE DATE</h2>
      <strong>Selasa, 6 Januari 2026</strong>
      
      <div id="countdown">
        <div class="countdown-item">
          <div class="countdown-value" id="days">00</div>
          <div class="countdown-label">Hari</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-value" id="hours">00</div>
          <div class="countdown-label">Jam</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-value" id="minutes">00</div>
          <div class="countdown-label">Menit</div>
        </div>
        <div class="countdown-item">
          <div class="countdown-value" id="seconds">00</div>
          <div class="countdown-label">Detik</div>
        </div>
      </div>
    </div>
  </section>

  <!-- HALAMAN 2 -->
  <section class="slide">
    <h1>KEPADA YTH.</h1>
    <p class="text">
      Dengan segala kerendahan hati dan hormat, kami mengundang Bapak/Ibu/Saudara/i
      untuk menghadiri acara
    </p>

    <img src="https://images.unsplash.com/photo-1517457373958-b7bdd4587205?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Acara Polisi" loading="lazy">

    <h2>PISAH SAMBUT<br>KAPOLRES METROPOLITAN<br>JAKARTA SELATAN</h2>

    <p class="text">
      Kami sangat berharap Bapak/Ibu/Saudara/i dapat berkenan hadir untuk memberikan doa dan dukungan
      dalam acara peralihan tongkat estafet kepemimpinan ini.
    </p>
  </section>

  <!-- HALAMAN 3 - DETAIL ACARA -->
  <section class="slide">
    <h1>INFORMASI ACARA</h1>
    
    <div class="detail-item" style="min-height: 110px;">
      <strong>Hari & Tanggal:</strong>
      <span style="display: block !important; color: #ffffff !important; font-size: 22px !important; font-weight: 600 !important; margin-top: 8px !important; line-height: 1.5 !important;">
        Selasa, 6 Januari 2026
      </span>
    </div>
    
    <div class="detail-item" style="min-height: 110px;">
      <strong>Pukul:</strong>
      <span style="display: block !important; color: #ffffff !important; font-size: 22px !important; font-weight: 600 !important; margin-top: 8px !important; line-height: 1.5 !important;">
        19.30 WIB
      </span>
    </div>
    
    <div class="detail-item" style="min-height: 130px;">
      <strong>Tempat:</strong>
      <span style="display: block !important; color: #ffffff !important; font-size: 22px !important; font-weight: 600 !important; margin-top: 8px !important; line-height: 1.7 !important;">
        Gedung The Tribrata Dharmawangsa<br>
        Kebayoran Baru, Jakarta Selatan
      </span>
    </div>

    <iframe
      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.170135899593!2d106.79843231529476!3d-6.243227295483936!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f14a9b0a5c1f%3A0x1c0d7c6a8d7f8d9e!2sThe%20Tribrata%20Dharmawangsa!5e0!3m2!1sid!2sid!4v1641234567890!5m2!1sid!2sid"
      loading="lazy"></iframe>

    <div class="dresscode">
      <i class="fas fa-tshirt"></i> Dresscode: Batik Lengan Panjang
    </div>
    
    <div class="warning">
      <i class="fas fa-clock"></i> Dimohon kehadirannya 15 menit sebelum acara dimulai
    </div>
  </section>

  <!-- HALAMAN 4 - AGENDA -->
  <section class="slide">
    <h1>SUSUNAN ACARA</h1>
    <ul class="agenda">
      <li><span>1</span> Pembukaan</li>
      <li><span>2</span> Pembacaan</li>
      <li><span>3</span> Makan Malam</li>
      <li><span>4</span> Pemutaran video selayang pandang Pejabat lama</li>
      <li><span>5</span> Sambutan Brigjen Pol. Nicolas Ary Lilipaly S.I.K., M.H., M.Si.</li>
      <li><span>6</span> Penyerahan cinderamata</li>
      <li><span>7</span> Pemutaran Video selayang pandang Pejabat Baru</li>
      <li><span>8</span> Sambutan Kapolres Metropolitan Jakarta Selatan</li>
      <li><span>9</span> Foto Bersama</li>
      <li><span>10</span> Hiburan</li>
      <li><span>11</span> Penutupan</li>
    </ul>
  </section>

  <!-- HALAMAN 5 - KONFIRMASI -->
  <section class="slide">
    <h1>KONFIRMASI KEHADIRAN</h1>
    <p class="text">Mohon konfirmasi kehadiran Bapak/Ibu/Saudara/i melalui form di bawah ini:</p>

    <form action="save_message.php" method="POST" id="confirmationForm">
      <input type="text" name="nama" placeholder="Nama Lengkap" required maxlength="100">
      
      <select name="kehadiran" required>
        <option value="">-- Pilih Kehadiran --</option>
        <option value="Hadir">Hadir</option>
        <option value="Tidak Hadir">Tidak Hadir</option>
      </select>
      
      <textarea name="pesan" placeholder="Pesan atau Doa (Opsional)" rows="4" maxlength="500"></textarea>
      
      <button type="submit" id="submitBtn">
        <i class="fas fa-paper-plane"></i> Kirim Konfirmasi
      </button>
    </form>

    <div class="messages-container">
      <div class="messages-header">
        <h2>UCAPAN DARI TAMU UNDANGAN</h2>
        <span class="messages-count" id="messageCount">
          <?php 
          $count_query = "SELECT COUNT(*) as total FROM messages";
          $count_result = mysqli_query($conn, $count_query);
          $count_data = mysqli_fetch_assoc($count_result);
          echo $count_data['total'] . ' Pesan';
          ?>
        </span>
      </div>
      
      <?php
      // Query data dari database
      $query = "SELECT * FROM messages ORDER BY created_at DESC";
      $result = mysqli_query($conn, $query);
      $count = mysqli_num_rows($result);
      
      if ($count > 0):
        // Kelompokkan pesan menjadi slide (5 pesan per slide)
        $messages_per_slide = 5;
        $slides = [];
        $current_slide = [];
        
        while($row = mysqli_fetch_assoc($result)):
          $current_slide[] = $row;
          
          if (count($current_slide) >= $messages_per_slide) {
            $slides[] = $current_slide;
            $current_slide = [];
          }
        endwhile;
        
        // Tambahkan sisa pesan jika ada
        if (!empty($current_slide)) {
          $slides[] = $current_slide;
        }
        
        $total_slides = count($slides);
      ?>
      
      <div class="messages-slider-container" id="messagesSlider">
        <div class="messages-slider-wrapper" id="messagesSliderWrapper">
          <?php foreach ($slides as $slide_index => $slide_messages): ?>
          <div class="messages-slide" data-slide="<?php echo $slide_index; ?>">
            <?php foreach ($slide_messages as $row): ?>
              <?php
                // Get initials
                $name_parts = explode(' ', $row['nama']);
                $initials = '';
                for ($i = 0; $i < min(2, count($name_parts)); $i++) {
                  $initials .= strtoupper(substr($name_parts[$i], 0, 1));
                }
                if (empty($initials)) {
                  $initials = strtoupper(substr($row['nama'], 0, 1));
                }
              ?>
              <div class="message-card">
                <!-- Header dengan Nama & Status -->
                <div class="message-header">
                  <div class="message-user">
                    <div class="message-avatar"><?php echo $initials; ?></div>
                    <div class="message-name"><?php echo htmlspecialchars($row['nama']); ?></div>
                  </div>
                  <div class="message-badge <?php echo strtolower($row['kehadiran']) === 'hadir' ? 'badge-hadir' : 'badge-tidak'; ?>">
                    <i class="fas <?php echo strtolower($row['kehadiran']) === 'hadir' ? 'fa-check-circle' : 'fa-times-circle'; ?>"></i>
                    <?php echo htmlspecialchars($row['kehadiran']); ?>
                  </div>
                </div>
                
                <!-- Isi Pesan -->
                <div class="message-body">
                  <?php if (!empty($row['pesan']) && trim($row['pesan']) != ''): ?>
                    <div class="message-text-box">
                      <i class="fas fa-quote-left quote-icon"></i>
                      <div class="message-text">
                        <?php echo nl2br(htmlspecialchars($row['pesan'])); ?>
                      </div>
                    </div>
                  <?php else: ?>
                    <div class="message-text-box empty-message">
                      <i class="fas fa-comment-slash"></i>
                      <span>Tanpa pesan tambahan</span>
                    </div>
                  <?php endif; ?>
                </div>
                
                <!-- Footer dengan Waktu -->
                <div class="message-footer">
                  <i class="far fa-clock"></i>
                  <span><?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?> WIB</span>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
          <?php endforeach; ?>
        </div>
        
        <!-- Navigation Controls (hanya muncul jika lebih dari 1 slide) -->
        <?php if ($total_slides > 1): ?>
        <div class="messages-slider-controls">
          <button class="messages-slider-btn prev-slide" onclick="prevMessageSlide()" aria-label="Slide sebelumnya">
            <i class="fas fa-chevron-left"></i>
          </button>
          
          <div class="messages-slider-dots" id="sliderDots">
            <?php for ($i = 0; $i < $total_slides; $i++): ?>
              <div class="messages-slider-dot <?php echo $i === 0 ? 'active' : ''; ?>" 
                   onclick="goToMessageSlide(<?php echo $i; ?>)" 
                   aria-label="Pergi ke slide <?php echo $i + 1; ?>"></div>
            <?php endfor; ?>
          </div>
          
          <button class="messages-slider-btn next-slide" onclick="nextMessageSlide()" aria-label="Slide berikutnya">
            <i class="fas fa-chevron-right"></i>
          </button>
        </div>
        <?php endif; ?>
      </div>
      
      <?php else: ?>
        <div class="no-messages">
          <i class="far fa-comment-dots"></i>
          <h3>Belum Ada Pesan</h3>
          <p>Jadilah yang pertama mengirimkan ucapan dan doa untuk acara ini.</p>
        </div>
      <?php endif; ?>
    </div>
    
    <!-- Auto refresh button -->
    <div style="text-align: center; margin-top: 30px;">
      <button onclick="refreshMessages()" id="refreshBtn">
        <i class="fas fa-sync-alt"></i>
        <span>Refresh Pesan</span>
      </button>
    </div>
  </section>

</div>

<!-- Floating Navigation -->
<div class="floating-nav">
  <div class="floating-btn" onclick="previousSlide()" title="Previous" aria-label="Slide sebelumnya">
    <i class="fas fa-chevron-left"></i>
  </div>
  <div class="floating-btn" onclick="nextSlide()" title="Next" aria-label="Slide berikutnya">
    <i class="fas fa-chevron-right"></i>
  </div>
</div>

<script src="assets/js/script.js"></script>
</body>
</html>