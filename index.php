<?php
	include 'db.php';
	session_start();

	// Cek apakah user sudah login, jika tidak redirect ke login
	if (empty($_SESSION['login_user']) || empty($_SESSION['user_id'])) {
		echo '<script>window.location="login-user.php"</script>';
		exit;
	}

	$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
	$a = mysqli_fetch_object($kontak);

	// Nama user untuk ikon akun (jika login)
	$nama_pengguna = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Akun";

	// deteksi kolom diskon (aman jika kolom belum ada)
	$hasDiscountCol = false;
	$hasDiscountPriceCol = false;
	$col = mysqli_query($conn, "SHOW COLUMNS FROM tb_product LIKE 'product_discount'");
	if ($col && mysqli_num_rows($col) > 0) $hasDiscountCol = true;
	$col2 = mysqli_query($conn, "SHOW COLUMNS FROM tb_product LIKE 'product_discount_price'");
	if ($col2 && mysqli_num_rows($col2) > 0) $hasDiscountPriceCol = true;
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Warungrizqi</title>
	<link rel="stylesheet" type="text/css" href="css/style.css">
	<link href="https://fonts.googleapis.com/css2?family=Quicksand&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
	<style>
		/* Tambahan kecil untuk ikon akun */
		.icon-akun {
			width: 35px;
			height: 35px;
			border-radius: 50%;
			background: #fff;
			color: #43a047;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-weight: bold;
			font-size: 16px;
			cursor: pointer;
			transition: 0.3s;
			border: 1px solid #ccc;
		}
		.icon-akun:hover {
			background: #f1f8e9;
		}

		/* Emoji kategori */
		.kategori-emoji {
			font-size: 40px;
			display: block;
			margin-bottom: 5px;
		}

		/* tanda diskon */
		.product-badge {
			position: absolute;
			top: 10px;
			left: 10px;
			background: linear-gradient(90deg,#ff6b6b,#ff3b30);
			color: #fff;
			font-size: 12px;
			padding: 6px 8px;
			border-radius: 8px;
			font-weight: 700;
			box-shadow: 0 8px 20px rgba(0,0,0,0.08);
			z-index: 3;
		}
		.harga-old { text-decoration: line-through; color: #888; font-size: 13px; display:block; margin-top:6px; }
		.harga-new { color: #1976d2; font-weight:700; font-size:16px; margin-top:4px; display:block; }

	/* Tombol diskon */
	.btn-diskon {
			display: inline-block;
			padding: 18px 35px;
			background: linear-gradient(135deg, #ff6b6b 0%, #ff3b30 50%, #e74c3c 100%);
			color: #fff;
			text-decoration: none;
			border-radius: 30px;
			font-weight: 700;
			font-size: 18px;
			box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
			transition: all 0.4s ease;
			cursor: pointer;
			border: none;
			position: relative;
			overflow: hidden;
			animation: pulse 2s infinite;
		}
		.btn-diskon::before {
			content: '';
			position: absolute;
			top: 0;
			left: -100%;
			width: 100%;
			height: 100%;
			background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
			transition: left 0.5s;
		}
		.btn-diskon:hover::before {
			left: 100%;
		}
		.btn-diskon:hover {
			background: linear-gradient(135deg, #ff3b30 0%, #ff6b6b 50%, #c0392b 100%);
			transform: translateY(-3px) scale(1.05);
			box-shadow: 0 10px 30px rgba(255, 59, 48, 0.6);
			animation: none;
		}
		@keyframes pulse {
			0% { box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4); }
			50% { box-shadow: 0 6px 25px rgba(255, 107, 107, 0.6); }
			100% { box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4); }
		}
		.btn-diskon i {
			margin-right: 8px;
		}

		/* Section produk diskon */
		.diskon-section {
			display: none;
			margin-top: 20px;
			padding: 20px;
			background: rgba(255,255,255,0.05);
			border-radius: 15px;
			box-shadow: 0 8px 32px rgba(0,0,0,0.1);
			backdrop-filter: blur(10px);
			border: 1px solid rgba(255,255,255,0.1);
		}
		.diskon-section.show {
			display: block;
		}
		.diskon-section h3 {
			text-align: center;
			margin-bottom: 20px;
			color: #43a047;
			font-size: 24px;
		}

		/* Box kategori */
		.kategori-box {
			text-align: center;
			background: #fff;
			border: 1px solid #ddd;
			border-radius: 10px;
			padding: 20px;
			box-shadow: 0 2px 10px rgba(0,0,0,0.1);
			transition: 0.3s;
			cursor: pointer;
		}
		.kategori-box:hover {
			transform: translateY(-5px);
			box-shadow: 0 4px 20px rgba(0,0,0,0.15);
		}

		/* Modern Category Carousel */
		.kategori-carousel {
			position: relative;
			display: flex;
			justify-content: center;
			align-items: center;
			margin: 0 auto;
			max-width: 1200px;
		}
		.carousel-container {
			width: 100%;
			overflow: hidden;
			border-radius: 20px;
			background: linear-gradient(135deg, #43a047 0%, #66bb6a 100%);
			box-shadow: 0 8px 32px rgba(0,0,0,0.1);
		}
		.carousel-track {
			display: flex;
			gap: 0;
			transition: transform 0.4s ease;
		}
		.carousel-item {
			display: block;
			text-decoration: none;
			flex-shrink: 0;
			min-width: 200px;
			background: rgba(255,255,255,0.1);
			border-right: 1px solid rgba(255,255,255,0.2);
			transition: all 0.3s ease;
		}
		.carousel-item:last-child {
			border-right: none;
		}
		.carousel-item:hover {
			background: rgba(255,255,255,0.2);
			transform: translateY(-3px);
		}
		.item-content {
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			padding: 25px 15px;
			text-align: center;
		}
		.item-icon {
			font-size: 32px;
			margin-bottom: 8px;
			display: block;
		}
		.item-text {
			font-size: 14px;
			font-weight: 600;
			color: #333;
			font-family: 'Quicksand', sans-serif;
		}
		.carousel-nav {
			position: absolute;
			top: 50%;
			transform: translateY(-50%);
			background: rgba(255,255,255,0.9);
			border: none;
			width: 40px;
			height: 40px;
			border-radius: 50%;
			cursor: pointer;
			font-size: 18px;
			color: #666;
			transition: all 0.3s ease;
			box-shadow: 0 4px 15px rgba(0,0,0,0.1);
			z-index: 10;
		}
		.carousel-nav:hover {
			background: white;
			color: #1976d2;
			transform: translateY(-50%) scale(1.1);
			box-shadow: 0 6px 20px rgba(0,0,0,0.15);
		}
		.carousel-nav.prev {
			left: -20px;
		}
		.carousel-nav.next {
			right: -20px;
		}


	</style>
</head>
<body>
  <!-- animated layers -->
  <div class="stripes" aria-hidden="true"></div>
  <div class="bg-anim" aria-hidden="true">
    <span class="blob b1"></span>
    <span class="blob b2"></span>
    <span class="blob b3"></span>
  </div>

	<!-- header -->
	<header>
		<div class="container">
			<h1><a href="index.php">Warungrizqi</a></h1>
	<ul>
				<li><a href="produk.php">Produk</a></li>
				<li><a href="keranjang.php" class="btn-keranjang" style="margin-left:12px;">🛒 Keranjang</a></li>
				<li>
					<a href="profil-user.php" title="Akun">
						<div class="icon-akun"><?php echo strtoupper(substr($nama_pengguna, 0, 1)); ?></div>
					</a>
				</li>
			</ul>
		</div>
	</header>

	<!-- search -->
	<div class="search">
		<div class="container">
			<form action="produk.php">
				<input type="text" name="search" placeholder="Cari Produk">
				<input type="submit" name="cari" value="Cari Produk">
			</form>
		</div>
	</div>

	<!-- category -->
	<div class="section" style="padding: 20px 0;">
		<h3 style="text-align: center; margin-bottom: 20px;">Pilih Kategori</h3>
		<div class="kategori-carousel">
			<div class="carousel-container">
				<div class="carousel-track">
					<?php
						$kategori = mysqli_query($conn, "SELECT * FROM tb_category ORDER BY category_name ASC");
						$categories = [];
						if(mysqli_num_rows($kategori) > 0){
							while($k = mysqli_fetch_array($kategori)){
								$categories[] = $k;
							}
							for($i = 0; $i < 3; $i++){
								foreach($categories as $k){
									$nama = strtolower($k['category_name']);
									switch ($nama) {
										case 'handphone':
											$emoji = '📱';
											break;
										case 'monitor':
											$emoji = '🖥️';
											break;
										case 'ipad':
											$emoji = '📲';
											break;
										case 'laptop':
											$emoji = '💻';
											break;
										default:
											$emoji = '📦';
											break;
									}
					?>
						<a href="produk.php?kat=<?php echo $k['category_id'] ?>" class="carousel-item">
							<div class="item-content">
								<span class="item-icon"><?php echo $emoji; ?></span>
								<span class="item-text"><?php echo $k['category_name'] ?></span>
							</div>
						</a>
					<?php
								}
							}
						}else{ ?>
						<p>Kategori tidak ada</p>
					<?php } ?>
				</div>
			</div>
			<button class="carousel-nav next" onclick="scrollCarousel(1)">&#10095;</button>
		</div>
	</div>



	<!-- tombol diskon -->
	<div class="section" style="text-align: center; padding: 20px 0;">
		<button id="btn-diskon-toggle" class="btn-diskon"><i class="fas fa-tags"></i> Lihat Produk Diskon</button>
	</div>

	<!-- section produk diskon -->
	<div class="section diskon-section" id="diskon-section">
		<div class="container">
			<h3>Produk Diskon</h3>
			<?php
				$produk_diskon = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_status = 1 AND (product_discount > 0 OR product_discount_price > 0) ORDER BY product_id DESC");
				if(mysqli_num_rows($produk_diskon) > 0){
			?>
			<div class="box">
				<?php
					while($p = mysqli_fetch_array($produk_diskon)){
						$price = (float)$p['product_price'];
						$discountPrice = null;
						$badgeText = '';
						if (!empty($p['product_discount']) && $p['product_discount'] > 0) {
							$disc = (float)$p['product_discount'];
							$discountPrice = round($price * (1 - $disc / 100));
							$badgeText = '-' . (int)$disc . '%';
						} elseif (!empty($p['product_discount_price']) && $p['product_discount_price'] > 0) {
							$discountPrice = (float)$p['product_discount_price'];
							$badgeText = 'Diskon';
						}
				?>
				<a href="detail-produk.php?id=<?php echo $p['product_id']; ?>">
					<div class="col-4" style="position:relative;">
						<?php if ($badgeText): ?>
							<span class="product-badge"><?php echo htmlspecialchars($badgeText); ?></span>
						<?php endif; ?>
						<img src="produk/<?php echo htmlspecialchars($p['product_image']); ?>" alt="<?php echo htmlspecialchars($p['product_name']); ?>" style="width: 200px; height: 150px; object-fit: contain;">
						<div class="product-card-meta">
							<p class="nama"><?php echo htmlspecialchars(substr($p['product_name'], 0, 40)); ?></p>
							<?php if ($discountPrice !== null && $discountPrice < $price): ?>
								<span class="harga-old">Rp. <?php echo number_format($price); ?></span>
								<span class="harga-new">Rp. <?php echo number_format($discountPrice); ?></span>
							<?php else: ?>
								<p class="harga">Rp. <?php echo number_format($price); ?></p>
							<?php endif; ?>
							<p class="stok" style="margin: 4px 0; font-size: 12px; color: #666;">Stok: <?php echo isset($p['product_stock']) ? $p['product_stock'] : 0; ?></p>
						</div>
					</div>
				</a>
				<?php } ?>
			</div>
			<?php }else{ ?>
				<p>Tidak ada produk diskon saat ini</p>
			<?php } ?>
		</div>
	</div>

	<!-- semua produk -->
	<div class="section">
		<div class="container">
			<h3>Semua Produk</h3>
			<?php
				$produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_status = 1 ORDER BY product_id DESC LIMIT 8");
				if(mysqli_num_rows($produk) > 0){
			?>
			<div class="box">
				<?php
					while($p = mysqli_fetch_array($produk)){
						$price = (float)$p['product_price'];
						$discountPrice = null;
						$badgeText = '';
						if (!empty($p['product_discount']) && $p['product_discount'] > 0) {
							$disc = (float)$p['product_discount'];
							$discountPrice = round($price * (1 - $disc / 100));
							$badgeText = '-' . (int)$disc . '%';
						} elseif (!empty($p['product_discount_price']) && $p['product_discount_price'] > 0) {
							$discountPrice = (float)$p['product_discount_price'];
							$badgeText = 'Diskon';
						}
				?>
				<a href="detail-produk.php?id=<?php echo $p['product_id']; ?>">
					<div class="col-4" style="position:relative;">
						<?php if ($badgeText): ?>
							<span class="product-badge"><?php echo htmlspecialchars($badgeText); ?></span>
						<?php endif; ?>
						<img src="produk/<?php echo htmlspecialchars($p['product_image']); ?>" alt="<?php echo htmlspecialchars($p['product_name']); ?>" style="width: 200px; height: 150px; object-fit: contain;">
						<div class="product-card-meta">
							<p class="nama"><?php echo htmlspecialchars(substr($p['product_name'], 0, 40)); ?></p>
							<?php if ($discountPrice !== null && $discountPrice < $price): ?>
								<span class="harga-old">Rp. <?php echo number_format($price); ?></span>
								<span class="harga-new">Rp. <?php echo number_format($discountPrice); ?></span>
							<?php else: ?>
								<p class="harga">Rp. <?php echo number_format($price); ?></p>
							<?php endif; ?>
							<p class="stok" style="margin: 4px 0; font-size: 12px; color: #666;">Stok: <?php echo isset($p['product_stock']) ? $p['product_stock'] : 0; ?></p>
						</div>
					</div>
				</a>
				<?php } ?>
			</div>
			<?php }else{ ?>
				<p>Tidak ada produk</p>
			<?php } ?>
			<div style="text-align: center; margin-top: 20px;">
				<a href="produk.php" class="btn-diskon" style="padding: 15px 30px; font-size: 16px;">Lihat Selengkapnya</a>
			</div>
		</div>
	</div>

	<!-- footer -->
	<div class="footer">
		<div class="container">
			<h4>Alamat</h4>
			<p><?php echo $a->admin_address ?></p>

			<h4>Email</h4>
			<p><?php echo $a->admin_email ?></p>

			<h4>No. Hp</h4>
			<p><?php echo $a->admin_telp ?></p>
	<small>Copyright &copy; 2025 - WarungRizqi.</small>
		</div>
	</div>

	<script>
		let currentIndex = 0;
		let autoScroll;
		const track = document.querySelector('.carousel-track');
		const items = document.querySelectorAll('.carousel-item');
		const totalItems = items.length;
		const originalItems = totalItems / 3; // Since we duplicated 3 times
		const itemWidth = 200; // min-width from CSS

		function scrollCarousel(direction) {
			currentIndex += direction;

			// Handle infinite loop
			if (currentIndex < 0) {
				currentIndex = originalItems - 1;
			} else if (currentIndex >= originalItems) {
				currentIndex = 0;
			}

			// To make it seamless, always show from the middle set
			let displayIndex = currentIndex + originalItems;

			const translateX = -displayIndex * itemWidth;
			track.style.transform = `translateX(${translateX}px)`;
		}

		// Start auto-scroll
		function startAutoScroll() {
			autoScroll = setInterval(() => {
				scrollCarousel(1);
			}, 3000);
		}

		// Stop auto-scroll
		function stopAutoScroll() {
			clearInterval(autoScroll);
		}

		// Initialize auto-scroll
		startAutoScroll();

		// Pause auto-scroll on hover
		document.querySelector('.kategori-carousel').addEventListener('mouseenter', stopAutoScroll);
		document.querySelector('.kategori-carousel').addEventListener('mouseleave', startAutoScroll);



		// Toggle diskon section
		document.getElementById('btn-diskon-toggle').addEventListener('click', function() {
			const section = document.getElementById('diskon-section');
			section.classList.toggle('show');
			const button = this;
			if (section.classList.contains('show')) {
				button.innerHTML = '<i class="fas fa-times"></i> Sembunyikan Produk Diskon';
			} else {
				button.innerHTML = '<i class="fas fa-tags"></i> Lihat Produk Diskon';
			}
		});
	</script>
</body>
</html>
