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
		

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500&family=Roboto:wght@500;700;900&display=swap" rel="stylesheet"> 

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="css2/lib/animate/animate.min.css" rel="stylesheet">
    <link href="css2/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="css2/lib/lightbox/css/lightbox.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css2/css/style.css" rel="stylesheet">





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
    </head>
    <body>

	<?php include("includes/header.php") ?>

    <!-- Service Start -->
    <div class="container-xxl py-5">
		<div class="row">
			<div class="col-lg-12">
				<div class="section-title">
					<h2>Ürünlerimiz</h2>
				</div>
			</div>
		</div>
		<?php 
			$query = "SELECT * FROM kasalar";
			$select_all_kasa_query = mysqli_query($connection, $query);

			while($row = mysqli_fetch_assoc($select_all_kasa_query)){
				$kasa_id = $row['id'];
				$kasa_adi = $row['isim'];
				$kasa_kod = $row['kod'];
				$kasa_resmi = $row['resim'];
			}
		
		
		?>
		<div class="row g-4">
				<div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
					<div class="service-item">
						<div class="overflow-hidden">
							<img class="img-fluid" src="img2/Plastik-Kasa.png" alt="">
						</div>
						<div class="p-4 text-center border border-5 border-light border-top-0">
							<h4 class="mb-3">KASALAR</h4>
							<p>Hafif ve dayanıklı kasalar, taşımacılıkta pratik çözümler sunar.</p>
							<a class="fw-medium" href="categories.php?tablo=kasalar&id=1">Daha Fazla Öğren<i class="fa fa-arrow-right ms-2"></i></a>
						</div>
					</div>
				</div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="img2/plastik_kapak.jpg" alt="">
                        </div>
                        <div class="p-4 text-center border border-5 border-light border-top-0">
                            <h4 class="mb-3">KAPAKLAR</h4>
							<p>Ürünlerinizi güvenle saklamak için tasarlanmış koruyucu kapaklar.</p>                            
							<a class="fw-medium" href="categories.php?tablo=kasalar&id=1">Daha Fazla Öğren<i class="fa fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="img2/FLC-CONTEYNER.png" alt="">
                        </div>
                        <div class="p-4 text-center border border-5 border-light border-top-0">
                            <h4 class="mb-3">KONTEYNER</h4>
							<p>Yüksek kapasiteli konteynerler, geniş depolama ihtiyaçlarına cevap verir.</p>                            
							<a class="fw-medium" href="categories.php?tablo=kasalar&id=1">Daha Fazla Öğren<i class="fa fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
				<div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="service-item">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="img2/AHSAP-PALET.png" alt="">
                        </div>
                        <div class="p-4 text-center border border-5 border-light border-top-0">
                            <h4 class="mb-3">PALET</h4>
							<p>Paletler, yük taşıma ve depolamada ideal bir seçenektir.</p>                            
							<a class="fw-medium" href="categories.php?tablo=kasalar&id=1">Daha Fazla Öğren<i class="fa fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="service-item">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="img2/Mobil-rack.png" alt="">
                        </div>
                        <div class="p-4 text-center border border-5 border-light border-top-0">
                            <h4 class="mb-3">MOBİL RACK</h4>
							<p>Mobil rack sistemleri, esnek ve düzenli depolama imkanı sağlar.</p>                            
							<a class="fw-medium" href="categories.php?tablo=kasalar&id=1">Daha Fazla Öğren<i class="fa fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
				</div>
                <div class="col-md-6 col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="service-item">
                        <div class="overflow-hidden">
                            <img class="img-fluid" src="img2/Slimpack.png" alt="">
                        </div>
                        <div class="p-4 text-center border border-5 border-light border-top-0">
                            <h4 class="mb-3">AKSESUARLAR</h4>
							<p>Aksesuarlar, taşıma ve depolama süreçlerinizi daha verimli hale getirir.</p>                            
							<a class="fw-medium" href="categories.php?tablo=kasalar&id=1">Daha Fazla Öğren<i class="fa fa-arrow-right ms-2"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Service End -->
		<!-- Footer Area -->
			<?php include("includes/footer.php"); ?>

	</body>
</html>