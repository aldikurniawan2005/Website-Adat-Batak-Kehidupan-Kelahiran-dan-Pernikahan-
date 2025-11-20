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
        font-family: Arial, sans-serif;
        min-height: 200vh;
    }
    h3 {
            text-align: 100px;
            margin-left: 2px; 
        }

    .about_img-box {
      width: 200px;
      height: 50px;
      border-radius: 50%;
      overflow: hidden;
      position: relative;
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
      font-size: 16px; /* Ukuran font yang lebih kecil untuk konsistensi */
      text-transform: uppercase;
      font-weight: bold;
      text-decoration: none;
      transition: all 0.3s ease;
      padding: 10px 15px;
      left: 50px;
      border: 2px solid #2801b9;
      border-radius: 20px; /* Radius yang lebih kecil untuk tampilan yang lebih baik */
      background-color: #2801b9; /* Warna latar belakang untuk navigasi */
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Tambahkan bayangan */
    }

    .navbar-nav li.nav-item a.nav-link:hover {
      color: #fff;
      background-color: #f39c12;
      border-color: #f39c12; /* Sesuaikan border saat hover */
      transform: scale(1.05); /* Efek pembesaran saat hover */
    }

    /* Tambahan untuk tampilan responsive */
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
        width: 100%; /* Pastikan link memenuhi lebar kontainer pada perangkat kecil */
        text-align: center; /* Pusatkan teks pada perangkat kecil */
      }
    }

    .custom_menu {
      position: fixed;
      width: 250px;
      left: 5px;
      top: 56%;
      transform: translateY(-50%);
      z-index: 999;
      background-color: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
      font-family: 'Arial', sans-serif;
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
      left: 135px;
      top: 68%;
      transform: translateY(-17%);
      margin: 30px auto;
      background-color: #fff;
      padding: 50px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      display: none;
      max-height: 100%; /* Atur tinggi maksimum menu */
      overflow-y: auto; /* Aktifkan scroll vertikal */
    }

    .content_container.active {
      display: block;
    }

    .content_container h3 {
      margin-top: 0;
      font-size: 24px;
      font-weight: bold;
      color: #2801b9;
    }

    .content_container p {
      font-size: 20px;
      color: #444;
      line-height: 1.5;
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
      font-weight: 30px;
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
      text-align: 100px;
      margin-top: 20px;
    }
  </style>
</head>
<body>
<?php

require_once('C:\xampp\htdocs\tcpdf\tcpdf.php');
$koneksi = mysqli_connect("localhost:3307", "root", "", "pa1");

function createDataDisplay($data, $type) {
    $html = '<div style="display: flex; flex-wrap: wrap;">';
    $index = 1; // Mulai dari 1.1
        foreach ($data as $row) {
            $html .= '<div style="solid #ddd; padding: 20px; margin: 3px; width: 50%; box-sizing: border-box;">';
            if ($type == 'sinamot') {
                $html .= '<h2 style="font-size: 14px; margin: 10000px 0 1px 0;">' . $index . '. Data Sinamot</h2>';
                $html .= '<p><strong>Waktu:</strong> ' . $row['waktu'] . '</p>';
                $html .= '<p><strong>Acara:</strong> ' . $row['acara'] . '</p>';
                $html .= '<p><strong>Pelaksana:</strong> ' . $row['penerima'] . '</p>';
            } elseif ($type == 'jambar') {
                $html .= '<h2 style="font-size: 14px; margin: 10000px 0 1px 0;">' . $index . '. Data Jambar</h2>';
                $html .= '<p><strong>Jambar:</strong> ' . $row['jambar'] . '</p>';
                $html .= '<p><strong>Penerima:</strong> ' . $row['penerima'] . '</p>';
            } elseif ($type == 'ulos') {
                $html .= '<h2 style="font-size: 14px; margin: 10000px 0 1px 0;">' . $index . '. Data Ulos</h2>';
                $html .= '<p><strong>Nama:</strong> ' . $row['nama'] . '</p>';
                $html .= '<p><strong>Pemberi:</strong> ' . $row['pemberi'] . '</p>';
                $html .= '<p><strong>Penerima:</strong> ' . $row['penerima'] . '</p>';
            }
            $html .= '</div>';
            $index++;
        }
        $html .= '</div>';
        return $html;
    }

if (isset($_POST['submitSinamot']) || isset($_POST['submitJambar']) || isset($_POST['submitUlos'])) {
  $query = "SELECT waktu, acara, pelaksana FROM sinamot";
    $result = mysqli_query($koneksi, $query);
    $query = "SELECT jambar, penerima FROM jambar";
    $result = mysqli_query($koneksi, $query);
    $query = "SELECT status, parboru, paranak FROM undangan";
    $result = mysqli_query($koneksi, $query);




    
    if ($result) {
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(20, 20, 20);
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 10);

        if (isset($_POST['submitSinamot'])) {
            $html = createDataDisplay($data, 'sinamot');
            $filename = 'data_sinamot.pdf';
        } elseif (isset($_POST['submitJambar'])) {
            $html = createDataDisplay($data, 'jambar');
            $filename = 'data_jambar.pdf';
        } elseif (isset($_POST['submitUlos'])) {
            $html = createDataDisplay($data, 'ulos');
            $filename = 'data_ulos.pdf';
        }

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
            </div></div></div>
            <span class="s-1"></span>
            <span class="s-2"></span>
            <span class="s-3"></span>
          </div>
        </nav>
      </div>
    </header>
    <section class="about_section layout_padding">
      <div class="container">
        <div class="card_detail-ox"></div>
        <div class="menu">
          <div class="custom_menu">
            <ul>
              <li><a href="#" onclick="showContent('tertib_acara')"> Tertib Acara</a></li>
              <li><a href="#" onclick="showContent('menu_2')"> Marhata Bagi Jambar</a></li>
              <li><a href="#" onclick="showContent('menu_3')"> Manjalo Tandok</a></li>
              <li><a href="#" onclick="showContent('menu_4')"> Paniaran Perempuan</a></li>
              <li><a href="#" onclick="showContent('menu_5')"> Panortoran</a></li>
              <li><a href="#" onclick="showContent('menu_6')"> Membagikan jambar</a></li>
              <li><a href="#" onclick="showContent('menu_7')"> Marhata</a></li>
              <li><a href="#" onclick="showContent('menu_8')"> Manjalo tumppak</a></li>
              <li><a href="#" onclick="showContent('menu_9')"> Titing marakup</a></li>
              <li><a href="#" onclick="showContent('menu_10')"> Memberikan Ulos</a></li>
            </ul>
          </div>
        </div>
      </div>
    </section>
  </div>
  <div id="tertib_acara_content" class="content_container">
    <h3>PANGHATAION DI NAMARHATA SINAMOT</h3>
    <div class="container">
      <h4>MARHATA SINAMOT</h4>
      <table>
        <thead>
          <tr>
            <th>No.</th>
            <th>Waktu</th>
            <th>Acara</th>
            <th>Pelaksana</th>
          </tr>
        </thead>
        <tbody>
        <?php
                $no = 1;
                $sinamot = mysqli_query($koneksi, "SELECT * FROM sinamot ORDER BY id DESC");
                while ($tampil_sinamot = mysqli_fetch_array($sinamot)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . ".</td>";
                    echo "<td>" . $tampil_sinamot['waktu'] . "</td>";
                    echo "<td>" . $tampil_sinamot['acara'] . "</td>";
                    echo "<td>" . $tampil_sinamot['pelaksana'] . "</td>";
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
    </div>
  </div></div></div></div>

  <div id="menu_2_content" class="content_container">
  <h3>Ulaon Marhata Sinamot </h3>
  <p>1. RP. NI PARBORU :</p>
  <p>
    Hamu Parboruon nami, beha nungnga rade hamu? Asa manghatai hita.
    <button onclick="playAudio('audio1')"><img src="suara.png" class="audio-icon" alt="Play Audio"></button>
    <audio id="audio1" src="hori1.m4a"></audio>
  </p>
  <p>2. RP. NI PARANAK:</p>
  <p>
    a. Mauliate Rajanami, andorang so hualusi, mangido tingki ma jo hamisatongkin, asa marsipasangapan jolo hami.
    <button onclick="playAudio('audio2')"><img src="speaker_icon.png" class="audio-icon" alt="Play Audio"></button>
    <audio id="audio2" src="audio/marhata2.mp3"></audio>
  </p>
                <p>b. Hita na mardongan tubu marsiaturan ma hita, jala ajari jala dukung hamuahu di na laho mangkatai hita.</p>
                <p>c. Hamu boru dohot bere/ibebere, tinggil ma hamu manangi-nangi, asa malo jala hona alusmuna annon.</p>
                <p>d. Suang songoni Dongan Sahuta, tuturi hamu hami, ai hamu do umbotosulangat dohot garung ni Suhut.</p>
                <p>e. Tarlumobi na huparsangapi hami, Hula-hula . . . . dohot horongna, dohot Tulang . . . . . . . ., unang bobonoson hamu paihut-ihut hami, ajari hamu hami asa tingkos, tiroi jala tuturi hamu hami molo beda pandapot. “Ompu Nibisuk Sabungan ni roha, Hula-hula do sungkunon dibisuk, jala sidodo roha”</p>
                <p>f. On pe di hamu Rajanami, alusan nami ma sungkun-sungkunmunai, Nungnga rade hami Rajanami, botima.</p>
        <p>3. RP. NI PARBORU Mauliate Raja ni boru! Andorang so manghatai hita, beha do taringot tu tudu-tudu ni sipanganon, parjolo ma tahatai partording ni parjambaron, Botima.</p>
        <p>4. RP. NI PARANAK Mauliate Raja nami, toho do i. Andorang so diseat raut jolo diseat hata, parjolo ma tutu tapahantus Parjambaran dohot Hasahatanna, molo tung adong jambar taripar tu hami, hamu ma mangatur Rajanami, songon dia adatta di huta on “sidapotsolup ma hami” , mauliate.</p>
        <p>5. RP. NI PARBORU </p>
        <p>a. Mauliate ma Amangboru, parjolo tahatai parjambaran, jala hami ma mangatur. Jala songon on ma partording ni parjambaran sesuai dohot konsep nami</p> 

    </div>

  <div id="menu_3_content" class="content_container">
    <h3>Konten Menu 3</h3>
    <p>Ini adalah konten untuk Menu 3.</p>
  </div>

  <div id="menu_4_content" class="content_container">
    <h3>Konten Menu 4</h3>
    <p>Ini adalah konten untuk Menu 4.</p>
  </div>

  <div id="menu_5_content" class="content_container">
    <h3>Konten Menu 5</h3>
    <p>Ini adalah konten untuk Menu 4.</p>
  </div>

  <div id="menu_6_content" class="content_container">
    <h3>Membagikan Jambar</h3>
    <p>6. Marsipanganon dan membagikan jambar
    Marsipanganon merupakan acara makan bersama dalam tradisi pernikahan adat 
    Batak. Acara ini dianggap sebagai momen yang sangat penting untuk menguatkan 
    hubungan keluarga dan mempererat ikatan antar kedua keluarga pasangan</p>
  <div class="container">
      <h4>DATA JAMBAR</h4>
      <table>
        <thead>
          <tr>
            <th>No.</th>
            <th>Jambar</th>
            <th>Penerima</th>
          </tr>
        </thead>
        <tbody>
        <?php
                $no = 1;
                $jambar = mysqli_query($koneksi, "SELECT * FROM jambar ORDER BY id DESC");
                while ($tampil_jambar = mysqli_fetch_array($jambar)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . ".</td>";
                    echo "<td>" . $tampil_jambar['jambar'] . "</td>";
                    echo "<td>" . $tampil_jambar['penerima'] . "</td>";
                    echo "</tr>";
                }
                ?>
        </tbody>
      </table>
      <div class="print-btn-container">
        <form action="" method="post">
          <input type="submit" name="submitJambar" value="Print to PDF">
        </form>
      </div>
    </div>
  </div></div></div></div>

  <div id="menu_7_content" class="content_container">
    <h3>Konten Menu 7</h3>
    <p>Ini adalah konten untuk Menu 4.</p>
  </div>

  <div id="menu_8_content" class="content_container">
    <h3>Konten Menu 8</h3>
    <p>Ini adalah konten untuk Menu 4.</p>
  </div>

  <div id="menu_9_content" class="content_container">
    <h3>Konten Menu 9</h3>
    <p>Ini adalah konten untuk Menu 4.</p>
  </div>

  <div id="menu_10_content" class="content_container">
    <h3>Memberikan Ulos</h3>
    <p>Pada acara pesta perkawinan Pangolihon Anak /Pamuli Boru sian adat Nagok manang Pesta 
      Unjuk yang mutlak (mortohonan) suhi ni ampang ñaopat adalah sebagai berikut.</p>
    <p>Pihak paranak (pengantin lelaki) yang menerima ulos :</p>
    <div class="container">
        <h4>DATA ULOS</h4>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Pemberi</th>
                    <th>Penerima</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                $ulos = mysqli_query($koneksi, "SELECT * FROM ulos ORDER BY id DESC");
                while ($tampil_ulos = mysqli_fetch_assoc($ulos)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . ".</td>";
                    echo "<td>" . $tampil_ulos['nama'] . "</td>";
                    echo "<td>" . $tampil_ulos['pemberi'] . "</td>";
                    echo "<td>" . $tampil_ulos['penerima'] . "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
        <div class="print-btn-container">
            <form action="" method="post">
                <input type="submit" name="submitUlos" value="Print to PDF">
            </form>
        </div>
    </div>
  </div></div></div></div>

  <script>
    function showContent(contentId) {
      var contentContainers = document.querySelectorAll('.content_container');
      contentContainers.forEach(function (container) {
        if (container.id === contentId + '_content') {
          container.classList.add('active');
        } else {
          container.classList.remove('active');
        }
      });
    }
  </script>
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
