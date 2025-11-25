<?php include("includes/db.php") ?>


<!doctype html>
<html class="no-js" lang="zxx">
    <head>
        <!-- Meta Tags -->
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="keywords" content="Site keywords here">
		<meta name="description" content="">
		<meta name='copyright' content=''>
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		
		<!-- Title -->
        <title>MegaPack</title>
		
		<!-- Favicon -->
        <link rel="icon" href="img2/logo.png">
		
		<!-- Google Fonts -->
		<link href="https://fonts.googleapis.com/css?family=Poppins:200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="css/bootstrap.min.css">
		<!-- Nice Select CSS -->
		<link rel="stylesheet" href="css/nice-select.css">
		<!-- Font Awesome CSS -->
        <link rel="stylesheet" href="css/font-awesome.min.css">
		<!-- icofont CSS -->
        <link rel="stylesheet" href="css/icofont.css">
		<!-- Slicknav -->
		<link rel="stylesheet" href="css/slicknav.min.css">
		<!-- Owl Carousel CSS -->
        <link rel="stylesheet" href="css/owl-carousel.css">
		<!-- Datepicker CSS -->
		<link rel="stylesheet" href="css/datepicker.css">
		<!-- Animate CSS -->
        <link rel="stylesheet" href="css/animate.min.css">
		<!-- Magnific Popup CSS -->
        <link rel="stylesheet" href="css/magnific-popup.css">
		
		<!-- Medipro CSS -->
        <link rel="stylesheet" href="css/normalize.css">
        <link rel="stylesheet" href="style.css">
        <link rel="stylesheet" href="css/responsive.css">

		<style>


		</style>

		
    </head>
    <body>
	
	<?php include("includes/header.php") ?>

	<!-- End Header Area -->






		<div class="container-fluid">
			<div class="row">
				<!-- Sidebar -->
				<div class="col-md-3 sidebar">
					<h4 class="text-center mb-4">Kategoriler</h4>
					<ul class="nav flex-column">
						<!-- Ana Başlık ve Alt Başlıklar -->
						<!-- Örnek 1 -->
						<?php 
			if(isset($_GET['k_id'])){
				$the_kasa_id = $_GET['k_id'];

			}

			$the_kasa_id = isset($_GET['k_id']) ? (int)$_GET['k_id'] : 1;

			$query = "SELECT * FROM kasalar WHERE id = $the_kasa_id";
			$select_all_kasa_query = mysqli_query($connection, $query);

			while($row = mysqli_fetch_assoc($select_all_kasa_query)){
				$kasa_adi = $row['isim'];
				$kasa_kod = $row['kod'];
				$kasa_resmi = $row['resim'];
			}

		?>

						<li class="nav-item">
							<a class="nav-link" data-bs-toggle="collapse" href="#menu1" role="button">KASALAR</a>
							<div class="collapse" id="menu1">
								<ul class="nav flex-column ps-3">
									<?php
												// if(isset($_GET['k_id'])){
												// 	$the_kasa_id = $_GET['k_id'];
									
												// }
										$query = "SELECT * FROM kasalar ";
										$select_all_kasa_query = mysqli_query($connection, $query);
										while($row = mysqli_fetch_assoc($select_all_kasa_query)){
											$kasa_id = $row['id'];
											$kasa_adi = $row['isim'];
											$kasa_kod = $row['kod'];

											echo "<li class='nav-item'><a href='categories.php?tablo=kasalar&id=$kasa_id' class='nav-link'> $kasa_adi  <span style='color: red;'> $kasa_kod </span></a></li>";
										}
									?>
								</ul>
							</div>
						</li>
						<!-- Örnek 2 -->
						 
						<li class="nav-item">
							<a class="nav-link" data-bs-toggle="collapse" href="#menu2" role="button">KAPAKLAR</a>
							<div class="collapse" id="menu2">
								<ul class="nav flex-column ps-3">
									<?php 
										$query = "SELECT * FROM kapaklar";
										$select_all_kapak_query = mysqli_query($connection, $query);
										while($row = mysqli_fetch_assoc($select_all_kapak_query)){
											$kapak_id = $row['id'];
											$kapak_adi = $row['isim'];
											$kapak_kod = $row['kod'];
											echo "<li class='nav-item'><a href='categories.php?tablo=kapaklar&id=$kapak_id' class='nav-link'>$kapak_adi<span style='color: red;'>$kapak_kod</span></a></li>";
										}
									
									?>
								</ul>
							</div>
						</li>
						<!-- Diğer Ana Başlıklar -->
						<li class="nav-item">
							<a class="nav-link" data-bs-toggle="collapse" href="#menu3" role="button">KONTEYNER</a>
							<div class="collapse" id="menu3">
								<ul class="nav flex-column ps-3">
									<?php 
										$query = "SELECT * FROM konteyner";
										$select_all_konteyner_query = mysqli_query($connection, $query);
										while($row = mysqli_fetch_assoc($select_all_konteyner_query)){
											$koyteyner_id = $row['id'];
											$konteyner_adi = $row['isim'];
											$konteyner_kod = $row['kod'];

											echo "<li class='nav-item'><a href='categories.php?tablo=konteyner&id=$koyteyner_id' class='nav-link'>$konteyner_adi<span style='color: red;'>$konteyner_kod</span></a></li>";
										}
									?>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-bs-toggle="collapse" href="#menu4" role="button">PALET</a>
							<div class="collapse" id="menu4">
								<ul class="nav flex-column ps-3">
									<?php 
										$query = "SELECT * FROM palet";
										$select_all_palet_query = mysqli_query($connection, $query);
										while($row = mysqli_fetch_assoc($select_all_palet_query)){
											$palet_id = $row['id'];
											$palet_adi = $row['isim'];
											$palet_kod = $row['kod'];

											echo "<li class='nav-item'><a href='categories.php?tablo=palet&id=$palet_id' class='nav-link'>$palet_adi<span style='color: red;'>$palet_kod</span></a></li>";

										}

									?>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-bs-toggle="collapse" href="#menu5" role="button">MOBİL RACK</a>
							<div class="collapse" id="menu5">
								<ul class="nav flex-column ps-3">
									<?php 
										$query = "SELECT * FROM mobil_rack";
										$select_all_rack_query = mysqli_query($connection, $query);
										while($row = mysqli_fetch_assoc($select_all_rack_query)){
											$rack_id = $row['id'];
											$rack_adi = $row['isim'];
											$rack_kod = $row['kod'];

											echo "<li class='nav-item'><a href='categories.php?tablo=mobil_rack&id=$rack_id' class='nav-link'>$rack_adi<span style='color: red;'>$rack_kod</span></a></li>";
	
										}
									?>
								</ul>
							</div>
						</li>
						<li class="nav-item">
							<a class="nav-link" data-bs-toggle="collapse" href="#menu6" role="button">AKSESUARLAR</a>
							<div class="collapse" id="menu6">
								<ul class="nav flex-column ps-3">
									<?php 
										$query = "SELECT * FROM aksesuarlar";
										$select_all_aksesuarlar_query = mysqli_query($connection, $query);
										while($row = mysqli_fetch_assoc($select_all_aksesuarlar_query)){
											$aksesuar_id = $row['id'];
											$aksesuar_adi = $row['isim'];
											$aksesuar_kod = $row['kod'];

											echo "<li class='nav-item'><a href='categories.php?tablo=aksesuarlar&id=$aksesuar_id' class='nav-link'>$aksesuar_adi<span style='color: red;'>$aksesuar_kod</span></a></li>";
										}
									?>
								</ul>
							</div>
						</li>
					</ul>
				</div>

				<?php 
					if(!isset($_GET['tablo']) || !isset($_GET['id'])){
						header("Location: categories.php?tablo=kasalar&id=1");
						exit();
					}
					if(isset($_GET['tablo']) || isset($_GET['id'])){
						$tablo = $_GET['tablo'];
						$id = (int)$_GET['id'];

						$izinli_tablolar = ['kasalar', 'kapaklar', 'konteyner', 'palet', 'mobil_rack', 'aksesuarlar'];

						if(in_array($tablo, $izinli_tablolar)){
							$query = "SELECT * FROM $tablo WHERE id = $id";
							$select_all_query = mysqli_query($connection, $query);

							if($row = mysqli_fetch_assoc($select_all_query)){
								$id = $row['id'];
								$isim = $row['isim'];
								$kod = $row['kod'];
								$resim = $row['resim'];
								$malzeme = $row['malzeme'];
								$dis_boyutlar = $row['dis_boyutlar'];
								$ic_boyutlar = $row['ic_boyutlar'];
								$renk = $row['renk'];
								$kullanim_alani = $row['kullanim_alani'];
								$brosur = $row['brosur'];
								$resim2 = $row['resim2'];
								$resim3 = $row['resim3'];
								$resim4 = $row['resim4'];
								$genel_bilgi = $row['genel_bilgi'];
							}
						}
					}
				
				?>
	
				<!-- Fotoğraf Alanı -->
				<div class="col-md-9">
					<div class="row">
							<div class="col-lg-12">
								<div class="section-title">
									<h2 style="padding-top: 55px; padding-bottom: 0px;"><?php echo $isim; ?> <span style="color: red;"><?php echo $kod; ?></span></h2>
								</div>
							</div>
						<div class="col-md-8 photo-container large">
								<img id="mainPhoto" src="./admin/<?php echo $resim; ?>" alt="Büyük Fotoğraf">
						</div>
						<div class="col-md-4 d-flex flex-column">
								<div class="photo-container small">
									<img src="./admin/<?php echo $resim2; ?>" alt="Küçük Fotoğraf 1">
								</div>
								<div class="photo-container small">
									<img src="./admin/<?php echo $resim3; ?>" alt="Küçük Fotoğraf 2">
								</div>
								<div class="photo-container small">
									<img src="./admin/<?php echo $resim4; ?>" alt="Küçük Fotoğraf 3">
								</div>
						</div>
					</div>
					<div class="container mt-4">
  <div class="row text-center">
    <!-- Kart 1 -->
    <div class="col-md-4 mb-3">
      <div class="bg-light rounded p-3 h-100 shadow-sm">
	  <label for="" style="font-weight: bold;">Malzeme</label>
        <img src="./img2/malzeme.webp" alt="Malzeme" width="40" class="mb-2">
        <div><?php echo $malzeme; ?></div>
      </div>
    </div>

    <!-- Kart 2 -->
    <div class="col-md-4 mb-3">
      <div class="bg-light rounded p-3 h-100 shadow-sm">
	  <label for="" style="font-weight: bold;">Dış Boyutlar</label>
        <img src="./img2/boyut.webp" alt="Dış Boyutlar" width="40" class="mb-2">
        <div><?php echo $dis_boyutlar; ?></div>
      </div>
    </div>

    <!-- Kart 3 -->
    <div class="col-md-4 mb-3">
      <div class="bg-light rounded p-3 h-100 shadow-sm">
	  <label for="" style="font-weight: bold;">İç Boyutlar</label>
        <img src="./img2/boyut.webp" alt="İç Boyutlar" width="40" class="mb-2">
        <div><?php echo $ic_boyutlar; ?></div>
      </div>
    </div>

    <!-- Kart 4 -->
    <div class="col-md-4 mb-3">
      <div class="bg-light rounded p-3 h-100 shadow-sm">
	  <label for="" style="font-weight: bold;">Renk</label>
        <img src="./img2/renk.webp" alt="Renk" width="40" class="mb-2">
        <div><?php echo $renk; ?></div>
      </div>
    </div>

    <!-- Kart 5 -->
    <div class="col-md-4 mb-3">
      <div class="bg-light rounded p-3 h-100 shadow-sm">
		<label for="" style="font-weight: bold;">Kullanım Alanı</label>
        <img src="./img2/kullanim_alani.png" alt="Kullanım Alanı" width="40" class="mb-2">
        <div><?php echo $kullanim_alani; ?></div>
      </div>
    </div>

    <!-- Kart 6 -->
	<div class="col-md-4 mb-3">
	<a href="./admin/<?php echo $brosur; ?>" target="_blank" style="text-decoration: none;">
	  <div class="bg-light rounded p-3 h-100 shadow-sm text-center d-flex flex-column justify-content-center align-items-center"
		   style="background-image: url('images/pdf-bg.png'); 
				  background-size: cover; 
				  background-position: center; 
				  height: 200px; 
				  position: relative; 
				  color: #fff; 
				  font-weight: bold;
				  cursor: pointer; 
				  transition: 0.3s;">
		<div style="background-color: rgba(0, 0, 0, 0.4); padding: 10px 15px; border-radius: 8px;">
		  📄 Teknik Broşürü Aç
		</div>
	  </div>
	</a>
  </div>
	</div>
</div>
					<!-- GÖRKEMLİ AÇIKLAMA ALANI -->
<div class="container my-5">
  <div class="p-5 bg-light rounded-4 shadow-lg text-center border border-dark">
    <h1 class="display-4 fw-bold text-dark mb-4">Ürün Hakkında Detaylı Bilgi</h1>
    <p class="lead text-secondary fs-4">
		<?php echo $genel_bilgi; ?>
	</p>
  </div>
</div>



		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

		<!-- Footer Area -->

					<?php include("includes/footer.php"); ?>
		<script>
			document.addEventListener('DOMContentLoaded', function () {
				const smallPhotos = document.querySelectorAll('.photo-container.small img'); // Küçük fotoğrafları seç
				const mainPhoto = document.getElementById('mainPhoto'); // Ana fotoğrafı seç
	
				smallPhotos.forEach(photo => {
					photo.addEventListener('click', function () {
						mainPhoto.src = this.src; // Ana fotoğrafı tıklanan küçük fotoğrafla değiştir
					});
				});
			});
		</script>



    </body>
</html>