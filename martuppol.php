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
        $html .= '<div style=" 1px solid #ddd; padding: 20px; margin: 3px; width: 50%; box-sizing: border-box;">';
        $html .= '<h2 style="font-size: 14px; margin: 10px 0 1px 0;">' . $index . '. Data Martuppol</h2>';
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
        
        // Set judul PDF
        $pdf->SetTitle('Data Martuppol');
        
        // Tambahkan judul di bagian atas
        $pdf->SetFont('helvetica', 'B', 16); // Bold dan lebih besar
        $pdf->Cell(0, 15, 'Data Martuppol', 0, 1, 'C'); // Judul dengan alignment center
        
        $pdf->SetFont('helvetica', '', 10); // Kembali ke font normal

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
            <span class="title-right">MARTUPPOL</span>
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
    <h3>Acara Martuppol</h3>
    <p>Bagi orang Batak, <strong>martumpol</strong> disebut juga sebagai acara pertunangan, namun secara harfiah martumpol berarti acara kedua pengantin dihadapan para pengurus jemaat gereja yang diikat dalam janji untuk melangsungkan acara pernikahan.
Pada upacara adat ini harus diikuti oleh kedua orang tua dari calon pengantin, keluarga, beserta para tamu undangan yang biasa	nya diadakan di dalam gereja. Maka dari itu, untuk mengadakan upacara martumpol ini kebanyakan dari masyarakat Batak Toba yang beragama Kristen.</p>
<p>Martumpol biasanya hanya dilakukan oleh masyarakat Batak yang beragama Kristen. Martumpol dapat diartikan sebagai proses tunangan antara kedua mempelai yang dilakukan di gereja dihadapan pendeta serta para pengurus jemaat gereja dan juga para tamu undangan yang bersedia hadir.Dalam prosesi martumpol ini, kedua mempelai beserta para pihak keluarga yang mendampingi akan melakukan tanda tangan pada sebuah surat. Surat ini akan digunakan untuk melakukan proses pemberkatan pernikahan pada prosesi pernikahan selanjutnya. Martumpol biasanya dilakukan pada saat 2 minggu sebelum dilakukannya prosesi pemberkatan pernikahan.
    <h4>Susunan Acara Martuppol</h4>
      <p><strong>1. Ibadah</strong></p>
      <ol>
      <li><strong>Pembukaan: </strong>Acara Martumpol dimulai dengan pembukaan, di mana pendeta gereja atau pengurus jemaat gereja memberikan sambutan dan membacakan doa.
      <li><strong>Pembacaan Ikrar: </strong>Kedua calon pengantin membacakan ikrar bahwa mereka tidak memiliki hubungan asmara dengan orang lain selain dengan calon pasangannya.
      <li><strong>Penandatanganan Perjanjian:  </strong>Setelah pembacaan ikrar, sepasang calon pengantin membuat perjanjian untuk melakukan pernikahan di hadapan pendeta gereja dan jemaat.
      <li><strong>Penutupan: </strong>Acara Martumpol diakhiri dengan penutupan, di mana pendeta gereja atau pengurus jemaat gereja memberikan sambutan dan membacakan doa.
      </ol>
        
        <p><strong>2. Marsipanganon</strong></p>
<p>"Marsipanganon" adalah istilah dalam bahasa Batak yang digunakan dalam konteks acara martuppol. Istilah ini mengacu pada tradisi atau adat di mana keluarga membagikan sejumlah makanan kepada tamu atau orang-orang yang hadir dalam acara martuppol.

<p>Acara martuppol adalah upacara adat Batak yang dilakukan setelah seorang anak lahir. Pada acara ini, keluarga mengundang kerabat, tetangga, dan teman-teman untuk datang dan memberikan doa serta ucapan selamat kepada orangtua dan bayi yang baru lahir. Salah satu bagian penting dari acara martuppol adalah prosesi pembagian makanan kepada tamu, yang disebut "marsipanganon".

<p>Jadi, secara harfiah, "marsipanganon pada acara martuppol" mengacu pada prosesi pembagian makanan kepada tamu yang hadir dalam acara martuppol. Ini adalah salah satu tradisi penting dalam budaya Batak yang menunjukkan keramahan dan kebersamaan antaranggota masyarakat.

</p>




        <br>
        <p><strong>3. Masisisean</strong></p>
        <p>Setelah kedua belah pihak, yaitu pihak mempelai pria (paranak) dan pihak mempelai wanita (parboru), bertemu dan saling menyapa, kemudian pihak mempelai wanita menanyakan kepada pihak mempelai pria mengenai kesungguhan dan kesiapan mereka untuk melaksanakan pernikahan. Pihak mempelai pria harus memberikan jawaban yang jelas mengenai keseriusan mereka, termasuk tentang persiapan masakan dan hidangan yang akan disajikan. Namun, tanpa berlama-lama, pihak mempelai wanita langsung menanyakan kepada pihak mempelai pria tentang hal ini.</p>
        <img src="images/l.jpg" alt="pansamot" width="500" height="310">
    <img src="images/z.jpg" alt="pansamot" width="500" height="302">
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
