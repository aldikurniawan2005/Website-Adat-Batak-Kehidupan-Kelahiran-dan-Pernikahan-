<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pernikahan dan Kelahiran</title>
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="https://fonts.googleapis.com/css?family=Poppins|Raleway:400,600|Righteous&display=swap" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
  <style>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background-color: #f4f4f4;
      color: #333;
      
      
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
    .title-right {
      margin-left: 26px;
      font-size: 24px;
      font-weight: bold;
      color: #333;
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

    .container {
      max-width: 1100px;
      margin: 20px auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 5px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .content {
      margin-bottom: 30px;
    }

    h2 {
      color: #007bff;
      margin-bottom: 10px;
    }

    h3 {
      color: #0062cc;
      margin-bottom: 8px;
    }

    p {
      line-height: 1.6;
    }

    section {
      border-bottom: 1px solid #ddd;
      padding-bottom: 20px;
    }
    .justified {
            text-align: justify;
        }
       /* CSS untuk gambar-ulos */
.gambar-ulos-container {
  overflow-x: auto; /* Berikan scrollbar horizontal jika gambar melebihi lebar layar */
  -webkit-overflow-scrolling: touch; /* Tambahkan sentuhan responsif untuk peramban Safari */
  margin-bottom: 20px; /* Tambahkan margin bawah agar terlihat terpisah dari konten lainnya */
  display: flex; /* Menggunakan flexbox untuk menyusun gambar secara horizontal */
  justify-content: flex-start; /* Menyusun gambar dari kiri ke kanan */
}

.gambar-ulos {
  flex: 0 0 auto; /* Jangan biarkan gambar tumbuh atau menyusut */
  margin-right: 10px; /* Jarak antara gambar */
  float: left;
}

.gambar-ulos img {
  width: 200px; /* Atur lebar gambar */
  height: 200px; /* Tetapkan tinggi gambar */
  object-fit: cover; /* Biarkan gambar mempertahankan proporsinya */
  border-radius: 5px; /* Tambahkan sudut bulat pada gambar */
}

.gambar-ulos p {
  clear: both; /* Menghindari elemen lain yang mengaplikasikan float dari sisi kiri atau kanan */
  text-align: center;
  font-weight: bold;
  margin-top: 5px; /* Tambahkan margin atas agar terpisah dari gambar */
}

  </style>
</head>
<body>
<div class="hero_area">
    <header class="header_section">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="index.html">
            <span class="title-right">TENTANG</span>
          </a>
          <div class="navbar-collapse">
            <div class="d-none d-lg-flex ml-auto flex-column flex-lg-row align-items-center mt-3">
              <ul class="navbar-nav mr-5">
                <li class="nav-item">
                  <a class="nav-link" href="index.php">Beranda</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="kelahiran.php">Kelahiran</a>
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
  <div class="container">
    <section class="content">
      <h1>TENTANG ADAT BATAK</h1>
      <div class="justified">
      <h2>Pernikahan</h2>
      <p>Pernikahan adalah salah satu peristiwa penting walaupun tidak menjadi suatu 
seharusan bagi setiap individu. Pernikahan bagi masyarakat yang berbudaya tidak hanya 
sekedar meneruskan naluri para leluhur secara terus-menerus untuk membentuk suatu 
keluarga dalam ikatan resmi antara laki-laki dan perempuan, tetapi juga memiliki arti yang 
sangat luas bagi kepentingan manusia itu sendiri serta lingkungannya. Upacara 
pernikahan memiliki ragam dan variasi antar bangsa, suku satu dengan yang lain dalam 
suatu bangsa, agama, budaya, maupun kelas sosial. Namun, pengesahan secara hukum 
suatu pernikahan hanya akan terjadi ketika dokumen tertulis yang mencatat pernikahan 
ditandatangani. Undang-undang pernikahan Indonesia tahun 1974 menyebutkan bahwa 
pernikahan adalah ikatan lahir dan batin seorang laki-laki dan perempuan sebagai suami- 
istri dengan tujuan membentuk keluarga dan rumah tangga yang berbahagia dan kekal 
berdasarkan Ketuhanan Yang Maha Esa. Adat dan upacara pernikahan pada dasarnya 
akan tetap ada dalam masyarakat berbudaya, walau dalam batas ruang dan waku akan 
senantiasa mengalami perubahan. Akan tetapi, perubahan tersebut akan selalu menjadi 
unsur budaya yang dihayati terus-menerus, karena adat dan upacara pernikahan mengatur 
dan mengukuhkan suatu bentuk hubungan antar manusia yang berlainan jenis dalam 
masyarakat. Pernikahan Adat memiliki tata cara yang telah ada dan disepakati dalam 
masyarakat.

</p>
    </section>

    <section class="content">
    <div class="justified">
      <h2>Ulaon Marhata Sinamot</h2>
      <p>Dalam tradisi pernikahan di Indonesia, tidak akan pernah terlepas dari yang namanya mahar atau seserahan. Bukan hanya sebagai syarat sah dalam prosesi menikah, mahar juga dapat diartikan sebagai perlambangan kesungguhan si pria dalam menikahi pasangannya. Nggak tahu kenapa mahar bisa dinilai sebegitu penting, mungkin karena sudah menjadi anjuran agama, adat, budaya serta tradisi di setiap daerah bahwa mahar itu sesuatu yang wajib untuk dilaksanakan. Biasanya mahar juga menjadi pertanda status sosial kedua mempelai, semakin besar mahar yang diberikan, semakin besar apresiasi yang diterima. Sinamot adalah sejumlah uang yang disiapkan keluarga laki-laki untuk disampaikan/diberikan kepada keluarga perempuan. Sejumlah uang tersebut biasanya digunakan oleh keluarga wanita tersebut untuk pesta kawin. Maka marhata sinamot adalah membicarakan jumlah uang yang akan diserahkan pihak keluarga laki-laki kepada pihak keluarga wanita untuk biaya pesta perkawinan. Apabila pesta itu dilakukan di tempat orang tua si wanita maka dalam istilah adat disebut dialap jual, maka jumlah sinamot akan lebih besar bila dibandingkan dengan bila pesta adat itu dilakukan di tempat si pemuda yang dalam istilah adat disebut taruhon jual.</p>
    </section>

    <section class="content">
    <div class="justified">
      <h2>Ulaon TinTin Marangkup</h2>
      <p>Tintin marangkup (pemberian sejumah uang kepada paman penganten pria) 
dimaknai sebagai memohon dukungan pada paman agar paman mau memaafkan karena 
berenya telah menikah anak gadis bukan keturunan tulangnya (pariban). Dan kiranya 
pamannya dapat menerima anak gadis yang dinikahi oleh berenya diterima menjadi putri 
pamannya. Dengan kata lain perjanjian antara Pamannya (Tulangnya) mempelai 
pria dengan orangtua mempelai wanita bahwa meskipun mempelai pria menikah bukan 
dengan putri pamannya, melainkan dengan putri dari marga lain, namun mereka akan 
memperlakukan mempelai wanita sama seperti putri mereka sendiri. Pihak Tulangnya 
mempelai pria akan memperlakukan si mempelai perempuan sama seperti putri mereka. 
(Sisada boru ma nasida). Kesepakatan ini sesungguhnya membawa konsekuensi logis 
dalam banyak hal.
</p>
    </section>
    <section class="content">
    <div class="justified">
      <h2>Kelahiran</h2>
      <p>Nilai budaya Batak Toba yang menjadi sumber sikap perilaku sehari-hari dalam 
kehidupannya terikat pada sistem kekerabatan Batak Toba itu sendiri. Kekerabatan itu 
sendiri sangat erat dengan kelahiran, dan kelahiran itu menumbuhkan kekerabatan baik 
secara vertikal maupun secara horizontal (Label: article Elisa Octaviany). Kelahiran 
menentukan kedudukan seseorang pada sistem kemasyarakatan Batak Toba. Karena 
tingginya nilai yang terdapat pada kekerabatan itu maka batak toba beridentitas pada 
marga dan garis keturunan yang disebut Tarombo atau Silsilah. Berdasarkan marga dan 
silsilah itulah ditentukan kedudukan seseorang pada kelompok keluarga dan 
masyarakatnya yang berkaitan pada Dalihan Na Tolu.

</p>
    </section>
    <section class="content">
    <div class="justified">
      <h2>1. Acara menjelang kelahiran </h2>
      <p>Jika si ibu sudah mangandung tiga bulan, maka segala yang diinginkan sebaiknya harus 
diberikan sebab jika tidak diberikan, ada suatu keyakinan bahwa kelak si anak yang 
akan lahir di kemudian hari akan terkendala dalam mencari hidup”. Sebelum si ibu 
melahirkan, sebaiknya orang tua dari si ibu memberikan makanan adat batak berupa 
ikan batak beserta perangkatnya dengan tujuan agar si ibu sehat-sehat pada waktu 
melahirkan dan anak yang akan dilahirkan menjadi anak yang berguna bagi nusa dan 
bangsa serta pada sanak saudara;. saat ini khususnya diperantaun sudah banyak 
dilupakan orang. 
Mangirdak (membangkitkan semangat) : merupakan kebiasaan jika orangtua dari istri 
disertai rombongan dari kaum kerabat datang menjenguk putrinya dengan membawa 
makanan ala kadarnya ketika menjelang kelahiran (ada juga yang melakukan ini pada 
kehamilan bulan ketujuh). Makna spiritualitas yang terkandung adalah kewibawaan 
dari seorang anak laki-laki dan menunjukkan perhatian dari orangtua si perempuan 
dalam memberikan semangat kepada putrinya. 


</p>
    </section>
    <section class="content">
    <div class="justified">
      <h2>2. Acara saat setelah kelahiran </h2>
      <p>Secara umum acara menyambut kelahiran anak disebut mamoholi, manomu-nomu atau menyambut kedatangan (kelahiran) bayi yang dinanti-natikan. Kalau yang berkunjung 
adalah Hula-hula atau Tulang dikenal dengan istila mamboan aek ni unte.
</p>
    </section>
    <section class="content">
    <div class="justified">
      <h3>Babtis (Tardidi) </h3>
      <p>Dalam Agama Kristen dalam pemberian nama anak terlebih dahulu dilaksanakan 
babtis oleh pendeta/pastor di Gereja, karena suka cita orang tua anak diadakan pesta 
babtis ini dengan mengundang sanak keluarga termasuk didalamnya dalihan na tolu, 
didalamnya akan ada penyerahan tudu-tudu sipanganon, ikan mas dan ulos atau parompa. 
Adong do sipata na mangulahon partangiangan holan nasida sekeluarga di jabu molo 
tardidi dakdanakna (dung mulak sian gareja).

</p>
    </section>
    <section class="content">
    <div class="justified">
      <h3>Malua Sian Pangkhangkhungi/Naik Sidi </h3>
      <p>Setelah anak pria dan wanita dewasa sebagian gereja-gereja Protestan 
menyelenggarakan, "Peneguhan Sidi" adalah bagian dari pengakuan iman. Setelah 
melakukan katekisasi, seseorang bisa diteguhkan melalui peneguhan sidi oleh Pendeta 
Jemaat melalui Upacara Liturgi di hadapan sidang jemaat. 
Peneguhan Sidi mempunyai makna bahwa proses pembinaan atau pengajaran iman 
yang dilakukan selama katekisasi telah selesai dan dapat dipertanggung jawabkan. Hal 
tersebut menjadi jelas karena di dalam Peneguhan Sidi, yang pertama adalah pernyataan 
pengakuan percaya dari peserta yang telah selesai katekisasi di hadapan Allah dan jemaat- 
Nya. 
Sebelum peneguhan sidi, melalui katekisasi warga gereja diharapkan memiliki 
Pemahaman Iman yang benar kepada Tuhan Yesus Kristus berdasarkan Alkitab dan 
sungguh sungguh percaya dan mengakui bahwa Yesus Kristus adalah Tuhan, mereka 
dididik menjadi warga sidi Gereja yang bertanggung-jawab, memiliki pengetahuan 
Alkitab yang cukup dan pemahaman yang benar tentang Firman Allah sesuai Alkitab, siap 
dan terampil menjadi saksi Kristus. 
Tong do adong na so mambahen pesta partangiangan molo malua sian 
panghanghungi (naik sidi) dakdanakna. Holan nasida sakeluarga martangiang di jabu 
dung mulak sian gareja. 
Alai molo dipatupa pesta partangiangan, jouon ma: 
Dongan tubu 
Boru/bere 
Dongan sahuta 
Hula-hula 
Di tingki on nunga diontang be hula-hulana nang pe ulaon di jabu ala nunga dianggap 
sahuta di parserahan on tarlumobi ma di Jakarta. Alai dang pola sahat tu tulang ni natoras 
na malua sian panghanghungon i. 
Andorang so marsipanganon, jolo pasahaton ni hula-hula do dengkena, diuduti ma muse 
pamoruon pasahathon tudu-tudu ni sipanganon tu hulahula. Nama milang tangiang laho 
marsipanganon pamoruon do jala na mangujungi hulahula. Dung sidung marsipanganon, 
marbagi jambar ma songon na ni ulahon/namasa di luat i. 
Dung sidung sude parjambaran jala tingkos parpeakna tu angka tutur/tondong, diuduti ma 
muse tu na pasahat hata pasu gabe tu dakdanak na malua sian panghanghungi i. 
Dipiga-piga ulaon sisongonon Pihak hula-hula pasahat ulos dohot boras sipirni tondi 
tu berena na malua sian panghunghungi, dung natoras na pasahat on sejumlah amplop tu 
sude rombongan ni hula-hula sebagai pasituak na tonggi tarlumobi ma molo rombongan 
hula-hula sian luar ni wilayah ni na toras ni panghang-hungi. 
Sude raja na torop, diwakili piga-piga halak, mangalehon hata poda/pengarahan tu na 
malua i asa betul-betul bertanggung-jawab di sude pangalaho na (tindakanna) secara 
positip. 

<section class="content">
  <h2>Gambar-Gambar Ulos dan Nama Ulosnya</h2>
  <div class="justified">
    <!-- Teks tentang gambar-gambar ulos -->

    <!-- Gambar ulos pertama -->
    <div class="gambar-ulos">
      <img src="images/pansamot.jpg" alt="pansamot">
      <p>Ulos Pansamot</p>
    </div>
    <div class="gambar-ulos">
      <img src="images/ulos hela.jfif" alt="pansamot">
      <p>Ulos Hela</p>
    </div>
    <div class="gambar-ulos">
      <img src="images/ulos paramaan.jpg" alt="pansamot">
      <p>Ulos Paramaan</p>
    </div>

    <!-- Gambar ulos kedua -->
    <div class="gambar-ulos">
      <img src="images/ulos tadoan.jpg" alt="Ulos Batak">
      <p>Ulos Todoan</p>
    </div>

    <!-- Gambar ulos ketiga -->
    <div class="gambar-ulos">
      <img src="images/ulos Sihunti.jfif" alt="Ulos Karo">
      <p>Ulos Sihunti</p>
    </div>
  </div>
  <div class="gambar-ulos">
      <img src="images/Ulos Namartohonan.jpg" alt="Ulos Karo">
      <p>Ulos Namartohonan</p>
    </div>
  </div>
  <div class="gambar-ulos">
      <img src="images/Ulos Holong.jfif" alt="Ulos Karo">
      <p>Ulos Holong</p>
    </div>
  </div>
  <div class="gambar-ulos">
      <img src="images/ulos picu.jpg" alt="Ulos Karo">
      <p>Ulos Pinuncaan</p>
    </div>
  </div>
  <div class="gambar-ulos">
      <img src="images/ulos ragidup.jpg" alt="Ulos Karo">
      <p>Ulos Ragidup</p>
    </div>
  </div>
  <div class="gambar-ulos">
      <img src="images/ulos sibolang.jpg" alt="Ulos Karo">
      <p>Ulos Sibolang</p>
    </div>
  </div>

  
</section>

</p>
    </section>
    </div>
    
</body>
</html>