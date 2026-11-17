<?php
session_start();

// ✅ Connect to MySQL (phpMyAdmin)
$conn = mysqli_connect("localhost", "root", "", "sri_seroja");
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// ✅ Static products array
$products = [
    ["id"=>1,"name"=>"Sea Salt Coast","type"=>"Bodymist","gender"=>"Men","size"=>"236ml","price"=>130,"image"=>"sea.jpg"],
    ["id"=>2,"name"=>"Lost in Santal","type"=>"Bodymist","gender"=>"Men","size"=>"236ml","price"=>130,"image"=>"lostinsantal.jpg"],
    ["id"=>3,"name"=>"Ocean","type"=>"Colognemist","gender"=>"Men","size"=>"236ml","price"=>130,"image"=>"ocean.jpg"],
    ["id"=>4,"name"=>"Noir","type"=>"Colognemist","gender"=>"Men","size"=>"236ml","price"=>130,"image"=>"noir.jpg"],
    ["id"=>5,"name"=>"Into the Night","type"=>"Bodymist","gender"=>"Men","size"=>"236ml","price"=>130,"image"=>"into.jpg"],
    ["id"=>6,"name"=>"Hello Beautiful","type"=>"Bodymist","gender"=>"Women","size"=>"236ml","price"=>130,"image"=>"hello.jpg"],
    ["id"=>7,"name"=>"Champagne Toast","type"=>"Bodymist","gender"=>"Women","size"=>"236ml","price"=>130,"image"=>"champagne.jpg"],
    ["id"=>8,"name"=>"At The Beach","type"=>"Bodymist","gender"=>"Women","size"=>"236ml","price"=>130,"image"=>"atthebeach.jpg"],
    ["id"=>9,"name"=>"Japanese Cherry Blossom","type"=>"Bodymist","gender"=>"Women","size"=>"236ml","price"=>130,"image"=>"japanese.jpg"],
    ["id"=>10,"name"=>"Chasing Fireflies","type"=>"Bodymist","gender"=>"Women","size"=>"236ml","price"=>130,"image"=>"chasing.jpg"],
    ["id"=>11,"name"=>"Luminous","type"=>"Bodymist","gender"=>"Women","size"=>"236ml","price"=>130,"image"=>"luminous.jpg"],
    ["id"=>12,"name"=>"Man Blue Spirit","type"=>"Eau De Toilette","gender"=>"Men","size"=>"236ml","price"=>399,"image"=>"blue.jpg"],
    ["id"=>13,"name"=>"Man Gold","type"=>"Eau De Toilette","gender"=>"Men","size"=>"90ml","price"=>399,"image"=>"man.jpg"],
    ["id"=>14,"name"=>"Man 800 Black","type"=>"Eau De Toilette","gender"=>"Men","size"=>"90ml","price"=>399,"image"=>"zara800black.jpg"],
    ["id"=>15,"name"=>"Navy Black","type"=>"Eau De Toilette","gender"=>"Men","size"=>"90ml","price"=>399,"image"=>"navy-black.jpg"],
    ["id"=>16,"name"=>"Zara Wonder Rose","type"=>"Eau De Toilette","gender"=>"Women","size"=>"90ml","price"=>299,"image"=>"wonder-rose.jpg"],
    ["id"=>17,"name"=>"Zara Violet Blossom","type"=>"Eau De Parfum","gender"=>"Women","size"=>"90ml","price"=>299,"image"=>"violet-blossom.jpg"],
    ["id"=>18,"name"=>"Zara Gardenia","type"=>"Eau De Parfum","gender"=>"Women","size"=>"90ml","price"=>299,"image"=>"gardenia.jpg"],
    ["id"=>19,"name"=>"Zara Orchid Bloom","type"=>"Eau De Toilette","gender"=>"Women","size"=>"90ml","price"=>299,"image"=>"orchid.jpg"],
];

// ✅ Filters
$typeFilter   = $_GET['type'] ?? '';
$genderFilter = $_GET['gender'] ?? '';
$sizeFilter   = $_GET['size'] ?? '';

// ✅ Apply filters
$filtered = array_filter($products, function ($p) use ($typeFilter, $genderFilter, $sizeFilter) {
    return (!$typeFilter   || strcasecmp($p['type'], $typeFilter) === 0)
        && (!$genderFilter || strcasecmp($p['gender'], $genderFilter) === 0)
        && (!$sizeFilter   || strcasecmp($p['size'], $sizeFilter) === 0);
});

include 'header.php';
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Kedai Haruman - Sri Seroja</title>
<style>
body {
  font-family: 'Poppins', sans-serif;
  background-color: #f9f6ff;
  margin: 0;
  padding: 0;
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

/* 🌸 FILTER BOX DESIGN */
.filters {
  max-width: 850px;
  margin: 30px auto;
  background: #ffffff;
  border-radius: 20px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
  padding: 25px 30px;
  text-align: center;
}

.filter-row {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
  margin-bottom: 15px;
}

.filters label {
  font-weight: 500;
  color: #4b0082;
  display: flex;
  flex-direction: column;
  align-items: flex-start;
}

.filters select {
  margin-top: 6px;
  padding: 8px 10px;
  border-radius: 8px;
  border: 1px solid #ddd;
  font-size: 15px;
  width: 180px;
}

.filter-btn {
  background-color: #7c3aed;
  color: white;
  border: none;
  padding: 10px 40px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s;
  font-size: 16px;
}

.filter-btn:hover {
  background-color: #6d28d9;
  transform: translateY(-2px);
}

/* 🛍️ PRODUCT GRID */
.products {
  text-align: center;
  margin: 40px auto;
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 25px;
}

.product {
  background: white;
  border: 1px solid #eee;
  border-radius: 15px;
  padding: 15px;
  width: 230px;
  box-shadow: 0 5px 10px rgba(0,0,0,0.05);
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.product:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

.product img {
  width: 160px;
  height: 200px;
  object-fit: cover;
  border-radius: 12px;
}

.product h3 {
  margin-top: 10px;
  color: #4b0082;
}

.product p {
  margin: 5px 0;
  color: #333;
}
.product p {
  text-align: center;
  width: 100%;
}


/* 💜 CART BUTTON */
button.add-to-cart {
  background-color: #7c3aed;
  color: white;
  border: none;
  padding: 10px 15px;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.3s;
  width: 100%;
}

button.add-to-cart:hover {
  background-color: #6d28d9;
  transform: scale(1.03);
}
promo-banner {
	text: center;
}
.promo-banner {
  background: linear-gradient(to right, #fbc2eb, #a6c1ee); /* contoh gradient lembut */
  color: #4a148c; /* ungu gelap */
  text-align: center; /* centerkan teks */
  padding: 6px 6px;
  font-size: 1rem;
  font-weight: 500;
  border-radius: 4px;
  margin: 6px auto;
  max-width: 1200px;
  line-height: 0.60;
  white-space: pre-line; /* supaya baris baru ikut teks */
}


</style>
</head>
<body>

<!-- 🌸 Filter Section -->
<div class="promo-banner">
<br>
  <p>💜 Haruman bukan sekadar bau, ia adalah kenangan yang hidup dalam setiap semburan<br> 
  ✨ Setiap haruman kami dicipta <br>
  untuk membangkitkan rasa yakin, tenang dan anggun dalam diri anda.</p>
</div>

<div class="filters">
  <form method="get">
    <div class="filter-row">
      <label>Jenis Haruman:
        <select name="type">
          <option value="">Semua</option>
          <option value="Eau De Parfum" <?= $typeFilter == 'Eau De Parfum' ? 'selected' : '' ?>>Eau De Parfum</option>
          <option value="Eau De Toilette" <?= $typeFilter == 'Eau De Toilette' ? 'selected' : '' ?>>Eau De Toilette</option>
          <option value="Bodymist" <?= $typeFilter == 'Bodymist' ? 'selected' : '' ?>>Bodymist</option>
          <option value="Colognemist" <?= $typeFilter == 'Colognemist' ? 'selected' : '' ?>>Colognemist</option>
        </select>
      </label>

      <label>Jantina:
        <select name="gender">
          <option value="">Semua</option>
          <option value="Men" <?= $genderFilter == 'Men' ? 'selected' : '' ?>>Lelaki</option>
          <option value="Women" <?= $genderFilter == 'Women' ? 'selected' : '' ?>>Wanita</option>
        </select>
      </label>

      <label>Saiz:
        <select name="size">
          <option value="">Semua</option>
          <option value="90ml" <?= $sizeFilter == '90ml' ? 'selected' : '' ?>>90ml</option>
          <option value="236ml" <?= $sizeFilter == '236ml' ? 'selected' : '' ?>>236ml</option>
        </select>
      </label>
    </div>
    <button type="submit" class="filter-btn">Tapis</button>
  </form>
</div>

<!-- 🛍️ Product List -->
<div class="products">
<?php if ($filtered): ?>
    <?php foreach ($filtered as $product): ?>
        <div class="product">
            <img src="assets/images/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
            <h3><?= htmlspecialchars($product['name']) ?></h3>
            <p><strong>Jenis:</strong> <?= htmlspecialchars($product['type']) ?></p>
            <p><strong>Harga:</strong> RM<?= number_format($product['price'], 2) ?></p>
            <button class="add-to-cart"
                    data-id="<?= $product['id'] ?>"
                    data-name="<?= htmlspecialchars($product['name']) ?>"
                    data-price="<?= $product['price'] ?>">Tambah ke Troli</button>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>Tiada produk dijumpai.</p>
<?php endif; ?>
</div>

<script>
document.querySelectorAll('.add-to-cart').forEach(btn => {
  btn.addEventListener('click', async () => {
    const fd = new FormData();
    fd.append('id', btn.dataset.id);
    fd.append('name', btn.dataset.name);
    fd.append('price', btn.dataset.price);
    const res = await fetch('cart_action.php', { method: 'POST', body: fd });
    alert(await res.text());
  });
});
</script>

</body>
</html>

<?php include 'footer.php'; ?>



