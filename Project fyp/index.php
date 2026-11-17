<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sri Seroja Aromatics</title>

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      color: #222;
      background-color: #fff;
    }

    .hero-slideshow {
      position: relative;
      width: 100%;
      height: 90vh;
      overflow: hidden;
    }
    .slide {
      position: absolute;
      width: 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
      opacity: 0;
      transition: opacity 1.5s ease-in-out;
    }
    .slide.active {
      opacity: 1;
    }
    .overlay {
      position: absolute;
      inset: 0;
      background: rgba(0,0,0,0.4);
    }
    .hero-text {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      text-align: center;
      max-width: 700px;
      z-index: 2;
    }
    .brand-title {
      font-size: 3.5rem;
      font-weight: 800;
      letter-spacing: 2px;
      margin-bottom: 20px;
    }
    .brand-title span {
      color: #dcb0ff;
    }
    .hero-subtext {
      font-size: 1.4rem;
      font-weight: 600;
      text-align: center;
      background: transparent;
      color: #fff;
      margin-bottom: 35px;
    }
    .hero-buttons {
      display: flex;
      justify-content: center;
      gap: 15px;
    }

    /* Buttons */
    .btn-primary {
      background-color: #8e44ad;
      color: white;
      border: none;
      padding: 14px 26px;
      border-radius: 30px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .btn-primary:hover {
      background-color: #a76de1;
      transform: translateY(-2px);
    }
    .btn-outline {
      border: 2px solid white;
      color: white;
      padding: 14px 26px;
      border-radius: 30px;
      font-weight: 600;
      background: transparent;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .btn-outline:hover {
      background: white;
      color: #6a11cb;
      transform: translateY(-2px);
    }

    /* WHY US */
    .why-us {
      background: #fff;
      padding: 80px 20px;
      text-align: center;
    }
    .why-us h2 {
      color: #4a148c;
      font-weight: 700;
      margin-bottom: 50px;
    }
    .why-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 25px;
      justify-content: center;
    }
    .why-card {
      background: #fafafa;
      border-radius: 14px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
      padding: 35px 25px;
      flex: 1 1 220px;
      max-width: 260px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .why-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }
    .why-card i {
      font-size: 38px;
      color: #6c5ce7;
      margin-bottom: 15px;
    }

    /* Fragrance Types */
    .fragrance-type {
      padding: 80px 20px;
      text-align: center;
      background: #f8f6ff;
    }
    .fragrance-type h2 {
      color: #4a148c;
      font-weight: 700;
      margin-bottom: 30px;
    }
    .fragrance-grid {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
      justify-content: center;
      margin-bottom: 25px;
    }
    .btn-shop {
      background-color: #6c5ce7;
      color: white;
      padding: 14px 24px;
      border: none;
      border-radius: 10px;
      font-size: 15px;
      cursor: pointer;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }
    .btn-shop:hover {
      background-color: #a29bfe;
      transform: scale(1.05);
    }
    .btn-start {
      background-color: #00cec9;
      color: white;
      padding: 14px 28px;
      border: none;
      border-radius: 30px;
      font-weight: bold;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .btn-start:hover {
      background-color: #81ecec;
      transform: scale(1.05);
    }
	
	

    /* Collection */
    .collection {
      padding: 80px 20px;
      text-align: center;
      background: #fff;
    }
    .collection h2 {
      color: #4a148c;
      font-weight: 700;
      margin-bottom: 40px;
    }
    .card-collection {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 25px;
    }
    .card {
      border: none;
      border-radius: 15px;
      overflow: hidden;
      background: #fff;
      box-shadow: 0 5px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s ease;
      width: 15rem;
    }
    .card:hover {
      transform: scale(1.05);
    }
    .card img {
      width: 100%;
      height: 220px;
      object-fit: cover;
    }
    .card-body {
      padding: 15px;
    }
    .card-body h5 {
      font-weight: 600;
      color: #4a148c;
      margin-bottom: 8px;
    }
    .card-body p {
      color: #666;
      font-size: 0.95rem;
    }
    header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 999;
        padding: 15px 30px;
        color: white;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }	
  </style>
</head>

<body>

  <main>
    <!-- ========== HERO SLIDESHOW ========== -->
    <section class="hero-slideshow">
      <div class="slide fade" style="background-image: url('assets/images/slide1.jpeg');">
        <div class="overlay"></div>
        <div class="hero-text">
          <h1 class="brand-title">SRI SEROJA<br><span>AROMATICS</span></h1>
          <p class="hero-subtext">Discover authentic luxury fragrances for every personality.</p>
          <div class="hero-buttons">
            <button id="btnNewArrivals" class="btn-primary">Shop New Arrivals</button>
            <button id="btnExploreBrands" class="btn-outline">Explore Brands</button>
          </div>
        </div>
      </div>

      <div class="slide fade" style="background-image: url('assets/images/slide2.jpeg');">
        <div class="overlay"></div>
        <div class="hero-text">
          <h1 class="brand-title">Elegance In Every Bottle</h1>
          <p class="hero-subtext">Curated originals from iconic perfume houses — shipped across Malaysia.</p>
          <div class="hero-buttons">
            <button id="btnNewArrivals2" class="btn-primary">Discover Now</button>
          </div>
        </div>
      </div>

      <div class="slide fade" style="background-image: url('assets/images/slide3.jpeg');">
        <div class="overlay"></div>
        <div class="hero-text">
          <h1 class="brand-title">Your Signature Scent Awaits</h1>
          <p class="hero-subtext">Indulge in the essence of sophistication and style.</p>
          <div class="hero-buttons">
            <button id="btnExploreBrands2" class="btn-outline">Explore Brands</button>
          </div>
        </div>
      </div>
    </section>

    <!-- ========== WHY US ========== -->
    <section class="why-us">
      <h2>Why Shop With Us?</h2>
      <div class="why-grid">
        <div class="why-card"><i class="fa-solid fa-certificate"></i><h5>Authentic Fragrances</h5><p>We guarantee 100% authenticity or your money back.</p></div>
        <div class="why-card"><i class="fa-solid fa-truck-fast"></i><h5>Fast & Safe Delivery</h5><p>Carefully packed and shipped across Malaysia.</p></div>
        <div class="why-card"><i class="fa-solid fa-gift"></i><h5>Seroja Rewards</h5><p>Earn points with every purchase and redeem exclusive gifts.</p></div>
        <div class="why-card"><i class="fa-solid fa-heart"></i><h5>Customer Satisfaction</h5><p>Rated 5 stars for exceptional service and packaging.</p></div>
      </div>
    </section>

    <!-- ========== FRAGRANCE TYPES ========== -->
    <section class="fragrance-type">
      <h2>Fragrance Types</h2>
      <div class="fragrance-grid">
        <a href="shops.php"><button class="btn-shop">Eau De Toilette</button></a>
        <a href="shops.php"><button class="btn-shop">Eau De Parfum</button></a>
        <a href="shops.php"><button class="btn-shop">Bodymist</button></a>
        <a href="shops.php"><button class="btn-shop">Colognemist</button></a>
      </div>
      <div class="fragrance-cta">
        <a href="shops.php"><button class="btn-start">Start Shopping</button></a>
      </div>
    </section>

    <!-- ========== NEW ARRIVALS ========== -->
    <section class="collection">
      <h2>New Arrivals</h2>
      <div class="card-collection">
        <div class="card">
          <img src="assets/images/new1.jpg" alt="Perfume 1">
          <div class="card-body">
            <h5>Ocean</h5>
            <p>A refreshing, masculine scent inspired by the deep blue sea.</p>
          </div>
        </div>
        <div class="card">
          <img src="assets/images/new2.jpg" alt="Perfume 2">
          <div class="card-body">
            <h5>Navy Black</h5>
            <p>A bold, modern fragrance for men with a woody, fresh character.</p>
          </div>
        </div>
        <div class="card">
          <img src="assets/images/new4.jpg" alt="Perfume 3">
          <div class="card-body">
            <h5>Blue Spirit</h5>
            <p>A warm fragrance with hints of spice — perfect for evening wear.</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <script>
    let slides = document.querySelectorAll(".slide");
    let index = 0;

    function showSlide() {
      slides.forEach((slide, i) => {
        slide.classList.remove("active");
        if (i === index) slide.classList.add("active");
      });
      index = (index + 1) % slides.length;
    }
    showSlide();
    setInterval(showSlide, 4000);

    // Buttons redirect
    document.getElementById("btnNewArrivals").onclick = () => location.href = "shops.php";
    document.getElementById("btnExploreBrands").onclick = () => location.href = "brands.php";
    document.getElementById("btnNewArrivals2").onclick = () => location.href = "shops.php";
    document.getElementById("btnExploreBrands2").onclick = () => location.href = "brands.php";
  </script>

</body>
</html>

<?php include 'footer.php'; ?>
