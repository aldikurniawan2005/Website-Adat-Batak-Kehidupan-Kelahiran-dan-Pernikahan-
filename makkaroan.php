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
    ol {
    text-align: left;
    margin-left: 0;
    padding-left: 1px; /* Sesuaikan nilai ini jika diperlukan */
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
require_once('C:/xampp/htdocs/tcpdf/tcpdf.php');
$koneksi = mysqli_connect("localhost:3307", "root", "", "makkaroan");

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

function createDataDisplay($data, $type) {
    $html = '<div style="display: flex; flex-wrap: wrap;">';
    $index = 1;
    foreach ($data as $row) {
        $html .= '<div style=" 1px solid #ddd; padding: 20px; margin: 3px; width: 50%; box-sizing: border-box;">';
        if ($type == 'martuppol') {
            $html .= '<h2 style="font-size: 14px; margin: 10px 0 1px 0;">' . $index . '. Data Martuppol</h2>';
            $html .= '<p><strong>Jambar Tu Paranak:</strong> ' . $row['jambar_tu_paranak'] . '</p>';
            $html .= '<p><strong>Jambar Tu Parboru:</strong> ' . $row['jambar_tu_parboru'] . '</p>';
        } elseif ($type == 'undangan') {
            $html .= '<h2 style="font-size: 14px; margin: 10px 0 1px 0;">' . $index . '. Data Undangan</h2>';
            $html .= '<p><strong>Status:</strong> ' . $row['status'] . '</p>';
            $html .= '<p><strong>ParBoru:</strong> ' . $row['parboru'] . '</p>';
            $html .= '<p><strong>ParAnak:</strong> ' . $row['paranak'] . '</p>';
        }
        $index++;
        $html .= '</div>';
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
        
        $html = createDataDisplay($data, 'martuppol');
        $pdf->writeHTML($html, true, false, true, false, '');
        
        ob_end_clean();
        $pdf->Output($filename, 'D');
        exit();
    } else {
        ob_end_clean();
        echo "Error: " . mysqli_error($koneksi);
    }
}

if (isset($_POST['submitUndangan'])) {
    $query = "SELECT status, parboru, paranak FROM undangan ORDER BY status DESC";
    $filename = 'data_undangan.pdf';
    
    $result = mysqli_query($koneksi, $query);
    if ($result) {
        $data = mysqli_fetch_all($result, MYSQLI_ASSOC);
        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->setPrintHeader(false);
        $pdf->setPrintFooter(false);
        $pdf->SetMargins(20, 20, 20);
        $pdf->AddPage();
        $pdf->SetFont('helvetica', '', 10);
        
        $html = createDataDisplay($data, 'undangan');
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
            <span class="title-right">MANGKAROAN</span>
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
    <h3>Acara Mangkaroan</h3>
    <P>Adat mangkaroan itu adalah salah satu dari sekian banyak adat dari budaya Batak. Mangkaroan atau yang biasa dikenal sebagai Melek-melekan adalah salah satu adat batak untuk menyambut kelahiran seorang bayi yg baru lahir.</P>
    <P>Adat mangkaroan atau melek-melekan dilaksanakan pada saat bayi berumur 1-4 minggu. Pada saat acara tersebut, orangtua ibu dari si bayi datang dengan membawa dekke (ikan mas arsik), ulos dan beras di tandok. Sementara dari pihak keluarga suami (ayah dari si bayi) menyediakan menu makanan utama. Kakek dan nenek dari si bayi akan memberikan ulos ke bayi tersebut yang dinamakan ulos holong atau selendang kasih sayang. Ulos ini diberikan sebagai simbol memohon berkat dan panjang umur untuk si bayi. Lalu dilanjutkan dengan keluarga dari pihak Ibu akan menyuapi si Ibu dengan nasi, dekke (ikan mas arsik), dan air. Nasi atau dalam adat Mangkaroan disebut beras sipirni ni tondi melambangkan agar selalu teguh imannya. Dekke menjadi alas dalam menyampaikan harapan, doa dan mimpi-mimpi.</P>
    <img src="images/e.jpg" alt="pansamot" width="500" height="310">
    <img src="images/g.jpg" alt="pansamot" width="500" height="310">
    <br>
    <br>
    <P><strong>Tamu/Undangan</strong><p>
    <div class="container">
      <h4>DATA UNDANGAN</h4>
      <table>
        <thead>
          <tr>
            <th>No.</th>
            <th>Status</th>
            <th>ParBoru</th>
            <th>ParAnak</th>
          </tr>
        </thead>
        <tbody>
        <?php
                $no = 1;
                $undangan = mysqli_query($koneksi, "SELECT * FROM undangan ORDER BY status DESC");
                while ($tampil_undangan = mysqli_fetch_array($undangan)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . ".</td>";
                    echo "<td>" . $tampil_undangan['status'] . "</td>";
                    echo "<td>" . $tampil_undangan['parboru'] . "</td>";
                    echo "<td>" . $tampil_undangan['paranak'] . "</td>";
                    echo "</tr>";
                }
                ?>
        </tbody>
      </table>
      <div class="print-btn-container">
        <form action="" method="post">
          <input type="submit" name="submitUndangan" value="Print to PDF">
        </form>
      </div></div>
        <br>
           <p><strong>Keterangan</strong></p>
           <p class="section-title">1. <strong>Dongan tubu</strong> berarti teman seibu. Istilah ini merujuk pada saudara sekandung atau saudara satu ayah dan ibu. Mereka adalah orang-orang yang lahir dari orang tua yang sama.</p>
  <p class="section-title">2. <strong>Dongan sahuta</strong> merujuk pada teman atau sahabat satu kampung. Ini adalah orang-orang yang tinggal di kampung yang sama dan sering kali memiliki hubungan sosial dan kekerabatan yang erat.</p>
  <p class="section-title">3. <strong>Hula-hula</strong> adalah istilah untuk kerabat dari pihak istri, khususnya saudara laki-laki dari ibu atau pihak keluarga ibu (mertua laki-laki). Dalam budaya Batak, hula-hula memiliki peran penting dan dihormati dalam berbagai upacara adat.</p> 
  <p class="section-title">4. <strong>Boru/Bere</strong> adalah istilah yang digunakan untuk menyebut anak perempuan dalam bahasa Batak.</p>  
  <p><strong>beberapa umpasa yang lazimnya diungkapkan pada upacara penyambutan kelahiran anak pada Suku Batak Toba:</strong></p>
  <ul>
  <li>
    <strong>Tangki jala walang Galinggang jala garage Sai tubu ma anak partahi jala ulubalang Dohot boru par mas jala par eme</strong><br>
    Artinya: lahirlah anak dan putri yang bijaksana dan kaya raya.
  </li>
  <li>
    <strong> Di ruma ma pongki Bahulbahul pansalongan Diruma ma tondi Sai ro ma pansamotan</strong><br>
    Artinya: semoga hidup selalu dilimpahi berkat.
  </li>
  <li>
    <strong> Bintang na rumiris Ombun na sumorop Anak pe riris Boru pe torop</strong><br>
    Artinya: semoga keluarga tersebut memiliki keturunan yang banyak, baik anak lelaki maupun anak perempuan.
  </li>
  <li>
    <strong> Simbur magodang ma ibana Tongka panahitnahiton</strong><br>
    Artinya: semoga si anak cepat bertumbuh dan dijauhkan dari sakit penyakit.
  </li>
  <li>
    <strong> Tiur ma songon ari Rondang ma songon bulan</strong><br>
    Artinya: kehadiran si anak kiranya menjadi terang di tengah keluarga.
  </li>
  <li>
    <strong> Panggabean parhorason Di tikki on tu jolo an on</strong><br>
    Artinya: jadilah anak pembawa berkat, hari ini hingga ke depannya.
  </li>
  <li>
    <strong> Tubu lata di toru ni bungabunga Sai tubu ma di hamu Angka anak na marsangap Dohot boru na martua</strong><br>
    Artinya: semoga orang tua si anak kelak melahirkan anak yang baik.
  </li>
</ul>

  <p><strong>Marsipanganon dohot jambar</strong></p>
           <ol>
            <li>Hidangan yang dibawa oleh hula-hula disajikan dan dinikmati bersama oleh semua yang hadir.
            <li>Acara makan bersama ini dikenal sebagai mamboan aek si unte, yang melambangkan kebersamaan dan dukungan bagi ibu agar air susunya lancar.
            </ol>
            
            <p><strong>Pasahat Ulos Parompa(hula-hula)</strong></p>
  <p><strong>1. Tamu</strong></p>
  <ul>
    <li>Para tamu, terutama pihak hula-hula, datang ke rumah keluarga yang berbahagia dengan membawa makanan dan persembahan.
    <li>Tamu disambut dengan hangat oleh tuan rumah. 
            </ul>  
  <p><strong>2. Doa dan Pemberkatan</strong></p>
  <ul>
    <li>Acara dimulai dengan doa bersama yang dipimpin oleh seorang tokoh adat atau pemuka agama.
    <li>Doa ini bertujuan untuk memohon berkah dan kesehatan bagi ibu dan bayi yang baru lahir.
            </ul> 
  <p><strong>3. Pemberian Ulos</strong></p>

  <ul>
  <li>Pihak hula-hula memberikan ulos (kain tradisional Batak) kepada ibu dan bayi sebagai simbol perlindungan dan restu.
  <li>Ulos Parompa
    <ol>
      <strong>Makna:</strong> Ulos Parompa melambangkan harapan agar bayi tumbuh sehat, kuat, dan selalu berada dalam perlindungan Tuhan.
    </ol>
    <li>Ulos Sitolu Tuho
    <ol>
      <strong>Makna:</strong> Ulos Sitolu Tuho melambangkan kekuatan, perlindungan, dan dukungan kepada ibu agar tetap sehat dan kuat dalam merawat bayinya.
    </ol>
    <li>Ulos Ragidup
    <ol>
      <strong>Makna:</strong> Ulos Ragidup melambangkan kehidupan yang penuh dengan berkat dan kebahagiaan. Dalam konteks kelahiran, ulos ini diberikan sebagai doa agar keluarga baru ini hidup dalam kebahagiaan dan kesejahteraan.
    </ol>
    <li>Ulos Sibolang
    <ol>
      <strong>Makna:</strong> Ulos Sibolang melambangkan keseimbangan dan harapan agar keluarga tetap harmonis dan sejahtera.
    </ol>
    <li>Ulos Bintang Maratur
    <ol>
      <strong>Makna:</strong> Ulos ini diberikan dengan harapan agar bayi yang lahir akan tumbuh dalam lingkungan yang penuh dengan cinta dan kedamaian, serta menjadi bintang yang membawa keharmonisan dalam keluarga.
    </ol>
    <li>Ulos Mangiring
    <ol>
      <strong>Makna:</strong> Ulos Mangiring melambangkan harapan agar bayi tumbuh dalam lingkungan yang subur dan berkelanjutan, serta membawa keberuntungan bagi keluarga.
    </ol>
</ul>
    <p><strong>4. Makan Bersama</strong></p>
    <ul>
    <li>Hidangan yang dibawa oleh hula-hula disajikan dan dinikmati bersama oleh semua yang hadir.
    <li>Acara makan bersama ini dikenal sebagai mamboan aek si unte, yang melambangkan kebersamaan dan dukungan bagi ibu agar air susunya lancar.
</ul> 
<p><strong>5. Nasihat dan Petuah</strong></p>
    <ul>
    <li>Para orang tua dan tokoh adat memberikan nasihat dan petuah kepada orang tua bayi mengenai cara merawat anak dan nilai-nilai adat Batak Toba.
    <li>Ini juga saat untuk berbagi pengalaman dan pengetahuan antar generasi.
</ul> 
<p><strong>6. Penutup</strong></p>
    <ul>
    <li>Acara ditutup dengan doa syukur, memohon agar ibu dan bayi selalu dalam lindungan Tuhan.
    <li>Para tamu berpamitan, dan keluarga yang berbahagia mengucapkan terima kasih atas kehadiran dan doa restu yang diberikan.
</ul> 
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
