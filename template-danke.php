<?php 

/*
*Template name: Danke
*/

get_header();

?>


<?php get_template_part('modal-form'); ?>


<header class="header">
	<div class="container">
		<div class="logo">
			<img src="https://lynik.eu/wp-content/themes/lynik/inc/img/logo.webp" alt="Logo">
		</div>
	</div>
</header>
	<section class="thankyou">
		<div class="container">
		<div class="thankyou__wrapper">


<h3>Ihre Bestellung wurde angenommen. Vielen Dank für Ihren Kauf!</h3>
<p>Eine E-Mail mit Zugangsdaten für Ihr persönliches Konto zum Kurs wird an Ihre E-Mail-Adresse gesendet.</p>
<br>
<button onclick="location.href='/'" class="hero-button btn">Zur Startseite</button>
</div>
		</div>
	</section>


	
<?php 

get_footer();

?>
