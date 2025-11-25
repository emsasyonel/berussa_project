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
    </head>
    <body>

	<?php include("includes/header.php"); ?>
	
		<!-- End Header Area -->
		
		<!-- Breadcrumbs -->
		<div class="breadcrumbs overlay">
			<div class="container">
				<div class="bread-inner">
					<div class="row">
						<div class="col-12">
							<h2>Haberler</h2>
							<ul class="bread-list">
								<li><a href="index.html">Anasayfa</a></li>
								<li><i class="icofont-simple-right"></i></li>
								<li class="active">Haberler</li>
							</ul>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- End Breadcrumbs -->
		
		<!-- Single News -->
		<section class="news-single section">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 col-12">
						<div class="row">
							<div class="col-12">
								<div class="single-main">

								
									<?php
										$query = "SELECT * FROM haberler";
										$select_query = mysqli_query($connection, $query);
										while($row = mysqli_fetch_assoc($select_query)){
											$id = $row['id'];
											$haber_basligi = $row['haber_basligi'];
											$summary = $row['summary'];
											$content = $row['content'];
											$resim = $row['resim'];
											$created_time = $row['created_time'];

										
									?>

									<!-- News Head -->
									<div id="genel-müdür" class="news-head">
									<?php echo 	"<img src='./admin/$resim' alt='#'>" ?>
									</div>
									<!-- News Title -->
									<?php echo "<h1 class='news-title'><a href='blog-single.html'> $haber_basligi </a></h1>" ?>
									<hr>
									<!-- Meta -->
									<!-- News Text -->
									<div class="news-text">

									<?php echo "<p id='değerler-ve-politikalar'>$content</p>" ?>

									<div class="news-date">
										<?php echo $created_time; ?>
									</div>
										<hr>
										<br>
									<?php } ?>	

								</div>
							</div>
						</div>
					
				</div>
			
		</section>
		<!--/ End Single News -->
		
		<!-- Footer Area -->
		<?php include("includes/footer.php"); ?>

	</body>
</html>