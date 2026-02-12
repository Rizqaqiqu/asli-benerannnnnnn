<?php 
	error_reporting(0);
	include 'db.php';
	$kontak = mysqli_query($conn, "SELECT admin_telp, admin_email, admin_address FROM tb_admin WHERE admin_id = 1");
	$a = mysqli_fetch_object($kontak);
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

		/* Theme Toggle Button */
		.theme-toggle {
			background: none;
			border: none;
			color: #43a047;
			font-size: 18px;
			cursor: pointer;
			padding: 10px;
			border-radius: 50%;
			transition: 0.3s;
		}
		.theme-toggle:hover {
			background: rgba(67, 160, 71, 0.1);
		}


	</style>
</head>
<body>
	<!-- header -->
	<header>
		<div class="container">
			<h1><a href="index.php">Warungrizqi</a></h1>
			<ul>
				<li><a href="produk.php">Produk</a></li>
			</ul>

		</div>
	</header>

	<!-- search -->
	<div class="search">
		<div class="container">
			<form action="produk.php">
				<input type="text" name="search" placeholder="Cari Produk" value="<?php echo $_GET['search'] ?>">
				<input type="hidden" name="kat" value="<?php echo $_GET['kat'] ?>">
				<input type="submit" name="cari" value="Cari Produk">
			</form>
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
				<a href="detail-produk.php?id=<?php echo $p['product_id'] ?>">
					<div class="col-4" style="position:relative;">
						<?php if ($badgeText): ?>
							<span class="product-badge"><?php echo htmlspecialchars($badgeText); ?></span>
						<?php endif; ?>
						<img src="produk/<?php echo $p['product_image'] ?>" style="width: 200px; height: 150px; object-fit: contain;">
						<p class="nama"><?php echo substr($p['product_name'], 0, 30) ?></p>
						<?php if ($discountPrice !== null && $discountPrice < $price): ?>
							<span class="harga-old">Rp. <?php echo number_format($price); ?></span>
							<span class="harga-new">Rp. <?php echo number_format($discountPrice); ?></span>
						<?php else: ?>
							<p class="harga">Rp. <?php echo number_format($price) ?></p>
						<?php endif; ?>
						<p class="stok" style="margin: 4px 0; font-size: 12px; color: #666;">Stok: <?php echo isset($p['product_stock']) ? $p['product_stock'] : 0; ?></p>
					</div>
				</a>
				<?php } ?>
			</div>
			<?php }else{ ?>
				<p>Tidak ada produk diskon saat ini</p>
			<?php } ?>
		</div>
	</div>

	<!-- new product -->
	<div class="section">
		<div class="container">
			<h3>Produk</h3>
			<div class="box">
				<?php
					$where = "";
					if($_GET['search'] != '' || $_GET['kat'] != ''){
						$where = "AND product_name LIKE '%".$_GET['search']."%' AND category_id LIKE '%".$_GET['kat']."%' ";
					}

					$produk = mysqli_query($conn, "SELECT * FROM tb_product WHERE product_status = 1 $where ORDER BY product_id DESC");
					if(mysqli_num_rows($produk) > 0){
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
					<a href="detail-produk.php?id=<?php echo $p['product_id'] ?>">
						<div class="col-4" style="position:relative;">
							<?php if ($badgeText): ?>
								<span class="product-badge"><?php echo htmlspecialchars($badgeText); ?></span>
							<?php endif; ?>
							<img src="produk/<?php echo $p['product_image'] ?>" style="width: 200px; height: 150px; object-fit: contain;">
							<p class="nama"><?php echo substr($p['product_name'], 0, 30) ?></p>
							<?php if ($discountPrice !== null && $discountPrice < $price): ?>
								<span class="harga-old">Rp. <?php echo number_format($price); ?></span>
								<span class="harga-new">Rp. <?php echo number_format($discountPrice); ?></span>
							<?php else: ?>
								<p class="harga">Rp. <?php echo number_format($price) ?></p>
							<?php endif; ?>
							<p class="stok" style="margin: 4px 0; font-size: 12px; color: #666;">Stok: <?php echo isset($p['product_stock']) ? $p['product_stock'] : 0; ?></p>
						</div>
					</a>
				<?php }}else{ ?>
					<p>COMING SOON...</p>
				<?php } ?>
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
