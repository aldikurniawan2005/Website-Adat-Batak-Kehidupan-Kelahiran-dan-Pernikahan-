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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f9f9f9;
      color: #333;
    }

    .about_img-box {
      width: 200px;
      height: 200px;
      border-radius: 50%;
      overflow: hidden;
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
      font-weight: 700;
    }

    .card_detail-ox h4,
    .card_detail-ox p {
      color: black;
    }

    .comment-form {
      margin-top: 40px;
      padding: 40px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 500px;
    }

    .comment-form h3 {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 20px;
      color: #333;
      text-align: center;
    }

    .comment-form .form-group {
      margin-bottom: 20px;
    }

    .comment-form .form-control {
      border: none;
      border-radius: 30px;
      padding: 15px;
      font-size: 16px;
      transition: background-color 0.3s, box-shadow 0.3s;
      width: 100%;
      box-sizing: border-box;
      background-color: #fff;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .comment-form .form-control:focus {
      background-color: #fff;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
    }

    .comment-form label {
      display: block;
      font-weight: bold;
      margin-bottom: 10px;
    }

    .comment-form .btn-submit {
      background-color: #007bff;
      color: #fff;
      border: none;
      border-radius: 30px;
      padding: 15px 30px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.3s, box-shadow 0.3s;
      width: 100%;
      box-sizing: border-box;
    }

    .comment-form .btn-submit:hover {
      background-color: #0056b3;
      box-shadow: 0 0 20px rgba(0, 123, 255, 0.3);
    }

    .comment-form .confirmation-message {
      display: none;
      margin-top: 20px;
      font-size: 16px;
      color: green;
      text-align: center;
    }

    .video-container {
      display: flex;
      justify-content: center;
      align-items: center;
      width: 100%;
      max-width: 500px;
      margin-top: 20px;
    }

    .video-container iframe {
      width: 100%;
      height: 300px;
      border-radius: 10px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    }

    .comment-section {
      display: flex;
      align-items: center;
      justify-content: space-around;
      margin-top: 50px;
      padding: 20px;
    }

    @media (max-width: 768px) {
      .comment-section {
        flex-direction: column;
      }

      .comment-form {
        max-width: 100%;
        margin-bottom: 20px;
      }

      .video-container {
        width: 100%;
      }
    }

    .comments-list {
      margin-top: 20px;
      padding: 0;
      list-style: none;
    }

    .comments-list li {
      background-color: #fff;
      padding: 10px;
      margin-bottom: 10px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .comments-list li strong {
      display: block;
      font-weight: bold;
    }
    .footer_section {
  background-color: #333;
  color: #fff;
  padding: 20px 0;
}

.footer_section .container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 15px;
}

.footer_section p {
  text-align: center;
  margin: 0;
  font-size: 14px;
}

.footer_section a {
  color: #f39c12;
  text-decoration: none;
}

.footer_section a:hover {
  text-decoration: underline;
}

.reference_section {
  margin-top: 20px;
}

.reference_section h4 {
  text-align: center;
  font-size: 18px;
  margin-bottom: 10px;
}

.reference_section ul {
  list-style: none;
  padding: 0;
}

.reference_section ul li {
  margin: 5px 0;
}

.reference_section ul li a {
  display: block;
  padding: 10px;
  background-color: #444;
  border-radius: 5px;
  transition: background-color 0.3s;
}

.reference_section ul li a:hover {
  background-color: #555;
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
  </style>
</head>

<body>
  <div class="hero_area">
    <header class="header_section">
      <div class="container-fluid">
        <nav class="navbar navbar-expand-lg custom_nav-container">
          <a class="navbar-brand" href="index.html">
            <span class="title-right">KEHIDUPAN</span>
            <div class="navbar-collapse" id="">
              <div class="d-none d-lg-flex ml-auto flex-column flex-lg-row align-items-center mt-3">
                <ul class="navbar-nav mr-5">
                  <li class="nav-item mr-5">
                  </a>
                  </li>
                  <li class="nav-item mr-1,5">
                    <a class="nav-link" href="kelahiran.php">Kelahiran</a>
                  </li>
                  <li class="nav-item mr-1,5">
                    <a class="nav-link" href="pernikahan.php">Pernikahan</a>
                  </li>
                </ul>
              </div>
              <span class="s-1"> </span>
              <span class="s-2"> </span>
              <span class="s-3"> </span>
              </button>
            </div>
          </div>
            <div class="custom_menu-btn">
              <span class="s-1"> </span>
              <span class="s-2"> </span>
              <span class="s-3"> </span>
            </div>
            <div id="myNav" class="overlay">
              <div class="overlay-content">
                <a href="index.html"></a>
              </div>
            </div>
          </a>
        </nav>
      </div>
    </header>
  </div>

  <section class="about_section layout_padding">
    <div class="container">
      <div class="card_detail-ox"></div>
      <h2 class="text-uppercase" data-aos="fade-up">
        KEHIDUPAN DALAM ADAT BATAK
      </h2>
    </div>

    <div class="container">
      <div class="about_card-container layout_padding2-top">
        <div class="about_card" data-aos="fade-right">
          <div class="about-detail">
            <div class="about_img-container">
              <a href="kelahiran.php">
                <div class="about_img-box">
                  <img src="images/kelahiran.png" alt="Kelahiran" />
                </div>
              </a>
            </div>
            <div class="card_detail-ox">
              <h4>
                KELAHIRAN
              </h4>
              <p>
                Untuk menyambut kelahiran anak masyarakat Batak Toba memiliki melaksanakan tradisi Mamoholi. Tradisi
                Mamoholi merupakan tradisi manomu-nomu (menyambut kedatangan atau kelahiran anak).
              </p>
            </div>
          </div>
        </div>

        <div class="about_card" data-aos="fade-left">
          <div class="about-detail">
            <div class="about_img-container">
              <a href="pernikahan.php">
                <div class="about_img-box">
                  <img src="images/kawin.jpg" alt="Pernikahan" />
                </div>
              </a>
            </div>
            <div class="card_detail-ox">
              <h4>
                PERNIKAHAN
              </h4>
              <p>
                Perkawinan adat Batak Toba adalah salah satu upacara ritual adat Batak Toba. Dalam adat Batak Toba,
                penyatuan dua orang dari anggota masyarakat melalui perkawinan tak bisa dilepaskan dari kepentingan
                kelompok masyarakat bersangkutan.
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
 
<section class="comment-section" data-aos="fade-up" data-aos-offset="200" data-aos-duration="1000">
  <div class="comment-form">
    <h3>Tinggalkan Komentar</h3>
    <form id="commentForm">
      <div class="form-group">
        <label for="name">Nama:</label>
        <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama Anda" required>
      </div>
      <div class="form-group">
        <label for="comment">Komentar:</label>
        <textarea class="form-control" id="comment" name="comment" rows="5" placeholder="Masukkan komentar Anda" required></textarea>
      </div>
      <button type="submit" class="btn btn-submit">Kirim</button>
      <p class="confirmation-message" id="confirmationMessage">Komentar Anda telah dikirimkan!</p>
    </form>
  </div>

  <div class="video-container">
    <iframe 
      src="https://www.youtube.com/embed/bBednLWc1Q0" 
      frameborder="0" 
      allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
      allowfullscreen>
    </iframe>
  </div>
</section>
<br><br>
<section class="footer_section">
<section class="footer_section" data-aos="fade-up">
  <div class="container">
    <h4>&copy; 2024 Proyek Akhir Kehidupan Dalam Adat Batak | Proyek Akhir </a> | Syarat dan Ketentuan</a></h4>
    <section class="footer_section" data-aos="fade-up">
    <div class="reference_section">
      <h4>Referensi:</h4>
      <ul>
        <li><a href="https://paradabloog.blogspot.com/2021/02/umpasa-untuk-acara-malua-atau-lepas-sidi.html#google_vignette">https://paradabloog.blogspot.com/2021/02/umpasa-untuk-acara-malua-atau-lepas-sidi.html#google_vignette</a></li>
        <li><a href="https://paradabloog.blogspot.com/2021/02/umpasa-untuk-acara-malua-atau-lepas-sidi.html#google_vignette">https://paradabloog.blogspot.com/2021/02/umpasa-untuk-acara-malua-atau-lepas-sidi.html#google_vignette</a></li>
        <li><a href="https://paradabloog.blogspot.com/2021/02/umpasa-untuk-acara-malua-atau-lepas-sidi.html#google_vignette">https://paradabloog.blogspot.com/2021/02/umpasa-untuk-acara-malua-atau-lepas-sidi.html#google_vignette</a></li>
        <li><a href="https://paradabloog.blogspot.com/2021/02/umpasa-untuk-acara-malua-atau-lepas-sidi.html#google_vignette">https://paradabloog.blogspot.com/2021/02/umpasa-untuk-acara-malua-atau-lepas-sidi.html#google_vignette</a></li>
        <li><a href="https://www.tobatabo.com/2144+ini-dia-umpasa-ni-halak-batak-saat-melakukan-acara-pandidion.htm">https://www.tobatabo.com/2144+ini-dia-umpasa-ni-halak-batak-saat-melakukan-acara-pandidion.htm</a></li>
        <li><a href="https://www.scribd.com/document/677259503/Ruhut-Ni-Jambar-Dohot-Parjambaran-Adat-Batak-Toba">https://www.scribd.com/document/677259503/Ruhut-Ni-Jambar-Dohot-Parjambaran-Adat-Batak-Toba</a></li>
        <li>Raja Parhata</li>
        <li>Op Ruvan Napitupulu</li>
        <li>Op Risky Napitupulu</li>
      </ul>
    </div>
  </div>
</section>


    </div>
  </div>
</section>


<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
  AOS.init();

  document.addEventListener("DOMContentLoaded", function () {
    const commentForm = document.getElementById('commentForm');
    const confirmationMessage = document.getElementById('confirmationMessage');

    commentForm.addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(commentForm);

      fetch('save_comment.php', {
        method: 'POST',
        body: formData
      })
      .then(response => response.text())
      .then(data => {
        confirmationMessage.style.display = 'block';
        setTimeout(() => {
          confirmationMessage.style.display = 'none';
        }, 3000);
        commentForm.reset();
      })
      .catch(error => console.error('Error:', error));
    });
  });
</script>

</body>

</html>
