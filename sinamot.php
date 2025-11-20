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

require_once('tcpdf/tcpdf.php');
$koneksi = mysqli_connect("localhost:3307", "root", "", "pa1");

function createDataDisplay($data, $type) {
    $html = '<div style="display: flex; flex-wrap: wrap;">';
    $index = 1; // Mulai dari 1
    foreach ($data as $row) {
        $html .= '<div style=": 1px solid #ddd; padding: 20px; margin: 3px; width: 50%; box-sizing: border-box;">';
        if ($type == 'sinamot') {
            $html .= '<h2 style="font-size: 14px; margin: 10px 0 1px 0;">' . $index . '. Data Sinamot</h2>';
            $html .= '<p><strong>Status:</strong> ' . $row['status'] . '</p>';
            $html .= '<p><strong>Nama:</strong> ' . $row['nama'] . '</p>';
        } elseif ($type == 'sinamo') {
            $html .= '<h2 style="font-size: 14px; margin: 10px 0 1px 0;">' . $index . '. Data Sinamo</h2>';
            $html .= '<p><strong>Status:</strong> ' . $row['status'] . '</p>';
            $html .= '<p><strong>Nama:</strong> ' . $row['nama'] . '</p>';
        }
        $html .= '</div>';
        $index++;
    }
    $html .= '</div>';
    return $html;
}

if (isset($_POST['submitSinamot']) || isset($_POST['submitSinamo'])) {
    if (isset($_POST['submitSinamot'])) {
        $query = "SELECT status, nama FROM sinamot";
        $type = 'sinamot';
        $filename = 'data_sinamot.pdf';
        $title = 'Data Sinamot';
    } elseif (isset($_POST['submitSinamo'])) {
        $query = "SELECT status, nama FROM sinamo";
        $type = 'sinamo';
        $filename = 'data_sinamo.pdf';
        $title = 'Data Sinamot';
    }
    
    $result = mysqli_query($koneksi, $query);
    if ($result) {
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(20, 20, 20);
        $pdf->AddPage();
        $pdf->SetFont('helvetica', 'B', 16);

        $pdf->Cell(0, 15, $title, 0, 1, 'C');

        $pdf->SetFont('helvetica', '', 10);

        $html = createDataDisplay($data, $type);
        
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
            <span class="title-right">SINAMOT</span>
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
    <h3> Sinamot(Mahar)</h3>
    <p><strong>Sinamot</strong> atau tuhor ni boru adalah sebutan mahar atau pembayaran perkawinan dalam bentuk uang yang diberikan pihak paranak (laki-laki) kepada pihak parboru (perempuan) sebagai tanda awal dari pembentukan keluarga. Pemberian sinamot dalam tradisi pernikahan Suku Batak merupakan sebuah kewajiban. Sinamot tidak hanya dilihat sebagai syarat sah nikah namun juga sebuah ambang perjuangan.
Hal ini karena sinamot dipandang sebagai bukti nyata yang paling kelihatan tentang kesungguhan pria, terutama bagi seluruh keluarga besar. Selain itu, orang tua mempelai perempuan bisa merasakan keyakinan bahwa sang anak bisa mendapat pria yang baik dan mau berjuang untuknya.
</p>
<p>Sinamot adalah sejumlah uang yang disiapkan keluarga laki-laki untuk 
disampaikan/diberikan kepada keluarga perempuan. Sejumlah uang tersebut biasanya 
digunakan oleh keluarga wanita tersebut untuk pesta kawin.  Maka marhata sinamot 
adalah membicarakan jumlah uang yang akan diserahkan pihak keluarga laki-laki kepada 
pihak keluarga wanita untuk biaya pesta perkawinan. Apabila pesta itu dilakukan di 
tempat orang tua si wanita maka dalam istilah adat disebut dialap jual, maka jumlah 
sinamot akan lebih besar bila dibandingkan dengan bila pesta adat itu dilakukan di tempat 
si pemuda yang dalam istilah adat disebut taruhon jual. 
Menurut adat, uang sinamot yang diterima orang tua si wanita harus dibagi kepada : 
</p>

  
    <ol>
      <li>
      Sijalo bara atau pamarai, yaitu abang atau adik orang tua si wanita . 
      </li>
      <li>
      Tulang, yaitu saudara laki-laki dari ibu si wanita. 
      </li>
      <li>
      Pariban, yaitu kakak si wanita yang sudah bersuami, kalau tidak maka posisi itu 
digantikan oleh namboru, yaitu saudara perempuan ayah si wanita yang sudah 
berkeluarga pula. 

        <br><br>
        <div class="container">
          <h4>DATA SINAMOT</h4>
          <table>
            <thead>
              <tr>
                <th>No.</th>
                <th>Status</th>
                <th>Nama</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $sinamot = mysqli_query($koneksi, "SELECT * FROM sinamot ORDER BY status DESC");
              while ($tampil_sinamot = mysqli_fetch_assoc($sinamot)) {
                  echo "<tr>";
                  echo "<td>" . $no++ . ".</td>";
                  echo "<td>" . $tampil_sinamot['status'] . "</td>";
                  echo "<td>" . $tampil_sinamot['nama'] . "</td>";
                  echo "</tr>";
              }
              ?>
            </tbody>
          </table>
          <div class="print-btn-container">
            <form action="" method="post">
              <input type="submit" name="submitSinamot" value="Print to PDF">
            </form>
          </div>
    </div><br>
    <p>Dalam istilah adat ke-empat penerima sinamot ini, yaitu suhut (orang tua si wanita), 
sijalo bara (pamarai), tulang, dan pariban disebut suhi ni ampang na opat. Di lain 
tempat, suhut (orang tua si wanita) tidak termaksud dalam suhi ni ampang na opat, karena 
itu simandokhon yaitu saudara laki-laki si wanita yang sudah berkeluarga termaksud suhi 
ni ampang na opat dan menerima jambar atau bagian dari sinamot. 
</p>
<p>1. Marhata Sinamot Andorang so Pesta Unjuk/Pamasu-masuon 
Nunga mansai jarang ulaon di tingkion marhata sinamot andorang so pesta unjuk alai 
sai tong do adong na mangulahon, alai na porlu ima: "Di na marhata sinamot nunga 
paadop-adop hulahula ni pihak parboru dohot hula-hula ni pihak paranak". 
</p>
        <p><strong>Tutur na niontang ni parboru dohot paranak: </strong></p>
        <div class="container">
        <div class="container">
          <h4>DATA SINAMOT</h4>
          <table>
            <thead>
              <tr>
                <th>No.</th>
                <th>Status</th>
                <th>Nama</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $no = 1;
              $sinamo = mysqli_query($koneksi, "SELECT * FROM sinamo ORDER BY status DESC");
              while ($tampil_sinamo = mysqli_fetch_assoc($sinamo)) {
                  echo "<tr>";
                  echo "<td>" . $no++ . ".</td>";
                  echo "<td>" . $tampil_sinamo['status'] . "</td>";
                  echo "<td>" . $tampil_sinamo['nama'] . "</td>";
                  echo "</tr>";
              }
              ?>
            </tbody>
          </table>
          <div class="print-btn-container">
            <form action="" method="post">
              <input type="submit" name="submitSinamo" value="Print to PDF">
            </form>
            <br>
            <p><strong>Keterangan</strong></p>
            <p class="section-title">1. <strong>Dongan tubu</strong> berarti teman seibu. Istilah ini merujuk pada saudara sekandung atau saudara satu ayah dan ibu. Mereka adalah orang-orang yang lahir dari orang tua yang sama.</p>
  <p class="section-title">2. <strong>Dongan sahuta</strong> merujuk pada teman atau sahabat satu kampung. Ini adalah orang-orang yang tinggal di kampung yang sama dan sering kali memiliki hubungan sosial dan kekerabatan yang erat.</p>
  <p class="section-title">3. <strong>Hula-hula</strong> adalah istilah untuk kerabat dari pihak istri, khususnya saudara laki-laki dari ibu atau pihak keluarga ibu (mertua laki-laki). Dalam budaya Batak, hula-hula memiliki peran penting dan dihormati dalam berbagai upacara adat.</p> 
  <p class="section-title">4. <strong>Boru/Bere</strong> adalah istilah yang digunakan untuk menyebut anak perempuan dalam bahasa Batak.</p>   
          </div>
    </div>
    <img src="images/k.jpeg" alt="pansamot" width="325" height="210">
    <img src="images/j.jpg" alt="pansamot" width="300" height="210">
    <img src="images/i.jpg" alt="pansamot" width="300" height="210">
   
    <br>
    <br>
        <p><em>Pinggan panungkunan mardalan holan di tingki na marhata sinamot do, jala holan 
sahali. 
Nang pe asing ari ni namarhata sinamot dohot pesta unjukna, holan di na marhata 
sinamot do mardalan pinggan panungkunan. 
Molo parjolo marhata sinamot sian pesta unjuk, dibagasan undangan ma dibahen 
amplop na marisi hepeng. 
Di pihak parboru digoari ma i "PINGGAN PANGANAN", molo di pihak paranak 
digoari ma i "ULOS TINONUN SADARI", alai tu sude horong ni hula-hula/tulang 
"PINGGAN PANGANAN" do i digoari. 
Jala on laos boaboa do tu na niontang naung diulahon marhata sinamot. 
Songoni do nang suhi ni ampang na opat dohot tintin marangkup nunga boi dipasahat 
dung sidung marhata sinamot. 
Suang songon i nang sinamot pe nunga boi dipasahat sude (gok), alai molo sebagian 
dipasahat di mata ni ulaon i, tong do uli. 
Dung sidung marsipanganon di pesta unjuk, marbagi jambar ma. Udut tusi pihak 
paranak mangido tingki asa manjalo tumpak sian angka tuturna. 
Dung singkop on sude diulahon, dimulai ma pangkataion. 
Ditingki na manungkun hata ni sipanganon pihak parboru, laos di son ma tingki 
paboahon tu sude raja naniontang godang ni sinamot naung diundukhon sipasahaton 
ni paranak. 
Songoni do nang godang ni ulos ditingki on ma ditariashon dohot angka na mardomu 
tu si (suhi ni ampang na opat, titin marangkup). 
Dung i diuduti ma muse: 
Pasahat panggohi ni sinamot, molo so sahat dope sude Pasahat ulos herbang 
Marhata sigabe-gabe 
Diujungi hula-hula.
</em></p>
          <button onclick="playAudio('audio1')"><img src="suara.png" class="audio-icon" alt="Play Audio"></button>
          <audio id="audio1" src="sinamot.mp3"></audio>
          <span class="icon-text">Klik icon untuk mendengarkan suara</span>
         <br><br>
         <p><strong>Terjemahan</strong></p>
         <p>Pembicaraan awal hanya mengenai mahar saja, dan hanya sekali. Bahkan hari lain untuk pembicaraan mahar dan pesta, hanya pembicaraan mahar yang dilakukan terlebih dahulu. Jika mahar dibicarakan sebelum pesta, maka dalam undangan akan disertakan amplop berisi uang. Di pihak pengantin wanita disebut "PINGGAN PANGANAN", sedangkan di pihak pengantin pria disebut "ULOS TINONUN SADARI", namun untuk semua hula-hula/tulang disebut "PINGGAN PANGANAN".

Setelah pembicaraan mengenai mahar selesai dilakukan, begitu pula dengan suhi ni ampang na opat dan tintin marangkup sudah bisa diberikan setelah pembicaraan mahar selesai. Begitu juga dengan mahar yang sudah bisa diserahkan semuanya, tetapi jika sebagian diserahkan pada saat acara, itu juga baik. Setelah makan bersama di pesta, dilakukan pembagian jambar. Setelah itu, pihak pengantin pria meminta izin untuk menerima tumpak dari saudara-saudaranya. Setelah semua ini selesai, dimulailah acara pidato. Pada waktu pembicaraan mengenai makanan oleh pihak pengantin wanita, kemudian saat itu diumumkan kepada semua raja jumlah mahar yang telah disepakati oleh pihak pengantin pria. Begitu pula dengan jumlah ulos yang akan diberikan (suhi ni ampang na opat, titin marangkup). Setelah itu dilanjutkan lagi dengan:

Penyerahan sisa mahar, jika belum semuanya diserahkan.
Penyerahan ulos herbang.
Pembicaraan selesai.
Dijunjung oleh hula-hula.</p>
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
