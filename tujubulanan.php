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
<?php

require_once('C:\xampp\htdocs\tcpdf\tcpdf.php');
$koneksi = mysqli_connect("localhost:3307", "root", "", "pa1");

function createDataDisplay($data) {
    $html = '<div style="display: flex; flex-wrap: wrap;">';
    $index = 1; // Mulai dari 1
    foreach ($data as $row) {
        $html .= '<div style=": solid #ddd; padding: 20px; margin: 3px; width: 50%; box-sizing: border-box;">';
        $html .= '<h2 style="font-size: 14px; margin: 10px 0 1px 0;">1.' . $index . ' Data Martuppol</h2>';
        $html .= '<p><strong>Jambar Tu Paranak:</strong> ' . $row['jambar_tu_paranak'] . '</p>';
        $html .= '<p><strong>Jambar Tu Parboru:</strong> ' . $row['jambar_tu_parboru'] . '</p>';
        $html .= '</div>';
        $index++;
    }
    $html .= '</div>';
    return $html;
}

if (isset($_POST['submitMartuppol'])) {
    $query = "SELECT jambar_tu_paranak, jambar_tu_parboru FROM martuppol";
    $filename = 'data_martuppol.pdf';
    
    $result = mysqli_query($koneksi, $query);
    if ($result) {
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(20, 20, 20);
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 10);
        
        $html = createDataDisplay($data);
        
        $pdf->writeHTML($html, true, false, true, false, '');
        
        ob_end_clean();
        $pdf->Output($filename, 'D');
        exit();
    } else {
        ob_end_clean();
        echo "Error: " . mysqli_error($koneksi);
    }
}
?>

  <div class="hero_area">
    <header class="header_section">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="index.html">
            <span class="title-right">TUJUBULANAN</span>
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
    <h3>Tujubulanan</h3>
    <P>Mambosuri adalah sebuah tradisi adat dari suku Batak Toba yang dilaksanakan untuk calon ibu yang telah menginjak usia kehamilan 7 bulan. Upacara ini memiliki beberapa tujuan penting, antara lain untuk memberikan berkat kepada ibu dan janin yang dikandung, serta memohon keselamatan dan kelancaran proses persalinan nantinya.Dalam pelaksanaannya, Mambosuri melibatkan berbagai ritual dan prosesi adat yang diiringi dengan doa serta harapan dari keluarga dan kerabat. Upacara ini biasanya diadakan di rumah calon ibu atau di tempat lain yang telah ditentukan oleh keluarga besar.</P>
    <img src="images/a.jpg" alt="pansamot" width="330" height="210">
    <img src="images/b.jpg" alt="pansamot" width="330" height="210">
    <img src="images/c.jpg" alt="pansamot" width="336" height="210">
    <br>
    <a href="https://youtube.com/watch?v=ahPG3G41rRE&si=dncULKOZQ74zXneE">Klik Untuk Menonton Video</a>
    <br>
    <br>
    <p><strong>Acara Tujubulanan</strong></p>
    <p><strong>1. Marsipanganon</strong></p>
  <p><em>Parboru</em> atau orang tua pihak istri dalam kedatangannya membawakan makanan tradisional berupa <em>dengke simudur-mudur</em> atau ikan mas yang dimasak menggunakan bumbu khas Batak. Makanan tersebut harus disantap pertama kali oleh istri yang menjadi calon ibu dengan cara disuapi oleh ibu dari pihak istri.
     Selain makanan utama tersebut, parboru ‘orang tua istri’ juga menyediakan makanan kesukanan anaknya. Setelah calon ibu yang sedang hamil merasa kenyang, para hadirin baru diperbolehkan untuk menyantap hidangan.Sedangkan tuan rumah (keluarga dari Laki-laki) menyediakan daging babi (namargoar).
     </p>
     <p><strong>2. Mandokhata</strong></p>
     <p>Setelah makan bersama selesai, acara dilanjutkan dengan memberikan pesan-pesan tentang proses persalinan. Hal tersebut merupakan inti dari acara Mambosuri yang bertujuan memberi dukungan moral sekaligus membekali calon ibu tentang pengetahuan merawat anak.</p>
     <p><strong>Orangtua ParBoru mandok hata</strong></p>
     <p><em>“Di ho boru dohot hela, mauliate ma tapasahat tu Tuhan, disiala asi dohot holong ni rohana nunga 7 bulan gabegabean (hamil) ho boru. Sai dilehon Tuhan ma dihamu hahipason dohot gogo, tarlubomi ma di ho boru. Asa margogo ma ho sahat tu nasorang sogot. Satahi saoloan ma hamu dinamandalani ngolumuna. Manat-manat ho boru da, ikkon jagaonmu do kesehatanmu jala unang palojahu ho asa unang targanggu tu calon pahoppukki.<p>
Di Helaku, molo marisap ho amang, agak mandao ma ho sian boruku, unang sampai hona asap ni sigaret i tu ibana, asa unang berdampak negatif tu calon pahoppukki. Asa sai sehat ma calon pahoppukon sahat tu nasorang. Sai dipadao Tuhan ma parsahiton nang parmaraan sian hamu.”
</em></P>
<button onclick="playAudio('audio1')"><img src="suara.png" class="audio-icon" alt="Play Audio"></button>
          <audio id="audio1" src="tujubulanan.mp3"></audio>
          <span class="icon-text">Klik icon untuk mendengarkan suara</span>
          <br>
          <br>
          <p><strong>Terjemahan</strong></p>
          <p>Di [nama anak perempuan] dan menantuku, bersyukurlah kalian kepada Tuhan, dengan kasih dan cinta-Nya, [nama anak perempuan] sudah 7 bulan mengandung. Semoga Tuhan memberikan kalian kesabaran dan kekuatan, lindungilah [nama anak perempuan]. Agar kamu kuat sampai hari kelahiran tiba. Semoga kalian selalu seia sekata dalam menjalani hidup kalian. Hati-hati [nama anak perempuan], kamu harus menjaga kesehatanmu dan jangan sampai sakit agar tidak mengganggu calon anakmu.
<p>Untuk menantuku, jika kamu merokok, cobalah berhenti merokok dari sekarang, jangan sampai asap rokok tersebut terkena istrimu, agar tidak berdampak negatif pada calon anakmu. Semoga calon anak kalian sehat sampai hari kelahiran. Semoga Tuhan melindungi kalian dari segala penyakit dan bahaya.</p>
<p><strong>3. Manea Ulos</strong></p>
<p>Tradisi kemudian dilanjutkan dengan memberikan kain khas Batak, ulos Mangiring di bahu calon ibu dan calon ayah. Ulos tersebut dipercaya dapat memberikan keselamatan, memberikan kesehatan, dan menjauhkan dari hal-hal buruk. orang tua pihak perempuan memberikan kain ulos Mula Gabe atau ulos Tondi. Ulos tersebut khusus diberikan kepada anak perempuan yang tengah hamil untuk pertama kalinya. pihak perempuan (parboru) menyerahkan ulos yang biasanya menggunakan ulos ragidup atau bintang maratur kepada calon ibu.<p>
Selain ulos, calon ibu juga mendapatkan beras sipir ni tondi yang melambangkan “memperkuat jiwa dan roh manusia” dan tudu-tudu sipanganon (makanan adat).
</p>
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
