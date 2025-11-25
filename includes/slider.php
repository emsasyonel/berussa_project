<?php
		$query = "SELECT * FROM sirket_kurulus_yili";
		$select_query = mysqli_query($connection, $query);
		$row = mysqli_fetch_assoc($select_query);
		$kurulus_yili = $row['kurulus_yili'];
	
		$sirket_yasi = date("Y") - $kurulus_yili;
?>
<section class="slider">
			<div class="hero-slider">
				<!-- Start Single Slider -->
				<div class="single-slider" style="background-image:url('img2/musteri_odaklı.jpg');">
					<div class="container">
						<div class="row">
							<div class="col-lg-7">
								<div class="text">
									<h1>Güvenebileceğiniz <span>Bir</span> Temizlik Hizmeti <span>Sunuyoruz!</span></h1>
									<p>MegaPack <?php echo $sirket_yasi; ?> yıllık lojistik tecrübesiyle kalite odaklı %100 yerli çözümler sunan, Türkiye ve dünyada markalaşmayı hedefleyen bir firmadır. </p>
									<div class="button">
										<a href="urunlerimiz.php" class="btn">Ürünleri Gör</a>
										<a href="contact.php" class="btn primary">Telefon Et!</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- End Single Slider -->
				<!-- Start Single Slider -->
				<div class="single-slider" style="background-image:url('img2/ozel_kasa.jpg');">
					<div class="container">
						<div class="row">
							<div class="col-lg-7">
								<div class="text">
									<h1>Güvenebileceğiniz <span>Bir</span> Temizlik Hizmeti <span>Sunuyoruz!</span></h1>
									<p>MegaPack 15 yıllık lojistik tecrübesiyle kalite odaklı %100 yerli çözümler sunan, Türkiye ve dünyada markalaşmayı hedefleyen bir firmadır. </p>
									<div class="button">
										<a href="contact.php" class="btn">İletişime Geç</a>
										<a href="contact.php" class="btn primary">Telefon Et!</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Start End Slider -->
				<!-- Start Single Slider -->
				<div class="single-slider" style="background-image:url('img2/megepack_transparan.png');">
					<div class="container">
						<div class="row">
							<div class="col-lg-7">
								<div class="text">
									<h1>Güvenebileceğiniz <span>Bir</span> Kasa Hizmeti <span>Sunuyoruz!</span></h1>
									<p>MegaPack 15 yıllık lojistik tecrübesiyle kalite odaklı %100 yerli çözümler sunan, Türkiye ve dünyada markalaşmayı hedefleyen bir firmadır. </p>
									<div class="button">
										<a href="#" class="btn">Hakkımızda</a>
										<a href="contact.php" class="btn primary">Telefon Et!</a>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- End Single Slider -->
			</div>
		</section>
		<br><br><br><br><br><br><br>