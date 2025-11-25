

<?php
	$query = "SELECT * FROM sirket_kurulus_yili";
	$select_query = mysqli_query($connection, $query);
	$row = mysqli_fetch_assoc($select_query);
	$kurulus_yili = $row['kurulus_yili'];

	$sirket_yasi = date("Y") - $kurulus_yili;

?>
<footer id="footer" class="footer ">
			<!-- Footer Top -->
			<div class="footer-top">
				<div class="container">
					<div class="row">
						<div class="col-lg-4 col-md-6 col-12">
							<div class="single-footer">
								<h2>Hakkımızda</h2>
								<p>MEGEPACK, <?php echo $sirket_yasi ?> yıllık lojistik tecrübesiyle kalite odaklı %100 yerli çözümler sunan, Türkiye ve dünyada markalaşmayı hedefleyen bir firmadır.</p>
								<!-- Social -->
								<ul class="social">
									<li><a href="#"><i class="icofont-facebook"></i></a></li>
									<li><a href="#"><i class="icofont-google-plus"></i></a></li>
									<li><a href="#"><i class="icofont-twitter"></i></a></li>
									<li><a href="#"><i class="icofont-vimeo"></i></a></li>
									<li><a href="#"><i class="icofont-pinterest"></i></a></li>
								</ul>
								<!-- End Social -->
							</div>
						</div>
						<div class="col-lg-4 col-md-6 col-12">
							<div class="single-footer f-link">
								<h2>Hızlı Linkler</h2>
								<div class="row">
									<div class="col-lg-6 col-md-6 col-12">
										<ul>
											<li><a href="index.php"><i class="fa fa-caret-right" aria-hidden="true"></i>Anasayfa</a></li>
											<li><a href="hakkimizda.php"><i class="fa fa-caret-right" aria-hidden="true"></i>Hakkımızda</a></li>
											<li><a href="urunlerimiz.php"><i class="fa fa-caret-right" aria-hidden="true"></i>Ürünlerimiz</a></li>
											<li><a href="contact.php"><i class="fa fa-caret-right" aria-hidden="true"></i>Bize Ulaşın</a></li>
										</ul>
									</div>
									<div class="col-lg-6 col-md-6 col-12">
										<ul>
											<li><a href="hakkimizda.php"><i class="fa fa-caret-right" aria-hidden="true"></i>Genel Müdür</a></li>
											<li><a href="hakkimizda.php"><i class="fa fa-caret-right" aria-hidden="true"></i>Değerler ve Politikalar</a></li>
											<li><a href="hakkimizda.php"><i class="fa fa-caret-right" aria-hidden="true"></i>Kasa Yönetim Sistemi</a></li>
											<li><a href="contact.php"><i class="fa fa-caret-right" aria-hidden="true"></i>0 224 441 0277</a></li>
										</ul>
									</div>
								</div>
							</div>
						</div>
						<div class="col-lg-4 col-md-6 col-12">
							<div class="single-footer">
								<h2>Açık Saatler</h2>
								<ul class="time-sidual">
									<li class="day">Pazartesi - Cuma <span>07.30-17.30</span></li>
									<li class="day">Cumartesi - Pazar<span>Kapalı</span></li>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--/ End Footer Top -->
			<!-- Copyright -->
			<div class="copyright">
				<div class="container">
					<div class="row">
						<div class="col-lg-12 col-md-12 col-12">
							<div class="copyright-content">
								<p>© Copyright 2018  |  All Rights Reserved by <a href="https://megepack.com" target="_blank">megepack</a> </p>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--/ End Copyright -->
			
		</footer>
		<!--/ End Footer Area -->
		
		<!-- jquery Min JS -->
        <script src="js/jquery.min.js"></script>
		<!-- jquery Migrate JS -->
		<script src="js/jquery-migrate-3.0.0.js"></script>
		<!-- jquery Ui JS -->
		<script src="js/jquery-ui.min.js"></script>
		<!-- Easing JS -->
        <script src="js/easing.js"></script>
		<!-- Color JS -->
		<script src="js/colors.js"></script>
		<!-- Popper JS -->
		<script src="js/popper.min.js"></script>
		<!-- Bootstrap Datepicker JS -->
		<script src="js/bootstrap-datepicker.js"></script>
		<!-- Jquery Nav JS -->
        <script src="js/jquery.nav.js"></script>
		<!-- Slicknav JS -->
		<script src="js/slicknav.min.js"></script>
		<!-- ScrollUp JS -->
        <script src="js/jquery.scrollUp.min.js"></script>
		<!-- Niceselect JS -->
		<script src="js/niceselect.js"></script>
		<!-- Tilt Jquery JS -->
		<script src="js/tilt.jquery.min.js"></script>
		<!-- Owl Carousel JS -->
        <script src="js/owl-carousel.js"></script>
		<!-- counterup JS -->
		<script src="js/jquery.counterup.min.js"></script>
		<!-- Steller JS -->
		<script src="js/steller.js"></script>
		<!-- Wow JS -->
		<script src="js/wow.min.js"></script>
		<!-- Magnific Popup JS -->
		<script src="js/jquery.magnific-popup.min.js"></script>
		<!-- Counter Up CDN JS -->
		<script src="http://cdnjs.cloudflare.com/ajax/libs/waypoints/2.0.3/waypoints.min.js"></script>
		<!-- Google Map API Key JS -->
		<!-- <script src="https://maps.google.com/maps/api/js?key=AIzaSyDGqTyqoPIvYxhn_Sa7ZrK5bENUWhpCo0w"></script> -->
		<!-- Gmaps JS -->
		<script src="js/gmaps.min.js"></script>
		<!-- Map Active JS -->
		<script src="js/map-active.js"></script>
		<!-- Bootstrap JS -->
		<script src="js/bootstrap.min.js"></script>
		<!-- Main JS -->
		<script src="js/main.js"></script>