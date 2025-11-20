<?php
ob_start(); // Mulai output buffering
?>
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
      text-align: left;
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
            <span class="title-right">NAIK SIDI</span>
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
                  <a class="nav-link" href="kelahiran.php">Kelahiran</a>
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
    <h3>Naik Sidi/Pengakuan Sidi </h3>
    <p>"Naik sidi" adalah upacara keagamaan di mana seorang remaja atau orang dewasa secara resmi mengakui iman Kristen mereka di hadapan jemaat gereja. Ini biasanya dilakukan setelah melalui proses katekisasi, yaitu pendidikan agama yang memberikan pemahaman mendalam tentang ajaran Kristen.</p>
    <p>Peneguhan Sidi mempunyai makna bahwa proses pembinaan atau pengajaran iman 
yang dilakukan selama katekisasi telah selesai dan dapat dipertanggung jawabkan. Hal 
tersebut menjadi jelas karena di dalam Peneguhan Sidi, yang pertama adalah pernyataan 
pengakuan percaya dari peserta yang telah selesai katekisasi di hadapan Allah dan jemaat- 
Nya. 
<p>Sebelum peneguhan sidi, melalui katekisasi warga gereja diharapkan memiliki 
Pemahaman Iman yang benar kepada Tuhan Yesus Kristus berdasarkan Alkitab dan 
sungguh sungguh percaya dan mengakui bahwa Yesus Kristus adalah Tuhan, mereka 
dididik menjadi warga sidi Gereja yang bertanggung-jawab, memiliki pengetahuan 
Alkitab yang cukup dan pemahaman yang benar tentang Firman Allah sesuai Alkitab, siap 
dan terampil menjadi saksi Kristus. 
Tong do adong na so mambahen pesta partangiangan molo malua sian 
panghanghungi (naik sidi) dakdanakna. Holan nasida sakeluarga martangiang di jabu 
dung mulak sian gareja. 
<p><strong>Alai molo dipatupa pesta partangiangan, jouon ma:</strong></p>
<p class="section-title">1. <strong>Dongan tubu</strong> berarti teman seibu. Istilah ini merujuk pada saudara sekandung atau saudara satu ayah dan ibu. Mereka adalah orang-orang yang lahir dari orang tua yang sama.</p>
  <p class="section-title">2. <strong>Dongan sahuta</strong> merujuk pada teman atau sahabat satu kampung. Ini adalah orang-orang yang tinggal di kampung yang sama dan sering kali memiliki hubungan sosial dan kekerabatan yang erat.</p>
  <p class="section-title">3. <strong>Hula-hula</strong> adalah istilah untuk kerabat dari pihak istri, khususnya saudara laki-laki dari ibu atau pihak keluarga ibu (mertua laki-laki). Dalam budaya Batak, hula-hula memiliki peran penting dan dihormati dalam berbagai upacara adat.</p> 
  <p class="section-title">4. <strong>Boru/Bere</strong> adalah istilah yang digunakan untuk menyebut anak perempuan dalam bahasa Batak.</p> 
        <br>
        <p>Di tingki on nunga diontang be hula-hulana nang pe ulaon di jabu ala nunga dianggap 
sahuta di parserahan on tarlumobi ma di Jakarta. Alai dang pola sahat tu tulang ni natoras 
na malua sian panghanghungon i. 
<p>Andorang so marsipanganon, jolo pasahaton ni hula-hula do dengkena, diuduti ma muse 
pamoruon pasahathon tudu-tudu ni sipanganon tu hulahula. Nama milang tangiang laho 
marsipanganon pamoruon do jala na mangujungi hulahula. Dung sidung marsipanganon, 
marbagi jambar ma songon na ni ulahon/namasa di luat i. 
<p>Dung sidung sude parjambaran jala tingkos parpeakna tu angka tutur/tondong, diuduti ma 
muse tu na pasahat hata pasu gabe tu dakdanak na malua sian panghanghungi i. 
Dipiga-piga ulaon sisongonon Pihak hula-hula pasahat ulos dohot boras sipirni tondi 
tu berena na malua sian panghunghungi, dung natoras na pasahat on sejumlah amplop tu 
sude rombongan ni hula-hula sebagai pasituak na tonggi tarlumobi ma molo rombongan 
hula-hula sian luar ni wilayah ni na toras ni panghang-hungi. 
<p>Sude raja na torop, diwakili piga-piga halak, mangalehon hata poda/pengarahan tu na 
malua i asa betul-betul bertanggung-jawab di sude pangalaho na (tindakanna) secara 
positip. Alana molo dung malua sian panghanghungi, di dok do naung toras jadi ingkon 
do bertanggung-jawab dipangalahona. Dung sude mandok hata jala horong hulahula pe 
nunga mandok hata podana, dipasahat ma tu hasuhuton asa mangampu jala laos dipasahat 
ma tu na malua i laho mangampu. 
<p>Biasana angka dongan huta, namarhaha-maranggi dohot boru-bere pasahat on kado 
manang berupa amplop sebagai manupaki ulaon i. 
</p>
           <p><strong>Di pangampuon i, songon on ma udutna (laos pasahathon hata poda): </strong></p>
  <ol>
    <li>Dongan Sahuta</li>
    <li>Boru/Bere</li>
    <li>Dongan Tubu</li>
    <li>Hasuhuton/natoras ni na malua </li>
  </ol>

  <p>Na malua sian panghangkhungon 
Sidung sude mangampu hata pasu gabe dipasahat ma tu hula-hula laho 
mangujungi dohot ende/tangiang
</p>
<p><strong>Beberapa umpasa yang lazimnya diungkapkan pada upacara penyambutan kelahiran anak pada Suku Batak Toba:</strong></p>
<ul>
  <li>
    <strong> Parangehon ma hata ni Debata, na ginuruhonmi Ai ido hangoluanmu</strong><br>
    Artinya: Nasihat, ingat, pelajari terus dan hayati semua yang dipelajari dan dipakai sebagai pedoman hidup selamanya.
  </li>
  <li>
    <strong> Disi sirungguk, disi do sitata Disi hita juguk, disi do ompunta Debata</strong><br>
    Artinya: Dimana pun kita berada, pasti TUHAN ALLAH ada di sana-menjaganya.
  </li>
  <li>
    <strong> Ditopi ni huta, disi do tubu lata Manang tu dia pe hita, disi do Debata</strong><br>
    Artinya: Kemanapun kita pergi, TUHAN ALLAH berada di sana.
  </li>
  <li>
    <strong> Tu dolok parbubuan tu toruan partanggalan, dapot na niluluan jumpang na jinalahan</strong><br>
    Artinya: Semoga, apa yang dicari dan diinginkan ketemu.
  </li>
  <li>
    <strong> Aha ma na niida, dibungkulan ni sopo. Adong ma na ni ida, di asar ni silogologo. Aha ma na ni ida, asa lao tu bagas joro. Adong ma na niida, dao arsak dohot holso</strong><br>
    Artinya: Apa yang hendak dilihat di gereja adalah lepas atau jauh dari kesal atau susah hati.
  </li>
</ul>

<img src="images/p.jpg" alt="pansamot" width="500" height="310">
<img src="images/h.jpg" alt="pansamot" width="500" height="310">
  </div></div>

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
