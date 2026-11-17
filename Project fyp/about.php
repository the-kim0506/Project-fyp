<?php include 'header.php'; ?>

<section class="aboutus-section">
  <div class="About Us">
    <h2>About Us</h2>
	<br>
    <p class="tagline">“Fragrance is memory — we deliver it with care.”</p>
  </div>

  <div class="aboutus-content">
    <div class="aboutus-text">
      <h3>Our Story</h3>
      <p>Sri Seroja Aromatics was founded to make authentic, great-smelling fragrances accessible to everyone in Malaysia. We carefully source, store, and ship perfumes and bodymists so they arrive as intended by the perfumers.</p>

      <ul class="aboutus-values">
        <li><strong>🌸 Authenticity:</strong> 100% genuine products, no replicas.</li>
        <li><strong>📦 Careful Packaging:</strong> Cold-chain storage & secure delivery.</li>
        <li><strong>🚚 Free Shipping:</strong> Orders above RM300 across Malaysia.</li>
      </ul>
    </div>

    <div class="aboutus-image">
      <img src="assets/images/store.jpg" alt="Fragrance Display">
    </div>
  </div>
</section>

<style>
 body {
    font-family: 'Poppins', 'Segoe UI', sans-serif;
    background-color: #fdfdfd;
    margin: 0;
    color: #333;
    line-height: 1.6;
    background-image: url("assets/images/background1.jpeg");
	background-size: cover;       /* Isi penuh skrin */
    background-repeat: no-repeat; /* Jangan ulang gambar */
    background-position: center;  /* Pusatkan gambar */
    background-attachment: fixed; /* Kekalkan gambar semasa scroll */
   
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

.aboutus-section {
  padding: 40px 20px;
  background-color: #fdf6f8;
  font-family: 'Segoe UI', sans-serif;
}


.tagline {
  font-style: italic;
  font-size: 18px;
}

.aboutus-content {
  display: flex;
  flex-wrap: wrap;
  gap: 30px;
  justify-content: center;
  align-items: center;
}

.aboutus-text {
  flex: 1;
  min-width: 280px;
  max-width: 500px;
}

.aboutus-text h3 {
  font-size: 24px;
  margin-bottom: 15px;
  color: #2d3436;
}

.aboutus-text p {
  line-height: 1.6;
  margin-bottom: 20px;
}

.aboutus-values {
  list-style: none;
  padding-left: 0;
}

.aboutus-values li {
  margin-bottom: 10px;
  font-size: 16px;
}

.aboutus-image {
  flex: 1;
  min-width: 260px;
  max-width: 320px;
  text-align: center;
}

.aboutus-image img {
  width: 70%;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>

<?php include 'footer.php'; ?>

