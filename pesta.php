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
</head>
<style>
      .about_img-box {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    overflow: hidden;
    position: relative;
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
    font-weight: 700;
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

  .navbar-nav li.nav-item {
    margin-right: 10px;
  }

  .navbar-nav li.nav-item:last-child {
    margin-right: 0px;
  }

  .navbar-nav li.nav-item a.nav-link {
  color: #fff;
  font-size: 18px;
  text-transform: uppercase;
  font-weight: bold;
  text-decoration: none;
  transition: color 0.5s ease;
  border-radius: 200%;
  padding: 10px;
  border: 2px solid #2801b9; /* Tambahkan border dengan warna tertentu */
}

.navbar-nav li.nav-item a.nav-link:hover {
  color: #f39c12;
  background-color: transparent; /* Ubah latar belakang menjadi transparan saat hover */
}
  .sidebar {
    position: fixed;
    top: 100px; /* Atur jarak dari bagian atas */
    left: 0;
    bottom: 0;
    width: 290px;
    background-color: #fff;
    padding: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    overflow-y: auto; /* Biarkan konten scroll jika melebihi tinggi sidebar */
  }

  .sidebar ul {
    list-style: none;
    padding: 0px;
    margin: 0;
  }

  .sidebar li {
    margin-bottom: 10px;
    opacity: 0; /* Atur opasitas awal menjadi 0 */
    transform: translateY(-20px); /* Geser ke atas sedikit */
    transition: opacity 0.5s ease, transform 0.5s ease; /* Tambahkan transisi untuk opasitas dan transform */
  }

  .sidebar li a {
    text-decoration: none;
    color: #000;
    font-weight: bold;
    font-size: 18px;
    display: block;
    transition: color 0.3s ease; /* Tambahkan transisi warna */
  }

  .sidebar li a:hover {
    color: #f39c12;
  }

  /* Animasi untuk muncul */
  .sidebar li.show {
    opacity: 1;
    transform: translateY(0);
  }

  .content {
    margin-left: 250px; /* Sesuaikan jarak sesuai lebar sidebar */
    padding: 20px;
  }

  .content_container {
  background-color: #ffffff;
  padding: 17px;
  margin-bottom: 10px;
  border-radius: 10px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s ease;
}

.content_container:hover {
  transform: translateY(-5px);
}

.content_container h3 {
  margin-top: 0;
  font-size: 40px;
  color: #333333;
}

.content_container p {
  margin-bottom: 10px;
  color: #666666;
}

.content_container img {
  width: 100%;
  height: auto;
  border-radius: 5px;
  margin-bottom: 10px;
}

.content_container a {
  display: inline-block;
  padding: 10px 20px;
  background-color: #f39c12;
  color: #ffffff;
  text-decoration: none;
  border-radius: 5px;
  transition: background-color 0.3s ease;
}

.content_container a:hover {
  background-color: #e67e22;
}

</style>
</head>
<body>
  <div class="hero_area">
    <header class="header_section">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="index.html">
            <span>PESTA</span>
            <div class="navbar-collapse" id="">
              <div class="d-none d-lg-flex ml-auto flex-column flex-lg-row align-items-center mt-3">
                <ul class="navbar-nav mr-5">
                  <li class="nav-item mr-5"></li>
                  <li class="nav-item mr-1,5">
                    <a class="nav-link" href="index.php">Beranda</a>
                  </li>
                  <li class="nav-item mr-1,5">
                    <a class="nav-link" href="tentang.html">Tentang</a>
                  </li>
                  <li class="nav-item mr-1,5">
                    <a class="nav-link" href="tentang.html">Kelahiran</a>
                  </li>
                </ul>
              </div>
              <span class="s-1"></span>
              <span class="s-2"></span>
              <span class="s-3"></span>
            </div>
          </div>
        </nav>
      </div>
    </header>
    <section class="about_section layout_padding">
      <div class="container">
        <div class="card_detail-ox"></div>
        <div class="menu">
          <div class="sidebar">
            <ul>
              <li class="show"><a href="#" onclick="showContent('tertib_acara')">Tertib Acara</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_1')">1. Menjempuat Penggantin Perempuan</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_2')">2. Ibadah Pemberkatan</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_3')">3. Manjalo Tandok</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_4')">4. Paniaran Perempuan</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_5')">5. Panortoran</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_6')">6. Marsipanganon dan membagikan jambar</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_7')">8. Marhata</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_8')">7. Manjalo tumppak</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_9')">9. Manjalo titing marakup</a></li>
              <li class="show"><a href="#" onclick="showContent('menu_10')">10. Memberikan Ulos</a></li>
            </ul>
          </div>
          <div class="content">
            <div id="tertib_acara_content" class="content_container">
              <h3>Tertib Acara Pernikahan</h3>
            </div>
            <div id="menu_1_content" class="content_container">
              <p>1. Menjempuat Penggantin Perempuan Kerumahya untuk melakukan acara sebelum pemberkaran (jika tidak melakukan martuppol di tempat peremuan)</p>
              <a href="undangan/undangan.php">Undangan</a>
            </div>
           
            <div id="menu_5_content" class="content_container">
              <p></p>
            </div>
            <div id="menu_6_content" class="content_container">
              <p>6. Marsipanganon dan membagikan jambar      </p>
              <p>Marsipanganon merupakan acara makan bersama dalam tradisi pernikahan adat Batak. Acara ini 
              dianggap sebagai momen yang sangat penting untuk menguatkan hubungan keluarga dan mempererat ikatan antar kedua keluarga pasangan
              </p>
              <a href="jambar/jambar.php">Jambar</a>
            </div>
           
            <div id="menu_9_content" class="content_container">
              <p></p>
            </div>
            <div id="menu_10_content" class="content_container">
              <p></p>
              <a href="ulos/ulos.php">Ulos</a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <script>
    function showContent(contentId) {
      var contentContainers = document.querySelectorAll('.content_container');
      contentContainers.forEach(function (container) {
        if (container.id === contentId + '_content') {
          container.style.display = 'block';
        } else {
          container.style.display = 'none';
        }
      });
    }
  </script>
</body>
</html>
