<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>KEHIDUPAN</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="https://fonts.googleapis.com/css?family=Poppins|Raleway:400,600|Righteous&display=swap" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f0f0f0;
      margin: 0;
      padding: 0;
    }

    h3 {
      text-align: center;
      margin: 20px 0;
      font-size: 24px;
      color: #2801b9;
    }

    .about_img-box {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      overflow: hidden;
      margin: 0 auto;
    }

    .audio-icon {
      width: 30px;
      height: 30px;
      cursor: pointer;
      transition: transform 0.3s;
    }

    .audio-icon:hover {
      transform: scale(1.2);
    }

    .title-right {
      margin-left: 26px;
      font-size: 24px;
      font-weight: bold;
      color: #333;
    }

    .about_img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }

    .about_img-box:hover img {
      transform: scale(1.2);
    }

    .card_detail-ox h4 {
      font-weight: bold;
    }

    .about_section h2 {
      font-weight: 500;
    }

    .card_detail-ox h4,
    .card_detail-ox p {
      color: black;
    }

    .about_card-container {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
    }

    .navbar-nav {
      display: flex;
      align-items: center;
    }

    .navbar-nav li.nav-item {
      margin-right: 15px;
    }

    .navbar-nav li.nav-item:last-child {
      margin-right: 0;
      padding-right: 10px;
    }

    .navbar-nav li.nav-item a.nav-link {
      color: #fff;
      font-size: 16px;
      text-transform: uppercase;
      font-weight: bold;
      text-decoration: none;
      transition: all 0.3s ease;
      padding: 10px 15px;
      border: 2px solid #2801b9;
      border-radius: 20px;
      background-color: #2801b9;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .navbar-nav li.nav-item a.nav-link:hover {
      color: #fff;
      background-color: #f39c12;
      border-color: #f39c12;
      transform: scale(1.05);
    }

    @media (max-width: 768px) {
      .navbar-nav {
        flex-direction: column;
        align-items: flex-start;
      }

      .navbar-nav li.nav-item {
        margin-right: 0;
        margin-bottom: 10px;
      }

      .navbar-nav li.nav-item:last-child {
        margin-bottom: 0;
        padding-right: 0;
      }

      .navbar-nav li.nav-item a.nav-link {
        font-size: 14px;
        padding: 10px;
        width: 100%;
        text-align: center;
      }
    }

    .custom_menu {
      position: fixed;
      width: 250px;
      left: 5px;
      top: 50%;
      transform: translateY(-50%);
      z-index: 999;
      background-color: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .custom_menu ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .custom_menu li {
      margin-bottom: 10px;
      display: flex;
      align-items: center;
    }

    .custom_menu a {
      text-decoration: none;
      color: #000;
      font-weight: bold;
      font-size: 14px;
      transition: color 0.3s, background-color 0.3s, padding-left 0.3s;
      display: block;
      padding: 10px;
      border-radius: 5px;
    }

    .custom_menu a:hover {
      color: #fff;
      background-color: #007BFF;
      padding-left: 20px;
    }

    .custom_menu li::before {
      content: '\25BA';
      color: #007BFF;
      margin-right: 10px;
      transition: transform 0.3s;
    }

    .custom_menu a:hover li::before {
      transform: translateX(5px);
    }

    .content_container {
      position: relative;
      width: 80%;
      margin: 30px auto;
      background-color: #fff;
      padding: 50px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      display: none;
      max-height: 100%;
      overflow-y: auto;
      text-align: justify;
    }

    .content_container.active {
      display: block;
    }

    .content_container h3 {
      margin-top: 0;
      font-size: 24px;
      font-weight: bold;
      color: #2801b9;
      text-align: center;
    }

    .content_container p {
      font-size: 20px;
      color: #444;
      line-height: 1.5;
      text-align: justify;
    }

    .text-center {
      text-align: center;
    }

    .text-left {
      text-align: left;
    }

    .text-right {
      text-align: right;
    }

    .font-bold {
      font-weight: bold;
    }

    .font-normal {
      font-weight: normal;
    }

    .font-light {
      font-weight: 300;
    }

    .font-small {
      font-size: 14px;
    }

    .font-medium {
      font-size: 16px;
    }

    .font-large {
      font-size: 18px;
    }

    .font-xlarge {
      font-size: 24px;
    }

    h4 {
      background: #333;
      color: #fff;
      padding: 10px 15px;
      text-align: center;
      border-radius: 5px;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th,
    td {
      border: 1px solid #ddd;
      padding: 12px;
      text-align: center;
    }

    th {
      background-color: #4CAF50;
      color: white;
      font-weight: bold;
    }

    tr:nth-child(even) {
      background-color: #f2f2f2;
    }

    tr:hover {
      background-color: #ddd;
    }

    .print-btn-container {
      text-align: center;
      margin-top: 20px;
    }
    .audio-icon {
      width: 40px;
      height: 40px;
      cursor: pointer;
      transition: transform 0.3s;
    }

    /* Efek hover untuk ikon suara */
    .audio-icon:hover {
      transform: scale(1.2);
    }

    /* Animasi untuk ikon suara */
    .audio-icon img {
      animation: pulseAnimation 1s infinite alternate;
    }

    @keyframes pulseAnimation {
      0% {
        transform: scale(1);
      }
      100% {
        transform: scale(1.1);
      }
    }
    .icon-text {
  font-size: 16px;
  margin-left: 5px; /* Atur jarak antara ikon dan teks */
}

  </style>
</head>
<body>
  <div class="hero_area">
    <header class="header_section">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="index.html">
            <span class="title-right">MARHORI-HORI DINDING</span>
          </a>
          <div class="navbar-collapse">
            <div class="d-none d-lg-flex ml-auto flex-column flex-lg-row align-items-center mt-3">
              <ul class="navbar-nav mr-5">
                <li class="nav-item">
                  <a class="nav-link" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="tentang.php">Tentang</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="pernikahan.php">Pernikahan</a>
                </li>
              </ul>
            </div>
          </div>
          <span class="s-1"></span>
          <span class="s-2"></span>
          <span class="s-3"></span>
        </nav>
      </div>
    </header>
  </div>

  <div class="content_container active">
    <h3>Marhori-Hori Dinding</h3>
    <p>Marhori-hori dinding sering juga disebut marbona ni siala atau marbalik balik dinding dan belakangan sering dikatakan berkenalan dengan calon besan. Kalau kita ikuti apa yang dibicarakan kedua belah pihak pada pertemuan marhori-hori dingding dapat diketahui tujuannya tidak sekedar untuk perkenalan antar calon besan tetapi juga untuk melamar dan menyusun rencana yang pasti yang akan diberitahukan kepada dongan tubu, boru, hulah-hula kedua belah pihak pada saat acara pelaksanaan adat nanti.</p>

    <h4>Tahapan Marhori-hori Dinding</h4>
    <ol>
      <li>
        Orang tua calon penganten pria (Paranak) datang ke rumah orangtua calon penganten wanita (Parboru) dengan seorang atau dua orang dongan tubu atau keluarga dekat yang mengerti adat dan satu orang dari boru. Demikian juga halnya dengan parboru mengundang beberapa orang dongan tubu yang mengerti adat dan beberapa dongan tubu yang dekat dan boru untuk menyambut kedatangan pihak paranak. Pada saat paranak datang biasanya hanya membawa makanan kecil lampet atau buah, belum membawa sipanganon namargoar, sebab kedatangannya belum resmi, dapat dikatakan baru tahap penjajakan kedua belah pihak.
      </li>
      <li>
        Setelah selesai perkenalan, pembicaraan mulai masuk pada inti tujuan dan biasanya dimulai dari pihak paranak, tetapi bisa juga dari pihak parboru. Contoh pembicaraan pada saat itu kira-kira demikian:
        <br><br>
        <p><strong>Parhata ni Paranak:</strong></p>
        <p><em>Dihamu hula-hula nami, ra nungnga hea dibege hamu 
          taringot tu hami sian bere muna, alai on dope hita pasuo bohi, 
          alai harupe songon i, las do roha disi siala na pinadomu ni holong 
          do hita na marhula marboru. Mardomu tusi ma nian raja nami diharoro nami 
          tubagasta na marampang na marjual on, molo uli do diroha ni rajai naeng 
          paboaon nami alu-alu ni bere muna ima anak nami tu hami natoras na naung 
          masijaloan hata nasida dohot maen nami ima boru ni rajai sian jabu on, 
          mardomu tusi ma pangidoan nami tu rajai asa jalo hamu ma nian anak nami i 
          gabe anak muna situtu, botima.</em></p>
          <button onclick="playAudio('audio1')"><img src="suara.png" class="audio-icon" alt="Play Audio"></button>
          <audio id="audio1" src="hori1.m4a"></audio>
          <span class="icon-text">Klik icon untuk mendengarkan suara</span>
         <br><br>
         <p><strong>Terjemahan</strong></p>
          <p>Kepada para hula-hula kami, sudah lama kami ingin berbicara dengan kalian tentang keponakan kalian, tetapi kita belum sempat bertemu, namun sekarang, hati kami senang karena dengan kasih sayang kita sebagai hula-hula dan boru. Kami mengharapkan agar raja kami dalam pertemuan kami saat ini, apabila raja berkenan untuk memberikan izin kepada kami agar keponakan kalian yang juga adalah anak kami, kepada kami yang lebih tua, yang telah menerima kata-kata dari mereka serta anak kami yaitu putri dari raja dari rumah ini. Kami mohon kepada raja agar kalian menjadikan anak kami tersebut sebagai anak kalian juga, terima kasih.</p>
        <p><strong>Parhata ni Parboru:</strong></p>
        <p><em>Mauliate ma Lae, Raja ni boru di boa boa muna i, molo hami, on dope hubege hami naung masijaloan hata boru nami dohot bere nami, ala ni i mangido tingki hami jolo satongkin asa hupatangkas hami jolo tu boru nami.</em></p>
        <p><em>( Dung disungkun boru na i jala toho do, dialusi parhata ni
parboru i ma muse )
Mauliate ma raja ni boru  , tingkos do hata ni bere nami i, mardomu tusi siala sangkap nauli do sangkap nasida ba hami pe antong natoras na  panolopi do diangka sangkap nauli, hujalo hami ma pangidoan muna i raja ni boru.</em></p>
<button onclick="playAudio('audio2')"><img src="suara.png" class="audio-icon" alt="Play Audio"></button>
          <audio id="audio2" src="hori2.m4a"></audio>
          <span class="icon-text">Klik icon untuk mendengarkan suara</span>
         <br><br>
         <p><strong>Terjemahan</strong></p>
         <p>Terima kasih Lae, Raja dari pihak boru atas pembicaraan kalian. Bagi kami, saat ini kami telah menerima kata-kata dari putri kami dan keponakan kami. Oleh karena itu, kami meminta izin terlebih dahulu agar kami bisa menyampaikan hal ini kepada putri kami.
<p>(Sesudah putrinya dipanggil dan dia hadir, percakapan antara pihak boru dilanjutkan)
Terima kasih, Raja dari pihak boru, kata-kata dari keponakan kami sudah kami dengar. Kami sebagai orang tua juga merasa senang mendengar kebaikan dari mereka, begitu juga kami yang lebih tua mendukung kebaikan itu. Kami memohon kepada raja pihak boru untuk mengizinkan permintaan ini.</p>
        <p>Setelah pihak parboru menerima pinangan pihak paranak, selanjutnya dibicarakan hal-hal yang menyangkut teknis pelaksanaan sebagai berikut:</p>
        <ol>
          <li>Partoding ni ulaon yang disepakati dialap jual atau di-taruhon jual.</li>
          <li>Ulaon sadari atau tidak, karena ada sebagian suhut menghendaki paulak une dohot tingkir tangga dipisahkan dari ulaon pesta unjuk.</li>
          <li>Besarnya sinamot yang akan diserahkan paranak kepada pihak parboru (sitombol/rambu pinidun) jala mardalan panandaon.</li>
          <li>Berapa jumlah ulos herbang ragi ni sinamot.</li>
          <li>Tanggal Martumpol dan di Gereja mana.</li>
          <li>Tanggal Pamasu-masuon di Gereja mana.</li>
          <li>Gedong tempat pesta atau unjuk serta kapasitas undangan dari paranak dan parboru.</li>
          <li>Kapan dilaksanakan Patua Hata dan marhusip. Berapa jumlah dari paranak dan parboru, hal ini perlu diketahui menyangkut persiapan konsumsi yang akan dihidangkan pada saat patua hata baik dari Paranak maupun dari parboru.</li>
        </ol><br>
        <p>Semua poin yang dibicarakan pada saat ini sudah menjadi suatu kepastian dan tidak akan berubah lagi karena sudah merupakan kesepakatan kedua belah pihak paranak dan parboru, kecuali berubah atas kesepakatan bersama. Oleh karena itu dapat dikatakan kunci dari semua ulaon Pangolihon anak dan Pamuli boru ada pada saat pembicaraan marhori-hori dinding, sebab apa yang diputuskan pada saat marhori-hori dingding, itu juga yang akan dibicarakan dan dilaksanakan pada saat Patua hata dan marhusip, serta pada saat pesta unjuk nanti, tidak akan menyimpang lagi dari keputusan ini.</p>
        <p>Manfaat yang paling besar apabila dilakukan marhorihori dinding ialah pada saat pelaksanaan adat tidak ada lagi yang menjadi hambatan atau ganjalan yang berarti karena semua telah diketahui dan disepakati terlebih dahulu sehingga tinggal pelaksanaannya saja.</p>
        <p>Setelah semuanya sudah selesai dibicarakan, pihak paranak pertama-tama mengucapkan terimakasih atas kebaikan dan dibukanya pintu hati parboru menerima lamaran paranak dan dilanjutkan dari pihak parboru kemudian ditutup dengan berdoa acara marhori-hori dinding selesai.</p>
      </li>
    </ol>
  </div>

  <script>
  function playAudio(audioId) {
    var audio = document.getElementById(audioId);
    if (audio.paused) {
      audio.play();
    } else {
      audio.pause();
      audio.currentTime = 0; // Kembali ke awal audio saat dipause
    }
  }
</script>
  
</body>
</html>
