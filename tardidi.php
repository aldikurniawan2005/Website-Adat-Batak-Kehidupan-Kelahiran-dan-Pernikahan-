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

function createDataDisplay($data, $type) {
    $html = '<div style="display: flex; flex-wrap: wrap;">';
    $index = 1; // Mulai dari 1
    foreach ($data as $row) {
        $html .= '<div style="solid #ddd; padding: 20px; margin: 3px; width: 50%; box-sizing: border-box;">';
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
    } elseif (isset($_POST['submitSinamo'])) {
        $query = "SELECT status, nama FROM sinamo";
        $type = 'sinamot';
        $filename = 'data_sinamo.pdf';
    }
    
    $result = mysqli_query($koneksi, $query);
    if ($result) {
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(20, 20, 20);
        $pdf->AddPage();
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
            <span class="title-right">TARDIDI</span>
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
    <h3>Baptis(Tardidi)</h3>
    <P>Tardidi mempunyai arti upacara pembabtisan anak di gereja. Sesuai dengan ajaran dan kepercayaan yang dianut pemeluk agama Kristen dan Khatolik, pendeta atau pastor merupakan pemimpin ibadat yang akan melakukan upacara pembabtisan di gereja.</P>
    <p>Dalam Agama Kristen dalam pemberian nama anak terlebih dahulu dilaksanakan 
babtis oleh pendeta/pastor di Gereja, karena suka cita orang tua anak diadakan pesta 
babtis ini dengan mengundang sanak keluarga termasuk didalamnya dalihan na tolu, 
didalamnya akan ada penyerahan tudu-tudu sipanganon, ikan mas dan ulos atau parompa. 
Adong do sipata na mangulahon partangiangan holan nasida sekeluarga di jabu molo 
tardidi dakdanakna (dung mulak sian gareja). 
Alai molo dipatupa pesta partangiangan patuduhon las ni rohana, na uli do. Molo dipatupa 
pesta partangiangan, jouon ma: 
</p>
<p class="section-title">1. <strong>Dongan tubu</strong> berarti teman seibu. Istilah ini merujuk pada saudara sekandung atau saudara satu ayah dan ibu. Mereka adalah orang-orang yang lahir dari orang tua yang sama.</p>
  <p class="section-title">2. <strong>Dongan sahuta</strong> merujuk pada teman atau sahabat satu kampung. Ini adalah orang-orang yang tinggal di kampung yang sama dan sering kali memiliki hubungan sosial dan kekerabatan yang erat.</p>
  <p class="section-title">3. <strong>Hula-hula</strong> adalah istilah untuk kerabat dari pihak istri, khususnya saudara laki-laki dari ibu atau pihak keluarga ibu (mertua laki-laki). Dalam budaya Batak, hula-hula memiliki peran penting dan dihormati dalam berbagai upacara adat.</p> 
  <p class="section-title">4. <strong>Boru/Bere</strong> adalah istilah yang digunakan untuk menyebut anak perempuan dalam bahasa Batak.</p>         
        <p>Ndang pola sahat gongkhon tu tulang (tulang ni natoras ni na tardidi) alana ulaon na 
           metmet do on.</p>
           <p><strong>Hula-hula Mamboan</strong></p>
  
  <p class="section-title">1. Parbue Gabe</p>
  <p class="section-title">2. Dengke</p>
  <p class="section-title">3. Ulos Parompa</p>

  <p>Parbue gabe pintor dipasahat do on disi sahat nasida tu jabu, ia dengkena dipasahat ma andorang so marsipanganon (laho mangan), pamoruon pasahat tudutudu ni sipanganon tu hulahulana. Na mamilang tangiang laho marsipanganon pamoruon do alai na mangujungi hulahula ma. Sidung marsipanganon mambagi jambar ma songon na masa di luat i.</p>
  
  <p>Andorang so dipasahat dope hata gabe, pasahaton ni hulahula ma ulos parompa tu na tardidi, herbang do diuloshon sian jolo.</p>

  <p class="sub-section-title"><strong>Urutan ni angka na pasahat ulos parompa:</strong></p>
  <ol>
    <li>Ompung baona</li>
    <li>Tulang ni na tardidi</li>
    <li>Dohot uduran nasida</li>
  </ol>

  <p class="sub-section-title"><strong>Dung i pe asa mangalehon hata pasu gabe:</strong></p>
  <ol>
    <li>Boru ni hula-hula</li>
    <li>Dongan tubu ni hula-hula</li>
    <li>Hula-hula tangkas</li>
  </ol>

  <p>Dung simpul sude, dipasahat ma tu pihak pamoruon asa mangampu. Andorang so mangampu, jolo pasahatonna do pasituak na tonggi tu hula-hulana dohot uduranna molo adong tupa, alai molo ndang adong tong do uli ulaon i.</p>

  <p class="sub-section-title"><strong>Mangampu ma pamoruon:</strong></p>
  <ol>
    <li>Dongan sahuta</li>
    <li>Boru/bere</li>
    <li>Dongan tubu</li>
    <li>Hasuhuton</li>
  </ol>

  <p>Biasa angka piga-piga punguan adong di pasahat bantuan berupa hepeng dibagasan amplop berdasaron Anggaran Dasar dohot Anggaran Rumah Tangga ni Punguan i. Sidung sude mangampu dipasahat protokol nasida ma tu hula-hula laho mangujungi dohot ende/tangiang.</p>
  <p class="sub-section-title"><strong>Umpasa</strong></p>

  <ul>
  <li>
    <strong> "Dangka ni bulu godang pinangaitaithon Sai simbur magodang ma ibana mamboan goarna i, tongka tu panahitnahiton"</strong><br>
    Artinya: Semoga ia tumbuh besar dan membawa nama baiknya, hingga menjadi panutan.
  </li>
  <li>
    <strong>"Habang ambaroba diatas ni Sibuntuon Sai na burju ma ibana marroha, jala jolma sitiruon"</strong><br>
    Artinya: Semoga ia baik hati, dan menjadi teladan bagi orang lain.
  </li>
  <li>
    <strong> "Dolok ni Janjimauli hatubuan ni simarhorahora Goar na uli ma goarna i, donganna gabe jala mamora"</strong><br>
    Artinya: Nama yang indah namanya itu, saudaranya menjadi sejahtera dan kaya.
  </li>
  <li>
    <strong> "Sahat sahat ni solu sahat ma di rondang ni bulan Leleng ma ibana mangolu mangusung goarna i diringiring Tuhan"</strong><br>
    Artinya: Semoga ia hidup panjang dan membawa nama baik yang dipandu oleh Tuhan.
  </li>
  <li>
    <strong> "Tu hamu natorasna on ma dohonon nami Tutu ma tambinsu di toru ni pinasa Sai martinodohon dope dakdanak na tardidi on angka anak na bisuk dohot angka boru na ulibasa"</strong><br>
    Artinya: Semoga anak cucu yang masih kecil ini menjadi anak yang cerdas dan perempuan yang baik budi.
  </li>
  <li>
    <strong> "Horbo ni sibuluan manjampal di balian Sai dapot ma di hamu angka na niluluan jala sai tiur nang pansarian"</strong><br>
    Artinya: Semoga engkau mendapatkan apa yang diinginkan dan hidup makmur.
  </li>
  <li>
    <strong> "Sahat sahat ni solu sahat ma tu bontean Sahat ma hamu leleng mangolu jala sahat tu panggabean"</strong><br>
    Artinya: Semoga kalian hidup panjang dan sampai pada kesejahteraan.
  </li>
</ul>
  
</p>
<img src="images/f.jpg" alt="pansamot" width="500" height="310">
<img src="images/w.jpg" alt="pansamot" width="500" height="310">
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
