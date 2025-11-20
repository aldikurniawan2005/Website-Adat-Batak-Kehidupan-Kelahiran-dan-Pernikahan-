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
      }
      .about_img-box {
        width: 200px;
        height: 50px;
        border-radius: 50%;
        position: relative;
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
    position: fixed; /* Mengubah posisi menjadi tetap */
    width: 80%;
    left: 275px;
    top: 0; /* Mengubah nilai top menjadi 0 agar sejajar dengan menu */
    margin-top: 100px; /* Menggunakan margin-top alih-alih margin untuk jarak dari atas */
    background-color: #fff;
    padding: 50px;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    display: none;
    max-height: calc(100% - 100px); /* Menggunakan calc() untuk menghitung tinggi maksimum */
    overflow-y: auto;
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
/* Wadah untuk ikon dan teks */
/* Wadah untuk ikon dan teks */
.entry {
  position: relative; /* Menjadikan posisi ikon relatif terhadap wadahnya */
}
.audio-button {
  background: none;
  border: none;
  padding: 0;
  margin: 0;
  cursor: pointer;
}
/* Ukuran dan posisi ikon suara */
.audio-icon {
  width: 50px; /* Lebar ikon */
  height: 50px; /* Tinggi ikon */
  position: absolute; /* Untuk memastikan posisinya tetap */
  top: 0; /* Mendorong ikon ke atas */
  right: -74px; /* Menggeser ikon ke kanan */
  background-color: transparent; /* Hapus latar belakang */
  border: none; /* Hapus border */
}

/* Bentuk kotak di tengah tombol */
.audio-icon::before {
  content: ''; /* Menambahkan konten pseudo-element */
  width: 20px; /* Lebar kotak */
  height: 20px; /* Tinggi kotak */
  background-color: white; /* Warna kotak */
  position: absolute; /* Memastikan posisi tetap */
  top: 50%; /* Mendorong kotak ke tengah vertikal */
  left: 50%; /* Mendorong kotak ke tengah horizontal */
  transform: translate(-50%, -50%); /* Menggeser kotak ke tengah */
}

/* Style untuk percakapan */
.conversation {
  width: 87%;
  margin: 0px auto;
}

.number {
  font-weight: bold;
  width: 190px;
  margin-right: 10px;
}

.text {
  background-color: #f3f3f3;
  padding: 70px;
  border-radius: 15px;
  font-size: 12px;
  text-align: justify;
}

@media (min-width: 768px) {
  .number {
    float: left;
    clear: left;
    margin-right: 10px;
  }

  .text {
    overflow: hidden;
    padding: 10px;
    border-radius: 5px;
    margin-top: -7px;
  }
}
.image-container {
            position: relative;
            width: 70%;
            overflow: hidden; /* Untuk memastikan gambar tidak keluar dari kontainer */
        }

        .image-container img {
            display: block;
            max-width: 100%;
        }

        .image-container img.scale-up {
            width: 70%; /* Ukuran gambar lebih besar dari kontainer */
            height: auto;
        }

        .image-container img.scale-down {
            width: 80%; /* Ukuran gambar lebih kecil dari kontainer */
            height: auto;
        }
/* Tambahkan margin-left untuk menggeser teks ke kanan */
.audio-instruction.right {
  margin-left: 950px; /* Sesuaikan nilai ini untuk menggeser teks lebih ke kanan */
  font-size: 0.75em; /* Teks lebih kecil */
  color: #555;
  margin-bottom: 10px;
  transition: margin 0.3s ease, font-size 0.3s ease;
  font-style: italic; /* Italic untuk tampilan keren */
  text-shadow: 1px 1px 8px rgba(0,0,0,0.1); /* Bayangan teks */
}

    </style>
  </head>
  <body>
  <?php
require_once('C:\xampp\htdocs\tcpdf\tcpdf.php');
$koneksi = mysqli_connect("localhost:3307", "root", "", "pa1");

function createDataDisplay($data, $type) {
    $html = '<div style="display: flex; flex-wrap: wrap;">';
    $index = 1;
    foreach ($data as $row) {
        $html .= '<div style=": 1px solid #ddd; padding: 20px; margin: 3px; width: 50%; box-sizing: border-box;">';
        if ($type == 'undangan') {
            $html .= '<h2 style="font-size: 14px; margin: 10px 0 1px 0;">' . $index . '. Data Undangan</h2>';
            $html .= '<p><strong>Status:</strong> ' . $row['status'] . '</p>';
            $html .= '<p><strong>ParBoru:</strong> ' . $row['parboru'] . '</p>';
            $html .= '<p><strong>ParAnak:</strong> ' . $row['paranak'] . '</p>';
        } elseif ($type == 'jambar') {
            $html .= '<h2 style="font-size: 14px; margin: 10px 0 1px 0;">' . $index . '. Data Jambar</h2>';
            $html .= '<p><strong>Jambar:</strong> ' . $row['jambar'] . '</p>';
            $html .= '<p><strong>Penerima:</strong> ' . $row['penerima'] . '</p>';
        } elseif ($type == 'ulos') {
            $html .= '<h2 style="font-size: 14px; margin: 10px 0 1px 0;">' . $index . '. Data Ulos</h2>';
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

if (isset($_POST['submitUndangan']) || isset($_POST['submitJambar']) || isset($_POST['submitUlos'])) {
    if (isset($_POST['submitUndangan'])) {
        $query = "SELECT status, parboru, paranak FROM undangan";
        $type = 'undangan';
        $filename = 'data_undangan.pdf';
        $title = 'Data Undangan';
    } elseif (isset($_POST['submitJambar'])) {
        $query = "SELECT jambar, penerima FROM jambar";
        $type = 'jambar';
        $filename = 'data_jambar.pdf';
        $title = 'Data Jambar';
    } elseif (isset($_POST['submitUlos'])) {
        $query = "SELECT nama, pemberi, penerima FROM ulos";
        $type = 'ulos';
        $filename = 'data_ulos.pdf';
        $title = 'Data Ulos';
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
        
        ob_end_clean(); // 
        header('Content-Type: application/pdf');
        $pdf->Output($filename, 'D');
        exit();
    } else {
        ob_end_clean(); // Bersihkan buffer output sebelum mengirim error
        echo "Error: " . mysqli_error($koneksi);
    }
}

?>
    <div class="hero_area">
      <header class="header_section">
        <div class="container-fluid">
          <nav class="navbar navbar-expand-lg custom_nav-container">
            <a class="navbar-brand" href="index.html">
            <span class="title-right">PESTA</span>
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
                <li><a href="#" onclick="showContent('tertib_acara')"> Acara</a></li>
                <li><a href="#" onclick="showContent('menu_2')"> Ibadah Pemberkatan</a></li>
                <li><a href="#" onclick="showContent('menu_3')"> Manjalo Tandok</a></li>
                <li><a href="#" onclick="showContent('menu_4')"> Paniaran </a></li>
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
    <div id="tertib_acara_content" class="content_container active">
      <h3>Acara Pernikahan</h3>
      <P><strong>Pernikahan dalam adat Batak</strong> adalah salah satu upacara yang sangat penting dan sarat dengan nilai budaya serta adat istiadat yang kaya. Upacara pernikahan ini melibatkan serangkaian prosesi yang mengandung makna mendalam dan melibatkan seluruh keluarga besar kedua mempelai.
      <p> Menjemput Pengantin Perempuan ke rumahnya untuk melakukan acara sebelum pemberkatan (jika tidak melakukan martuppol di tempat perempuan)</p>
      <div class="container">
        <h4>TURUT MENGUNDANG</h4>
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
        </div>
      </div>
      <br>
      <h3>Keterangan</h3>
        <ul>
            <li>
                <strong>Tulang rorobot:</strong>
                Saudara laki-laki dari ibu atau istri dari Tulang (adik atau kakak ipar dari ayah). Dalam adat Batak, Tulang (paman dari pihak ibu) memiliki peran yang sangat penting dan dihormati. Hubungan dengan Tulang rorobot juga sangat dekat dan penuh rasa hormat.
            </li>
            <li>
                <strong>Tulang:</strong>
                Saudara laki-laki dari ibu. Dalam budaya Batak, Tulang memiliki kedudukan yang sangat dihormati, dan dia berperan penting dalam berbagai upacara adat. Tulang dianggap sebagai sosok pelindung dan penasehat bagi keponakannya.
            </li>
            <li>
                <strong>Suhut:</strong>
                Pihak yang menyelenggarakan suatu acara adat, misalnya pesta pernikahan atau pesta kematian. Suhut bertanggung jawab atas kelancaran acara dan biasanya menjadi tuan rumah yang menyambut tamu undangan.
            </li>
            <li>
                <strong>Pariban:</strong>
                Istilah yang digunakan untuk menyebut hubungan antara anak laki-laki dari saudara laki-laki ayah (tulang) dan anak perempuan dari saudara perempuan ibu (nantulang). Dalam budaya Batak, pariban sering dianggap sebagai calon jodoh yang ideal.
            </li>
            <li>
                <strong>Dongan tubu:</strong>
                Teman seumur yang berasal dari marga yang sama. Mereka memiliki hubungan persaudaraan yang kuat dan saling mendukung dalam kehidupan sosial dan adat.
            </li>
            <li>
                <strong>Dongan sahuta:</strong>
                Teman sekampung atau teman satu desa. Mereka adalah orang-orang yang tinggal dalam satu wilayah yang sama dan biasanya memiliki hubungan yang erat dan saling membantu.
            </li>
            <li>
                <strong>Bona Tulang:</strong>
                Saudara laki-laki dari nenek (ibu dari ibu). Bona Tulang juga dihormati seperti halnya Tulang dan seringkali memiliki peran penting dalam acara-acara adat keluarga besar.
            </li>
            <li>
                <strong>Ale Ale:</strong>
                Istilah yang digunakan untuk teman dekat atau sahabat. Dalam konteks sosial, ale ale adalah orang-orang yang memiliki ikatan emosional yang kuat dengan kita dan sering kali dianggap sebagai bagian dari keluarga sendiri.
            </li>
        </ul>
    </div>
    </div></div></div></div>

    <div id="menu_2_content" class="content_container">
      <h3>Ibadah Pemberkatan</h3>
      <p>Pemberkatan pernikahan dalam adat Batak, yang dikenal dengan istilah "manjalo pasu-pasu parbagason," adalah salah satu bagian penting dalam rangkaian upacara pernikahan adat Batak. Acara ini dilakukan di gereja dan melibatkan pemberkatan kedua mempelai oleh seorang pendeta. Berikut adalah penjelasan mengenai tahapan acara yang dilakukan pada pemberkatan pernikahan adat Batak:</p>
      <p><strong>1. Persiapan Sebelum Upacara</strong></p>
      <p>Sebelum upacara pemberkatan dimulai, kedua mempelai dan keluarga mereka mempersiapkan diri. Ini termasuk mengenakan pakaian adat Batak atau pakaian formal yang telah disiapkan untuk acara di gereja dan keluarga penggantin laki laki pergi untuk menjemput pengganti perempuan dan juga melakukan acara di rumah penggantin perempuan dan kemudian dari sana kedua keluarga dan penggantin pergi ke rumah ibadah.</p>
      <p><strong>2. Prosesi Masuk ke Gereja</strong></p>
      <p>Kedua mempelai memasuki gereja dengan diiringi oleh keluarga dan kerabat dekat. Biasanya, mempelai wanita akan didampingi oleh ayah atau wali, sedangkan mempelai pria juga diiringi oleh anggota keluarga dekatnya.</p>
      <p><strong>3. Ibadah dan Pemberkatan</strong></p>
      <p>Dalam gereja, pendeta akan memimpin ibadah pemberkatan. Rangkaian ibadah ini meliputi:</p>
      <ul>
    <li>Nyanyian dan Pujian: Jemaat bersama-sama menyanyikan lagu-lagu rohani.
    <li>Doa Pembukaan: Pendeta membuka ibadah dengan doa.
    <li>Pembacaan Firman Tuhan: Pendeta membacakan ayat-ayat Alkitab yang relevan dengan pernikahan.
    <li>Kotbah: Pendeta memberikan kotbah yang berfokus pada makna pernikahan menurut ajaran Kristen.
    <li>Pernyataan Janji Pernikahan: Kedua mempelai mengucapkan janji pernikahan di hadapan Tuhan, pendeta, dan jemaat.
    <li>Penukaran Cincin: Mempelai bertukar cincin sebagai simbol ikatan pernikahan.
    <li>Pemberkatan: Pendeta memberkati kedua mempelai dengan doa agar rumah tangga mereka diberkati dan dilindungi oleh Tuhan.

            </ul> 
    </div>

    <div id="menu_3_content" class="content_container">
      <h3>Manjalo Tandok</h3>
      <p>Manghutti tandok biasanya dilakukan dalam suasana yang khidmat dan penuh haru. Keluarga dari pihak laki-laki dan perempuan akan secara bergantian memberikan tandok kepada kedua mempelai, diiringi dengan doa dan harapan baik. Prosesi ini sering diiringi dengan musik tradisional Batak dan nyanyian yang menambah suasana sakral dan meriah.
      Dengan demikian, manghutti tandok dalam acara pernikahan adat Batak memiliki makna yang dalam dan kaya akan simbolisme, mencerminkan nilai-nilai budaya, tanggung jawab, persatuan, dan keberkahan dalam kehidupan pernikahan.</p>
      <p><strong>1.Persiapan dan Pengaturan Tempat:</strong><p>Sebelum acara dimulai, tandok yang akan diberikan dipersiapkan dan diletakkan di tempat yang telah ditentukan. Biasanya, tandok berisi beras 
      <p><strong>2.Kedua Keluarga Berjejer:</strong><p>
Keluarga dari kedua belah pihak, terutama keluarga dari pihak pengantin pria, berdiri berjejer sesuai dengan posisi yang telah ditentukan. Posisi ini menunjukkan urutan pemberian tandok.
<p><strong>3.	Sambutan dan Pembukaan Acara:</strong><p>
Acara dimulai dengan sambutan dari seorang tokoh adat atau pembawa acara. Ia akan menjelaskan makna dan tujuan dari prosesi manghutti tandok.
<p><strong>4.	Pemberian Tandok oleh Parboru:</strong><p>
Parboru (keluarga pengantin wanita) memberikan tandok kepada kedua mempelai. Biasanya dimulai dari ibu pengantin wanita, diikuti oleh bibi dan saudara perempuan. Mereka menyampaikan doa dan harapan baik untuk kehidupan rumah tangga mempelai. Setiap pemberian tandok diiringi dengan ucapan yang penuh makna dan doa.
<p><strong>5.	Pemberian Tandok oleh Tulang:</strong><p>
Selanjutnya, Tulang (paman dari pihak ibu pengantin pria) memberikan tandok. Tulang memiliki peran khusus dalam adat Batak sebagai pemberi nasihat dan restu. Ia akan menyampaikan pesan-pesan moral dan doa bagi kebahagiaan serta keberkahan rumah tangga mempelai.
<p><strong>6.	Musik dan Nyanyian Tradisional:</strong><p>
Selama proses pemberian tandok, musik tradisional Batak dimainkan dan lagu-lagu adat dinyanyikan. Musik ini menciptakan suasana yang khidmat dan meriah, memperkaya makna dari prosesi manghutti tandok.
<p><strong>7.	Penerimaan Tandok oleh Mempelai:</strong><p>
Kedua mempelai menerima tandok dengan penuh hormat dan rasa syukur. Mereka membungkukkan badan sebagai tanda penghormatan saat menerima tandok. Penerimaan tandok ini melambangkan penerimaan berkat dan doa dari keluarga besar.

</p>
    </div>

    <div id="menu_4_content" class="content_container">
      <h3>Paniaran</h3>
      <p>Sebelum melakuka paniaran penggantin dan hula hula akan berada i dalam rumah untuk permisapan paniaran dan parhata/raja hata yang kan memeberikan umapas awal sebelum melakuakn paniaran dan partaha akan meminta  musik kepada tukang musik yang di iringi dengan gondang dan setelah itu semua akan keluar dari rumah dan mulai manortor  mengelilingi halam rumah pada saat paniaran ini yang didepan adalah orang tua penggantin atau  suhut di lanjut dengan kedua penggantin dan kemudian dilanjut dengan hula hula dan dongan tubu.</p>
    </div>

    <div id="menu_5_content" class="content_container">
      <h3>Panortoran</h3>
      <p>Panortoran adalah salah satu acara penting dalam adat Batak yang memungkinkan pengantin untuk bertemu dan menyapa semua undangan yang hadir. Dalam acara ini, undangan dan pengantin saling memberikan uang sebagai tanda syukur yang dikenal dengan istilah mangolop-olop
Adapun urutan dari siapa yang manortor terlebih dahulu adalah :
<p>1.	Dongan tubu</p>
<p>2.	Dongan sahuta</p>
<p>3.	Boru</p> 
<p>4.	bere ibebere</p>
<p>5.	Ale Ale</p> 
<p>6.	pariban</p>  
<p>7.	pangula ni huria</p> 
<p>8.	hula hula</p>
<p>9.	Bona tulang</p> 
<p>10.	Tulang si jalo tinting marakkup</p>
<p>11.	Parboru(keluar penggantin perempuan )</p>
Pada proses panortorann ini setiap undangan akan saling menyapa dengan MC atau raja parhata dan akan memberikan Umpasa dan juga akan memeinta godang untuk iringan dalam manortor
</p>
    </div>

    <div id="menu_6_content" class="content_container">
    <h3>Membagikan Jambar</h3>
    <p>Marsipanganon dan membagikan jambar
    Marsipanganon merupakan acara makan bersama dalam tradisi pernikahan adat 
    Batak. Acara ini dianggap sebagai momen yang sangat penting untuk menguatkan 
    hubungan keluarga dan mempererat ikatan antar kedua keluarga pasangan.</p>
    <div class="container">
    <div class="image-container">
        <img id="example-image" src="images/horbo.jfif" alt="Example Image">
    </div>
    <div class="description">
        <p>Keterangan</p>
        <strong>A. Ulu
        B. Parngigian
        C. Osang-osang
        D. Bonian Tondi
        E. Sasap
        F. Botohon
        G. Lapaan
        H. Tulang Bona
        I. Tulang Tombuk
        J. Ihur Ihur
        K. Gonting
        L. Somba-Somba
        M. Somba-Somba nag ok
        N. Panamboli</strong>
    </div>
</div>
<style>


.image-container,


.image-container img {
    width: 100%; /* Lebar gambar mengisi seluruh ruang yang tersedia */
    height: 70%; /* Tinggi gambar mengisi seluruh ruang yang tersedia */
    object-fit: cover;
    border-radius: 8px;
}
.description {
    flex: 1; /* Memungkinkan description untuk mengambil ruang yang tersedia */
    max-width: 100%; /* Batasan maksimal lebar keterangan */
    background-color: #f0f0f0;
    border: 1px solid #ccc;
    border-radius: 8px;
    padding: 20px; /* Memberikan padding di dalam container deskripsi */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.description p {
    margin: 0 0 15px; /* Memberikan margin bawah pada paragraf */
    line-height: 1.6; /* Mengatur tinggi garis untuk kemudahan membaca */
    color: #333; /* Warna teks abu-abu gelap */
}

.description p strong {
    font-size: 1.2em; /* Ukuran teks lebih besar untuk bagian judul */
}
</style>
    <br><br>
    
    <div class="container">
        <h4>DATA JAMBAR</h4>
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    <th>Penerima</th>
                    <th>Gambar</th>
                </tr>
            </thead>
            <tbody>
            <?php
                $no = 1;
                $jambar = mysqli_query($koneksi, "SELECT * FROM jambar ORDER BY id DESC");
                $images = [
                    ["name" => "Osang", "file" => "osang.jpg"],
                    ["name" => "Parsanggulan Parhambirang", "file" => "parsanggulang.jpg"],
                    ["name" => "Somba-somba", "file" => "somba-somba.jpg"],
                    ["name" => "Soit", "file" => "soit.jpg"],
                    ["name" => "1 soit ½ aliang-aliang ditambah Batisan/Pohu", "file" => "soit.jpg"],
                    ["name" => "Ihur Ihur", "file" => "ihur.jpg"],
                    ["name" => "Batisan/Pohu", "file" => "batisan.jpg"],
                    ["name" => "Diponggol sian Upa Suhut", "file" => "ihur.jpg"],
                    // Tambahkan gambar lainnya di sini
                ];
                while ($tampil_jambar = mysqli_fetch_array($jambar)) {
                  $image_file = "default.jpg"; // Gambar default jika tidak ada yang cocok
                  foreach ($images as $image) {
                      if ($image['name'] == $tampil_jambar['jambar']) {
                          $image_file = $image['file'];
                          break;
                      }
                  }
                    echo "<tr>";
                    echo "<td>" . $no . ".</td>";
                    echo "<td>" . $tampil_jambar['jambar'] . "</td>";
                    echo "<td>" . $tampil_jambar['penerima'] . "</td>";
                    echo "<td><a href='#' class='view-image' data-image='images/" . $image_file . "'>Lihat Gambar</a></td>";
                    echo "</tr>";
                    $no++;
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
    
    <!-- Div untuk Tampilan Gambar -->
    <div id="image-view" class="image-view">
        <img id="image-view-img" src="" alt="Gambar">
        <span class="close" onclick="closeImageView()">×</span>
    </div><br>
    <h3>Keterangan</h3>
    <ul>
    <li>
        <strong>Osang:</strong> Merupakan jenis bahan makanan yang terbuat dari sagu atau tepung singkong yang diolah menjadi bubur, kemudian dikeringkan. Osang biasanya diolah menjadi berbagai macam makanan tradisional di daerah Batak, seperti misalnya naniura (ikan mentah yang dicampur dengan bumbu tertentu dan disajikan dengan osang).
    </li>
    <li>
        <strong>Parsanggulan Parhambirang:</strong> Merupakan istilah dalam adat Batak yang mengacu pada prosesi atau upacara penyambutan tamu yang penting atau berkelas. Parsanggulan Parhambirang biasanya melibatkan persiapan makanan khas dan prosesi penyambutan yang diatur dengan adat dan tata cara tertentu.
    </li>
    <li>
        <strong>Somba-somba:</strong> Merupakan sebuah istilah dalam bahasa Batak yang mengacu pada tindakan atau aktivitas yang berlebihan atau berlebihan. Dalam konteks tertentu, somba-somba juga dapat merujuk pada perilaku yang sombong atau arogan.
    </li>
    <li>
        <strong>Soit:</strong> Soit adalah istilah dalam bahasa Batak yang mengacu pada ukuran atau jumlah tertentu. Dalam konteks tertentu, soit dapat merujuk pada ukuran tanah atau luas tanah.
    </li>
    <li>
        <strong>1 soit ½ aliang-aliang ditambah Batisan/Pohu:</strong> Ini adalah istilah yang digunakan dalam pengukuran tanah di daerah Batak. Satu soit adalah unit pengukuran luas tanah, sedangkan ½ aliang-aliang adalah tambahan luas tanah yang lebih kecil dari satu soit. Batisan atau Pohu kemungkinan adalah istilah tambahan yang merujuk pada sesuatu yang menentukan penentuan ukuran tanah.
    </li>
    <li>
        <strong>Ihur Ihur:</strong> Merupakan istilah yang digunakan dalam bahasa Batak untuk menggambarkan suara atau bunyi yang dihasilkan oleh hujan atau aliran air yang deras. Istilah ini mungkin juga digunakan secara metaforis untuk menggambarkan suatu situasi atau kondisi yang berjalan dengan cepat atau intens.
    </li>
    <li>
        <strong>Batisan/Pohu:</strong> Batisan atau Pohu adalah istilah yang mungkin berkaitan dengan prosesi atau upacara adat dalam budaya Batak. Namun, tanpa konteks yang lebih jelas, sulit untuk memberikan penjelasan yang tepat untuk kedua istilah ini.
    </li>
    <li>
        <strong>Diponggol sian Upa Suhut:</strong> Ini mungkin adalah istilah dalam bahasa Batak yang mengacu pada prosesi atau ritual adat yang melibatkan peran dan keterlibatan Upa Suhut, yang merupakan salah satu tokoh atau pemimpin adat dalam masyarakat Batak. "Diponggol" mungkin merujuk pada suatu tindakan atau langkah yang diambil oleh Upa Suhut dalam konteks tertentu, tetapi tanpa konteks yang lebih jelas, sulit untuk memberikan penjelasan yang pasti.
    </li>
</ul>

</div>

<script>
    // JavaScript untuk mengelola tampilan gambar
    document.querySelectorAll('.view-image').forEach(item => {
        item.addEventListener('click', event => {
            event.preventDefault();
            const imageView = document.getElementById('image-view');
            const imageViewImg = document.getElementById('image-view-img');
            imageViewImg.src = event.target.getAttribute('data-image');
            imageView.classList.add('show');
        });
    });

    function closeImageView() {
        const imageView = document.getElementById('image-view');
        imageView.classList.remove('show');
    }
</script>

<style>
    /* CSS untuk tampilan gambar pop-up */
    .image-view {
        display: none;
        position: fixed;
        top: 55%;
        left: 55%;
        transform: translate(-50%, -50%);
        background: rgba(0, 0, 0, 0.8);
        text-align: center;
        padding: 20px;
    }

    .image-view.show {
        display: block;
    }

    .image-view img {
        max-width: 90%;
        max-height: 90%;
        margin-bottom: 20px;
    }

    .image-view .close {
        position: absolute;
        top: 10px; /* Menyesuaikan posisi close ke atas gambar */
        right: 10px; /* Menyesuaikan posisi close ke kanan gambar */
        font-size: 30px;
        color: white;
        cursor: pointer;
        z-index: 999; /* Menempatkan tanda X di depan gambar */
    }
</style>


</div></div></div>

    <div id="menu_7_content" class="content_container">
      <h3>Marhata</h3>
      <p>Marhata adalah acara yang sangat penting yang mana dalam marhata ini kedua keluarga akan duduk di depan rumaha dan akan saling menyapa satu sam alain dan juga kedua keluarga akan saling memperkenalkan semua anggota keluarga selain itu mereka juga akan membicarakan  Sinamot Sihuti ampang naopat tu paranak , ulos tu parboru , ulos passamot Ulos Hela , pamarai simanggokkon ,baru sahat ma ulos panoropi.</p>
      <div class="content-container">
        <p><strong>Tata Duduk</strong></p>
        <div class="image-container">
            <img src="images/tata duduk.jfif" alt="Gambar Contoh">
        </div>
      <br>
      <p><strong>Percakapan Marhata</strong></p>
      <br>
      <p class="audio-instruction right"><strong>Klik icon</strong></p>
      <div class="number">1. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
      <!-- Isi teks di sini -->
      Mauliate ma hupasahat hami tu hamu bona suhut nami Anggi doli nami, tangkas ma 
      tu songon didok ni namalo, Asa gadu gadu hatubuan ni si marholi holi, Tangkas di 
      anggi dolima ulaon, hami ma nahamuna nagabe Panamboli. Asa tappulak sibaganding 
      di dolokni pangiringan. Horas hita namarhaha-anggi malo arsipairing-iringan. 
      Di jalo hami mai di bagasan unduk ni roha, dohot serepni roha, (laos Jongjong ma Raja 
      Hata ni Paranak; laos didok ma). 
      Di hamu Hula-hula dohot Tulang Nami, (di bacakan daftar Hula-hula) dang barani 
      pulut hami raja nami mamulai pangkataion tu raja ni Hulahula nami molo so tipak do 
      pe parhundulni Rajai, nungga boha raja name nungga tipak parhundulmuna? mauliate 
      ma. Laos songoni di hamu dongan sahuta nami, ala sisada anak sisada boru do hita, 
      laos pahombar hamu ma tu lambung namion, ai adong didok situa - tua . 
      Tinallik Bulu simargala-gala, bontar-bontar gotana, doshon namardongan tubu do hita 
      namardongan sabutuha, nang pe pulik-pulik margana. 
      Laos songoni di hamu boru bere, ibebere nami asa sigap hamu, mangkobasi 
      Sipatupaon muna, molo adong dope husip husip muna tapahohom ma jolo, ala naeng 
      mangkatai ma hita tu hula-hulata, mauliate ma di hita.
    </div>
        <button onclick="toggleAudio('audio1')" class="audio-button">
          <img src="suara.png" class="audio-icon" alt="Play Audio">
        </button>
        <audio id="audio1" src="marhata.mp3"></audio>
  </div>
</div>
<div class="number">2. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Nungga mangarade be hami tulang, di sungkun-sungkun ni rajai, pinasahat partikian 
tu hamu mauliate. 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">3. Raja Hata Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Mauliate ma amang, Boru ! Tama do hita mandok mauliate Tu Amanta Debata 
Pardengan Basa i, siala pangaramotionna di hita ganup marsada sada.Amang boru 
nungga hundul hita di kursi ganti ni Amak tiar, asa tiar ma Panggabean, tiar 
Parhorasan, Amang boru didok situatua .... 
"Tektek mulani Gondang, Serser Mulani Tor-tor, Sukkun mula ni Uhum Sise Mulani 
Hata. Asa artia bona ni ari Sipaha sada bona ni bulan, Ala naeng mulaanta ma 
Makkatai, Pasahat hamu ma Pinggan Panukkunan; dang na ingkon holan on 
sidohononta di nalaho manjalo Pinggan Panukkunan godang dope angka na asing, boi 
do jaha on ta di kumpulan ni angka umpasa.

    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
     
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">4. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Mauliate ma Raja nami "Asa baris baris ni Gajah, Ni rura pangaloan, Molomarsuruh Raja, Dae do so oloan, Molo do oloan, dapotan Pangomoan. Boru nami Pasahat hamu pinggan panukkunan tu adopan ni hula hulanta, Catatan : Pinggan panukkunan berupa Piring namarisi Boras sipirni tondi.Napuran sirata, dohot hepeng  sitio suara 4 lembar, somal do di bahen Rp.100.000,-. 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">5. Raja Hata Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Mauliate ma Amangboru, nungga di p
asahat hamu Pinggan Panukkunan, jala Pinggan 
Pasu, na hot di hundulanna, Asa mamasu-masu ma antong, Amanta Debata di ulaonta 
sadarion, jala nahot dihundulanna hot ma hita di Padan nang di uhum. Amangboru 
tarida do diatasni pinggan panukkunan on, Boras siribur-ribur, boras sipirni tondi, asa: 
"Pir ma Pokki Babul-babul pacalongan, Pirma Tondimuna Amangboru, Laju-laju 
angka pangomoan Alai tondi tai, marsigomgoman 
Mangihut ima amang boru, laos dison do ringgit sitio suara, na tinompa ni pamarenta 
na gabe rupiah (boi do dohonon) : Sai tio ma mual inumom muna tu joloan on ni arion 
tumpahan ni Amanta Debata boi do dohonan : Sipalas ni roha hita jolma , amang boru 
buaton nami ma tolu asa tubu ngolu-ngolu di hita na marhula boru, sada ma piggan 
panungkunan tu haha nami, sada ma pinggan panukunan tu angi nami , yanggo 
nasasadaon amgn boru surung-surung ma jol on athe. Amang boru didok natua-tua 
"MoloMardallan tu Pangaribuan ikkon boluson raut Bosi; nungga di pasahat hami 
tulang, Pinggan Panukkunan mulak ma tu hami gahe pinggan Pangalusi 
Asa sada hamu amangboru songon daion mual unang mardua daion tuak,mangalusi 
sungkun-sungkun nami. 
(Boru nami pasahat Hamu tu adopan ni Parhata sian Paranak) 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
     
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">6. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Mauliate ma Tulang. Tohomama tutu: 
"MoloMardallan tu Pangaribuan ikkon boluson raut Bosi; nungga di pasahat hami 
tulang, Pinggan Panukkunan mulak ma tu hami gahe pinggan Pangalusi 
Di hita namardongan tubu tajalo do sada pinggan pangalusi sian raja ni Hula-hulanta, 
asa sada hita di namangalusi sungkunsungkun ni hulahulata raja molo tung ahu pe 
hasahatanna narap manjalo do hita di si, annon pe tabagi, mauliate ma di hamu 
Rajanami nungga mangarade hami, sidok boti hami Rajanami. 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
    
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">7. Raja Hata Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Mauliate ma Amangboru, nungga bosur hami, mangan indahan nalas, sagat marlompan 
juhut.disima landina disima landona,disima daina,disima nang tabona, sirsir nang 
sirana, asomna, laos disima nang siakna jala sombu uas nami manginum aek sitiotio 
natinahuan muna i; Asa dohonon ma amang boru, 
Saipamurnas mai tu daging, saudara tu bohi. sipalomak imbulu ma i. si paneang holi- 
holi. Jala sipasindak Panaili 
Amang boru na manukkun ma hami di sintuhu ni sipanganon, naung tahasangathon ni, 
"Dia me lakkatnat, Dia ma unokna, Dia ma Hatana, Diama nanidokna". Botima da 
Amangboru. 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
    
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">8. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    MauIiate ma Tulang, Manukkun ma tutu Rajai, di sintuhu ni indahan masak lompan 
na tabo i, dohononma Tulang 
"Sititip ma sihompa, Golang-golang Pangarahutna, tung songoni pe sipanganon na tupa, ba sai godang ma pinasuna" . 
"Asa bagot namarhalto, niagatan di robean, horas ma hamu namanjalo. Tu gandana di 
hami mangalean" . 
Ianggo hata sipanganon Tulang, "PANGGABEAN PARHORASON" do Botima. 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">9. Raja Hata Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Horas ma jala gabe Amangboru, Panggabean Parhorasan do hape ianggo 
hata sipanganon na taboi 
''Asa Bagot namarhalto ma na diagatan di robeen, Horas ma hami Hula-hulamuna 
namanganthon sipanganon natabo i, marsikkatmai di ham raja nami pamoruon nami 
namangalehon, 
Alai Amangboru, Sai marangkup do nauli, mardongan do na denggan, siangkup 
songon nahundul, si udur songon na mardalan. Siangkupni Panggabean Parhorasan i, 
tangkas ma di paboa Amangboru, 
"Asa Tangkas uju Purba, Tangkas Uju Angkola, Tangkas hita Maduma, 
Tangkasan hita Mamora". Asa tung tangkas ma di paboa Amangboru, botima. 

    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">10. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Maulitae ma Tulang Naburju, "Sai marangkup do nauli, mardongan do na denggan, 
siangkup songon nahundul, si udur songon na mardalan, 
"Asa Tangkas uju Purba. Tangkas Uju AngKola, Tangkas hite Maduma, 
Tangkasan hita Mamora". Asa tangkas ma tutu paboaon, siangkup ni Panggabean 
Parhorasan i, tangkas ma tutu alusan raja i, Tulang Raja bolon , "Didok natua -tua, 
molo dung balga jala magodang anak, denggan ma i pangolihonon, mangodang boru 
denggan mai pahutahonon, Di tingki ari na salpu i nunga tangkas ro hami di 
mandapothon hamu di Napatua hata dohot marhusip. Jala nangkin, Rajanami, nunga 
rap mangudurhon hita di anaknami dohot boru ni raja i tu Gereja laho manjalo 
Pasupasu Parsaripeon nasida. Asa saonari, Raja nami, molo siat elek-elek 
Pangidoan nami tu hamu, na Pasahathon samba ni uhum marhite hite sinamot ni boru 
ni Raja i, 
"Jadi na marhata sinamot ma haroro nami mandapothon hamu hula-hula nami di tingki 
on. Jala na marsomba hami sampulu jari-jari pasampulu sadahon simanjujung. Nunga 
dos rohanami pamoruon muna, asa sisahali manombahon (mangelekhon) ma hami nian 
tu Raja i, jala ulaon sadari. Botima Raja nami." 

    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">11. Raja Hata Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Gabe ma jala horas, Amangboru! Nunga tangkas hubege hami di angka elek-elek 
pangidoanmuna i, ima di manghatai sinamot ni boru nami , didok hamu sisahali 
manombahon jala ulaonsadari. 
Amangboru, jala dohonon ma 
"Nunga pitu lili nami.Paualuhon jugian nami; Nunga uli nipi nami; 
Ai Gokhan mu ma hajut sangku/nami: 
"Asa andorang so hupasahat do pepangidoan muna i, tu angka dongan tubungku di son, 
tu boru, bere nami, Dongan Sahuta, lumobi tu Raja ni Hulahula nami, asa pintor parade 
hamu sinamot ni boru nami i, i ma: 
"Sabara horbo, lombu dohot hoda, Saampang ma mas dohot Sere, Songon i angka 
ringgit sito suara Asa las roha nami hula -hulamuna. 
Alai nang pe songon i, hupasahat ma jolo panghataion on. Amang Boru. 

    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
     
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">12. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Nauli Raja nami. 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">13. Raja Hata Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Naparjolo hita namardongan tubu haha anggi, dungi tu boru,bere. Dongan Sahuta, 
Dungi Hula-hula dohot Tulang. Jala Laos dipasahatma tu haha-anggi (dongan tubu) 
dohot boru, bere. 

    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
     
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">14. Haha Anggi Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Mauliate ma di haha-anggi. Molopandapot nami, gabe jala horas ma," 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">15. Boru-Bere Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Mauliate ma di hamu hula-hula nami. Molo sian hami boru dohot beremuna, gabe jala 
horas ma, jala sisada hata ma hami. Botima!" 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
   
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">16. Boru-Bere Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Mauliate ma di hamu hula-hula nami. Molo sian hami boru dohot beremuna, gabe jala 
horas ma, jala sisada hata ma hami. Botima!" 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">17. Dongan Sahuta</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Mauliate ma di hamu suhut nami molo sian hami dongan sahuta muna Sipanolopi do 
hami mauliate.  
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">18. Raja Hata Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Di Hamu raja ni Hula-hula nami. Hula- hula ... (didok ma margani Hula-hula) 
Tulang Nami ( didok marga ni 'I'ulangnna) Bona Tulang nami ( didok margani Bona 
tulang) Tulang Rorobot nami (di dok marga ni Tulang rorobot) Bona ni Ari Nami 
(didok marga niBona ni Ari) suang songoni di hula-hula namarhahaanggi, ..(didok ma 
sesuai konsep ni suhut) laos songoni hula-hula anak manjae (di jahaon ma sesuai 
konsep) Raja nami Raja Bolon, hamu do pangalapan poda dohot pasu-pasu di hami, 
asa dangkani bulu duri sajokkal dua jari, hamudo Hula-hula nang Tulang name namalo 
manuturi nang mangajari. Raja nami di jolo hamu siaduon, di pudi sipaimaon, di 
tongatonga sihaliagon, raja nami Raja bolon nungga di paihut-ihut hamu pangkataion 
dohot rajani Pamoruon nami  
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
     
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">19. Hula-Hula Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    (Saudara Laki-laki dari pihak perempuan) 
Di pasahat ma jolo panghataion tu dongan parhundulna, alai hira sian hula-hula ma 
namanghatai, si sada hata ma nasida. 
"Di hamu pamoruon nami Raja (didok margana), molo sian hami horong ni hula- 
hulamu, nunga huida jala hupaihutihut hami angka panghataion muna dohot raja ni 
pamoruonmu na Asa molo sian hami, dohonon-nami ma songon hata ni 
natua-tua: 
Asa balintang ma pagabe, tumundalhon sitadoan, Ari muna ma gabe jala horas, 
ala huida hami tangkas do hamu masipaolo-oloan. 
"Songon ima hata sian hami hulahula dohot tulang, si panolopi ma hami di angka dos 
ni roha muna. Botima!" 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">20. Raja Hata Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Mauliate, malambok pusu-pusu dohot roha nami Raja nami di panuturion muna, asa 
mauliate ma di sude hamu Raja nami, 
Asa nuaeng pe hupasahat hami ma muse tu hamu suhut nami."  
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">21. Padua Ni Suhut Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Di hamu haha-anggi RAJA HATA nami. Nang sian mula na pe nunga hupasahat hami 
panghataion on tu hamu. Tandok nami do tandokmu, tandok-muna do tandoknami.
Molo pandok nami, laos i do pandokmu, ima na sisada anak sisada boru do hita. Asa 
hupasahat hami ma tu ho haha-anggi, torushon ma. Botima!" 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">22. Raja Hata Ni Parboru</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Mauliate ma di hasuhuton nami. Nuaeng pe di hamu Raja ni Pamoruon nami (didok 
margana) huoloi hami jala hugabehon hami ma angidoan muna i. Hupasahat hami ma 
tu hamu asa tangkas ma hatahon hamu sian i. Botima!" 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">23. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Maulite ma. Lambok pusu-pusunami Raja nami, ala tangkas do dioloi jala digabehon 
hamu elek-elek pangidoan nami. 
"Asa di hita na mardongan tubu, boru, bere nami, pintor lumbang jala neang 
do panghilalaanta ate? (Jala laos diolophon nasida). 
"Di hamu Raja ni Hula-hula nami, andorang so hutariashon hami elek-elek Pangidoan 
nami i, mangido tingki hami asa mangido panuturion jolo hami 
tu hula-hula nami dohot sude angka tulang nami. 
"Di hamu hulahula nami dohot tulang (digorahon sude margana sahat tu hula-hula 
namarhaha-anggi dohot anak manjae, molo adong. 
Hula-hula ni anak manjae, ingkon hula-hula tangkas ni anak do molo adong naung hot 
ripe jala gok adatna). 
Raja nami ..... , nunga tangkas nangkin hu pangido jala hu elek-elek hami raja ni hula-hula nami, dongan parhundul mu, taringot tu sinamot ni parumaen nami, jala laos 
ulaon sadari. Di tingki on mangido hami di angka poda dohot panuturion sian hamu. 
Asa hupa sahat ma tingki on tu Rajai. Hamu ma na masiaturan. Botima!" 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">24. Hula-Hula Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Parjolo dipatamahon ma tu angka horong ni tulang dohot sude dongan parhundulna. 
Alai hira sian hula-hula do muse na manghatahon tu paranak. 
"Di hamupamoruon nami, Raja ....., nunga sada hami sian horong ni hula-hula 
dohot tulangmu. 
"Molo hata sian hami, denggan do huida hami angka pangidoan-muna dohot dongan 
parhundul nami. Asa dohonon nami ma songon hata ni natuatua: 
"Bona ni Aek Puli ma di atas Dolok Sitapongan. Sahat do hamu dapotan uli, 
Ala takkas do dapot di hamu roba na marsipaolo-olaan. 
"Songon ima hata sian hami horong ni hula-hula dohot tulang. Botima!" 

    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">25. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Mauliate ma di hamu Hula-hula dohot Tulang nami di angka poda dohot panuturion 
sian hamu!" 
"Nuaeng pe sahat ma tu hita namardongan tubu, boru, bere, lumobi di hasuhuton nami." 
Alai didok muse hatana, "Molosian hita ate, di naborhat pe hita sian hutanta (bagasta) 
nunga dos rohanta si sada pangidoan dohot elek-elek hita. (Laos diolophon nasida) 
Raja name nunga tangkas nangkin hupangido jala huelek-elek hami raja ni hula-hula 
nami, dongan parhundulmu taringot tu sinamot ni boru ni rajai,jala laosulaon sadari. 
"On pe di hamu raja ni hula-hula nami marga ...asa songon elek-elek pangidoan nami 
tariashonon nami ma di tingki on, somba ni uhum, somba ni adat, ima sinamot ni boru 
ni raja i , di sima Horbona, disima lombuna dohot hodana. Di si ma nang Emas na 
dohot serena, dohot ringgit si tio soara jala Hupasada hami mai, nagabe Rupiah 
nadicetak ni pamaretata Republik Indonesia Godangna (Sebagai contoh ) Rp 
lOO.OOO.OOO(saratus juta rupiah) sibitombol. Asa las ma rohamuna manjalo
jala gabeh ma hamu ma i Raja nami, botima" 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
     
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">26. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    Mauliate ma di hamu amangboru? "Nunga rap mambege hita di godang ni sinamot ni 
borunta, jala nangkin nunga taoloi tu pamoruonta pangidoan 
nasida. Jadi godang ni sinamot si pasahaton nasida Rp 100.000.000 
(saratus juta rupiah) taoloi jala tagabehon ma i, ate? 
"Alai Amangboru, taringot tu angka jambar nagok, i ma suhi ni ampang na opat dohot 
panandaion asa tangkas oloi jala pasahat hamu. Botima!" 
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
     
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
<div class="number">27. Raja Hata Ni Paranak</div>
<div class="conversation">
  <div class="entry">
    <div class="text">
    "Nauli Rajanami" 
"Pos ma rohamu. Tangkas ma i pasahaton nami annon. Digora-hon Raja i ma i tu ise 
pasahaton nami."
    </div>
    <button onclick="toggleAudio('audio1')" class="audio-button">
      
    </button>
    <audio id="audio1" src="tujubulanan.mp3"></audio>
  </div>
</div>
</div></div>
    <div id="menu_8_content" class="content_container">
      <h3>Manjalo tumppak</h3>
      <p>Prosesi Manjalo Tumpak dalam adat Batak Toba memang memiliki makna yang dalam, khususnya dalam konteks persaudaraan yang kuat yang dijunjung tinggi dalam budaya Batak. Berikut adalah beberapa poin yang menjelaskan lebih lanjut tentang prosesi Manjalo Tumpak dan elemen-elemennya:</p>
      <p><strong>1.	Pemberian Tumpak (Tanda Kasih) oleh Undangan Suhut Laki-laki:</strong> <p>
	Undangan Suhut Laki-laki membawa tumpak (tanda kasih) yang biasanya berupa uang atau kado.
	Proses pemberian dilakukan dengan cara menyalami keluarga pihak laki-laki sambil memasukkan tumpak ke dalam wadah yang telah disediakan.
  <p><strong>2.	Makna Persaudaraan yang Kuat:</strong><p>
	Prosesi Manjalo Tumpak mencerminkan nilai persaudaraan yang kuat dalam budaya Batak.
	Melalui tumpak, para undangan menunjukkan rasa kasih sayang dan dukungan terhadap keluarga yang mengadakan acara.
  <p><strong>3.	Sumbangan dari Dongan Sahuta dan Boru:</strong><p>
	Biasanya, sumbangan dalam bentuk uang diterima dari dongan sabutuha (keluarga sedarah laki-laki) dan boru (keluarga sedarah perempuan).
	Sumbangan ini bervariasi tergantung pada kemampuan masing-masing individu.
  <p><strong>4.	Peran Hula-hula:</strong><p>
	Hula-hula (keluarga dari pihak ibu) tidak memberikan sumbangan berupa uang, namun mereka membawa beras sipir ni tondi dan ulos sebagai tanda kasih.
	Hal ini mencerminkan kekayaan budaya Batak dalam menyampaikan kasih sayang melalui simbol-simbol tradisional.
  <p><strong>5.	Pengumpulan Amplop</strong>:<p>
	Jumlah uang yang diberikan biasanya dimasukkan ke dalam amplop yang kemudian dituliskan nama si pemberi di bagian amplop.
	Amplop-amplop ini dikumpulkan dalam sebuah tempat keranjang.
  <p><strong>6.	Pemilihan Amplop oleh Mempelai Wanita:</strong><p>
	Setelah terkumpul, protokol biasanya memberikan kesempatan kepada mempelai wanita untuk mengambil sejumlah amplop dari keranjang.
	Ini menjadi bagian penting dalam prosesi Manjalo Tumpak, menunjukkan interaksi dan keterlibatan langsung mempelai dengan tamu undangan.

    </div>

    <div id="menu_9_content" class="content_container">
      <h3>Titing marakup</h3>
      <p>Tintin marangkup adalah pemberian dari Hasuhuton Parboru kepada Tulang dari 
Hasuhuton paranak. Tintin Dalam etnik Batak Toba pemberian Tintin marangkup 
berfungsi untuk Parsituak Natonggi dari pada tulang dari Hasuhuton 
Paranak.Secara harafiah pengertian Parsituak Natonggi yaitu Parsituak artinya 
untuk membeli Tuak minuman khas tradisional Batak dan Natonggi artinya yang 
bagus, jadi pengertian Parsituak Natonggi ialah untuk membeli Tuak Tulang dari 
Makna pemberian Tintin Marangkup adalah sebagai simbol wujud terima kasih 
kepada tulang dari pihak Hasuhuton Paranak, dan juga sebagai bentuk jalinan 
hubungan tali persaudaraan antara pihak Hasuhuton parboru dengan tulang pihak 
hasuhuton paranak. Karena dengan dengan adanya penyelenggaraan upacara 
Sulang- sulang Pahompu tersebut status tulang Hasuhuton Paranak dengan 
Hasuhuton Parboru sudah tergolong pada kelompok Hula-hula dari Hasuhuton 
Paranak.<p>Disamping keterangan di atas makna pemberian tintin marangkup kepada 
Tulang dari Hasuhuton marangkup tersebut dalam bentuk uang yang diambil dari 
Batu Sulang. Hasuhuton Paranak setelah pulang dari acara pesta tersebut. 
Disamping untuk Parsituak Natonggi, pemberian Tintin Marangkup juga berfungsi 
untuk menyenangkan hati rombongan Tulang dari Hasuhuton Paranak, karena jika 
pihak Tulang dari Hasuhuton Paranak menerima Tintin Marangkup, berarti hal 
tersebut menandakan Batu sulang sudah sampai kepada tulang Hasuhuton Paranak, 
karena sudah menjadi hak Tulang untuk menerima tintin marangkup. 
<p>Paranakadalah simbol permohonan Hasuhuton Parboru supaya istri dari pelaksana 
upacara Sulang-sulang Pahompu dianggap sebagai putri kandungnya walaupun si 
istri tersebut bukan putri kandung oleh Tulang dari Hasuhuton Paranak. Karena 
pada dasarnya etnik Batak Toba anak laki-laki dalam suatu keluarga diharapkan 
untuk menikahi putri pamannya atau Marboru ni Tulang.
</p>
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
                }
                ?>
            </tbody>
        </table>
        <div class="print-btn-container">
            <form action="" method="post">
                <input type="submit" name="submitJambar" value="Print to PDF">
            </form>
            <br>
            <h3>Keterangan</h3>
            <ul>
    <li>
        <strong>Ulos Pansamot:</strong> Ulos Pansamot adalah salah satu jenis kain Ulos yang memiliki motif dan desain khusus. Biasanya, Ulos Pansamot digunakan dalam berbagai acara adat Batak, seperti upacara perkawinan, penyambutan tamu penting, atau acara keagamaan. Ulos ini memiliki nilai simbolis yang tinggi dalam budaya Batak.
    </li>
    <li>
        <strong>Ulos Hela & Mandar Hela:</strong> Ulos Hela dan Mandar Hela adalah jenis Ulos yang memiliki motif dan desain tertentu. Kedua jenis Ulos ini sering digunakan dalam berbagai upacara adat Batak, seperti pernikahan, pangulu (acara penyambutan tamu), dan ritual adat lainnya. Ulos Hela dan Mandar Hela biasanya memiliki makna dan simbol-simbol yang melambangkan keberuntungan, kesuksesan, dan keharmonisan.
    </li>
    <li>
        <strong>Ulos Paramaan:</strong> Ulos Paramaan adalah jenis kain Ulos yang memiliki motif dan desain khusus, sering kali digunakan dalam berbagai upacara adat Batak yang berkaitan dengan keberuntungan dan perlindungan. Ulos Paramaan juga dapat digunakan sebagai hadiah atau sebagai bagian dari pakaian adat dalam acara-acara istimewa.
    </li>
    <li>
        <strong>Ulos Todoan:</strong> Ulos Todoan adalah jenis Ulos yang digunakan dalam berbagai upacara adat Batak sebagai simbol kebahagiaan, kesuksesan, dan keberuntungan. Motif dan desain Ulos Todoan biasanya dipilih dengan cermat sesuai dengan makna dan tujuan acara adat yang diselenggarakan.
    </li>
    <li>
        <strong>Ulos Sihunti Ampang:</strong> Ulos Sihunti Ampang adalah jenis kain Ulos yang memiliki motif dan desain khusus yang melambangkan keberuntungan dan kesuksesan. Ulos ini sering digunakan dalam berbagai upacara adat Batak sebagai simbol perlindungan dan keberkahan bagi pemakainya.
    </li>
    <li>
        <strong>Ulos Namartohonan:</strong> Ulos Namartohonan adalah jenis kain Ulos yang memiliki motif dan desain tertentu yang melambangkan permohonan dan harapan akan kesuksesan, kebahagiaan, dan perlindungan. Ulos Namartohonan sering digunakan dalam berbagai upacara adat Batak sebagai bagian dari pakaian adat atau sebagai hadiah dalam acara-acara istimewa.
    </li>
    <li>
        <strong>Ulos Holong:</strong> Ulos Holong adalah jenis kain Ulos yang memiliki motif dan desain khusus yang melambangkan kesuburan, kebahagiaan, dan keharmonisan. Ulos Holong sering digunakan dalam berbagai upacara adat Batak, terutama dalam acara pernikahan atau upacara adat lainnya yang berkaitan dengan keluarga dan kebersamaan.
    </li>
</ul>

        </div>
        <br>
        <h3>Tahap Paulek Une dan Maningkir Tangga</h3>
        <p>Acara terakhir dalam proses pernikahan suku Batak adalah tahap paulek une dan maningkir tangga. Acara itu disebut dengan ulaon sadari atau kegiatan satu hari karena dilakukan hanya satu ari saja, bertepatan dengan acara adat pernikahan.
<p>Paulek une adalah proses pihak kerabat dekat laki-laki dan istrinya melakukan kunjungan pertama ke rumah orang tua pengantin perempuan atau hula-hulanya pihak laki-laki. Sementara itu, maningkir tangga adalah hal sebaliknya.</p>
<img src="images/ni.jpg" alt="pansamot" width="310" height="210">
    <img src="images/ka.jpg" alt="pansamot" width="310" height="210">
    <img src="images/win.jpg" alt="pansamot" width="310" height="210">
    <br>
    <br>
    <a href="https://youtube.com/watch?v=ahPG3G41rRE&si=dncULKOZQ74zXneE">Klik Untuk Menonton Video</a>
    </div>
    </div>
    <script>
    function toggleAudio(audioId) {
      const audioElement = document.getElementById(audioId);
      if (audioElement.paused) {
        audioElement.play();
      } else {
        audioElement.pause();
      }
    }
  </script>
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
  </body>
  </html>
