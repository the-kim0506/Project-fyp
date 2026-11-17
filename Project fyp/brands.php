<?php include 'header.php'; ?>


<section class="brands">
<br><br>
  <h3 style="text-align: center;">List of Brands</h3>

  <div class="brand-grid">
    <!-- Bath & Body Works -->
    <div class="brand-card">
      <a href="https://www.bathandbodyworks.com.my" target="_blank">
        <img src="assets/images/logobw.png" alt="Bath & Body Works" class="brand-img">
		<p>
        <button class="btn-brand">Bath & Body Works</button>
      </a>
    </div>

    <!-- Zara -->
    <div class="brand-card">
      <a href="https://www.zara.com/my/" target="_blank">
        <img src="assets/images/logozara.png" alt="Zara" class="brand-img">
		<p>
        <button class="btn-brand">Zara</button>
      </a>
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
/* Grid container */
.brand-grid {
  display: flex;
  gap: 24px;
  flex-wrap: wrap;
  justify-content: center;
  margin: 30px auto;
  max-width: 800px;
}

/* Brand card */
.brand-card {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: space-between;
  background-color: #f8f8f8;
  padding: 20px;
  border-radius: 12px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
  width: 220px;
  min-height: 250px;
  text-align: center;
}

.brand-card:hover {
  transform: scale(1.05);
}

/* Brand image */
.brand-img {
  width: 120px;
  height: auto;
  margin-bottom: 16px;
  object-fit: contain;
}

/* Brand button */
.btn-brand {
  background-color: #6c5ce7;
  color: white;
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  font-size: 15px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

.btn-brand:hover {
  background-color: #a29bfe;
}
</style>

<?php include 'footer.php'; ?>






