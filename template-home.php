<?php 

/*
*Template name: Home
*/

get_header();

?>
<?php get_template_part('modal-form'); ?>
<section class="booking">
    <div class="container">
        <h2 class="booking-title">Buchen Sie Ihren Termin im Salon</h2> 

        <a class="termine24-widget booking-button" 
           target="_blank" 
           href="https://connect.shore.com/widget/lynik?locale=de">
		   Jetzt Termin buchen
        </a>
    </div>
</section>

<script src="https://connect.shore.com/widget/loading.js"></script>

<header class="header">
	<div class="container">
		<div class="logo">
			<a href="/"><img src="<?php echo get_template_directory_uri(); ?>/inc/img/logo.webp" alt="Logo"></a>
		</div>
		<nav class="menu">
			<ul class="menu-list">
				<li><a href="/">Home</a></li>
				<li><a href="#uber-mich">Über mich</a></li>
				<li><a href="#schulungen">Schulungen</a></li>
				<li><a href="#bewertungen">Bewertungen</a></li>
				<li><a href="#faq">FAQ</a></li>
				<li><a href="#kontakt">Kontakt</a></li>
				<li><a href="https://www.instagram.com/lynik_de/">
Instagram
<svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
  <g clip-path="url(#clip0_1_6)">
    <path d="M12.25 0H3.75C1.67893 0 0 1.67893 0 3.75V12.25C0 14.3211 1.67893 16 3.75 16H12.25C14.3211 16 16 14.3211 16 12.25V3.75C16 1.67893 14.3211 0 12.25 0Z" fill="url(#paint0_radial_1_6)" />
    <path d="M12.25 0H3.75C1.67893 0 0 1.67893 0 3.75V12.25C0 14.3211 1.67893 16 3.75 16H12.25C14.3211 16 16 14.3211 16 12.25V3.75C16 1.67893 14.3211 0 12.25 0Z" fill="url(#paint1_radial_1_6)" />
    <path d="M8.00056 1.75C6.30319 1.75 6.09013 1.75744 5.4235 1.78775C4.75813 1.81825 4.30394 1.92356 3.90656 2.07812C3.49544 2.23775 3.14675 2.45131 2.79938 2.79881C2.45169 3.14625 2.23813 3.49494 2.078 3.90587C1.923 4.30337 1.81756 4.75775 1.78762 5.42281C1.75781 6.0895 1.75 6.30263 1.75 8.00006C1.75 9.6975 1.7575 9.90987 1.78775 10.5765C1.81838 11.2419 1.92369 11.6961 2.07812 12.0934C2.23787 12.5046 2.45144 12.8533 2.79894 13.2006C3.14625 13.5483 3.49494 13.7624 3.90575 13.922C4.30344 14.0766 4.75769 14.1819 5.42294 14.2124C6.08962 14.2427 6.3025 14.2501 7.99981 14.2501C9.69738 14.2501 9.90975 14.2427 10.5764 14.2124C11.2418 14.1819 11.6964 14.0766 12.0941 13.922C12.5051 13.7624 12.8532 13.5483 13.2005 13.2006C13.5482 12.8533 13.7617 12.5046 13.9219 12.0936C14.0755 11.6961 14.181 11.2417 14.2122 10.5766C14.2422 9.91 14.25 9.6975 14.25 8.00006C14.25 6.30263 14.2422 6.08962 14.2122 5.42294C14.181 4.75756 14.0755 4.30344 13.9219 3.90606C13.7617 3.49494 13.5482 3.14625 13.2005 2.79881C12.8529 2.45119 12.5052 2.23762 12.0938 2.07819C11.6953 1.92356 11.2409 1.81819 10.5755 1.78775C9.90881 1.75744 9.69656 1.75 7.99862 1.75H8.00056ZM7.43988 2.87631C7.60631 2.87606 7.792 2.87631 8.00056 2.87631C9.66938 2.87631 9.86712 2.88231 10.5261 2.91225C11.1355 2.94013 11.4663 3.04194 11.6866 3.1275C11.9783 3.24075 12.1862 3.37619 12.4048 3.595C12.6236 3.81375 12.7589 4.02206 12.8725 4.31375C12.9581 4.53375 13.06 4.8645 13.0878 5.47388C13.1177 6.13275 13.1242 6.33062 13.1242 7.99862C13.1242 9.66662 13.1177 9.86456 13.0878 10.5234C13.0599 11.1327 12.9581 11.4635 12.8725 11.6836C12.7593 11.9752 12.6236 12.1829 12.4048 12.4016C12.1861 12.6203 11.9784 12.7557 11.6866 12.869C11.4665 12.9549 11.1355 13.0565 10.5261 13.0844C9.86725 13.1143 9.66938 13.1208 8.00056 13.1208C6.33169 13.1208 6.13387 13.1143 5.47506 13.0844C4.86569 13.0563 4.53494 12.9544 4.31444 12.8689C4.02281 12.7556 3.81444 12.6202 3.59569 12.4014C3.37694 12.1827 3.24156 11.9749 3.128 11.6831C3.04244 11.463 2.9405 11.1322 2.91275 10.5229C2.88281 9.864 2.87681 9.66613 2.87681 7.99706C2.87681 6.328 2.88281 6.13119 2.91275 5.47231C2.94063 4.86294 3.04244 4.53219 3.128 4.31187C3.24131 4.02019 3.37694 3.81188 3.59575 3.59313C3.81456 3.37438 4.02281 3.23894 4.3145 3.12544C4.53481 3.0395 4.86569 2.93794 5.47506 2.90994C6.05162 2.88387 6.27506 2.87606 7.43988 2.87475V2.87631ZM11.3368 3.91406C10.9228 3.91406 10.5868 4.24969 10.5868 4.66381C10.5868 5.07788 10.9228 5.41381 11.3368 5.41381C11.7509 5.41381 12.0868 5.07788 12.0868 4.66381C12.0868 4.24975 11.7509 3.91381 11.3368 3.91381V3.91406ZM8.00056 4.79038C6.22806 4.79038 4.79094 6.2275 4.79094 8.00006C4.79094 9.77263 6.22806 11.2091 8.00056 11.2091C9.77313 11.2091 11.2098 9.77263 11.2098 8.00006C11.2098 6.22756 9.773 4.79038 8.00044 4.79038H8.00056ZM8.00056 5.91669C9.15113 5.91669 10.0839 6.84938 10.0839 8.00006C10.0839 9.15063 9.15113 10.0834 8.00056 10.0834C6.85 10.0834 5.91725 9.15063 5.91725 8.00006C5.91725 6.84938 6.84994 5.91669 8.00056 5.91669Z" fill="white" />
  </g>
  <defs>
    <radialGradient id="paint0_radial_1_6" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(4.25 17.2323) rotate(-90) scale(15.8572 14.7484)">
      <stop stop-color="#FFDD55" />
      <stop offset="0.1" stop-color="#FFDD55" />
      <stop offset="0.5" stop-color="#FF543E" />
      <stop offset="1" stop-color="#C837AB" />
    </radialGradient>
    <radialGradient id="paint1_radial_1_6" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(-2.68006 1.15256) rotate(78.681) scale(7.08825 29.218)">
      <stop stop-color="#3771C8" />
      <stop offset="0.128" stop-color="#3771C8" />
      <stop offset="1" stop-color="#6600FF" stop-opacity="0" />
    </radialGradient>
    <clipPath id="clip0_1_6">
      <rect width="16" height="16" fill="white" />
    </clipPath>
  </defs>
</svg>
                    
                </a>
</li>
			</ul>
		</nav>
		<div class="menu-button__wrapper">
		<button onclick="location.href='#schulungen'" class="menu-button">Registrieren
				<svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
					<rect width="38" height="38" rx="19" fill="#C5966B" />
					<path d="M27 19L20.1429 26M27 19L20.1429 12M27 19L11 19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
		</button>
		<div class="anmelden__wrapper">
			<a href="https://lynik.eu/my-account">Anmelden
				<svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
					<g clip-path="url(#clip0_4001_122)">
						<path d="M50 24.975C50 11.1875 38.8 0 25 0C11.2 0 0 11.1875 0 24.975C0 32.5688 3.45 39.4125 8.85 44.0062C8.9 44.0562 8.95 44.0563 8.95 44.1063C9.4 44.4563 9.85 44.8062 10.35 45.1562C10.6 45.3062 10.8 45.5031 11.05 45.7031C15.1831 48.5008 20.059 49.9973 25.05 50C30.041 49.9973 34.9169 48.5008 39.05 45.7031C39.3 45.5531 39.5 45.3563 39.75 45.2031C40.2 44.8563 40.7 44.5063 41.15 44.1563C41.2 44.1063 41.25 44.1062 41.25 44.0562C46.55 39.4094 50 32.5688 50 24.975ZM25 46.8531C20.3 46.8531 16 45.3531 12.45 42.8562C12.5 42.4562 12.6 42.0594 12.7 41.6594C12.9989 40.5757 13.4358 39.5349 14 38.5625C14.55 37.6125 15.2 36.7625 16 36.0125C16.75 35.2625 17.65 34.5656 18.55 34.0156C19.5 33.4656 20.5 33.0656 21.6 32.7656C22.7089 32.4686 23.852 32.3184 25 32.3188C28.4086 32.293 31.6923 33.6006 34.15 35.9625C35.3 37.1125 36.2 38.4615 36.85 40.0094C37.2 40.9094 37.45 41.8583 37.6 42.8562C33.9099 45.4505 29.5107 46.846 25 46.8531ZM17.35 23.7281C16.9103 22.7192 16.6888 21.6287 16.7 20.5281C16.7 19.4312 16.9 18.3312 17.35 17.3313C17.8 16.3313 18.4 15.4344 19.15 14.6844C19.9 13.9344 20.8 13.3375 21.8 12.8875C22.8 12.4375 23.9 12.2375 25 12.2375C26.15 12.2375 27.2 12.4375 28.2 12.8875C29.2 13.3375 30.1 13.9375 30.85 14.6844C31.6 15.4344 32.2 16.3344 32.65 17.3313C33.1 18.3312 33.3 19.4312 33.3 20.5281C33.3 21.6781 33.1 22.7281 32.65 23.725C32.2182 24.7116 31.608 25.61 30.85 26.375C30.0847 27.1318 29.1863 27.741 28.2 28.1719C26.1335 29.0193 23.8165 29.0193 21.75 28.1719C20.7637 27.741 19.8653 27.1318 19.1 26.375C18.3414 25.6208 17.7458 24.722 17.35 23.7281ZM40.55 40.3094C40.55 40.2094 40.5 40.1594 40.5 40.0594C40.0091 38.4947 39.2843 37.0133 38.35 35.6656C37.415 34.308 36.2669 33.1103 34.95 32.1187C33.9439 31.3616 32.8533 30.724 31.7 30.2188C32.2222 29.8694 32.708 29.4684 33.15 29.0219C33.8954 28.2859 34.5501 27.4634 35.1 26.5719C36.2112 24.7542 36.7834 22.6583 36.75 20.5281C36.7663 18.9515 36.4601 17.3882 35.85 15.9344C35.2484 14.5333 34.3827 13.2612 33.3 12.1875C32.2163 11.1283 30.9446 10.2805 29.55 9.6875C28.094 9.07767 26.5285 8.77244 24.95 8.79062C23.3713 8.77343 21.8058 9.07972 20.35 9.69063C18.9401 10.2763 17.6642 11.1429 16.6 12.2375C15.5353 13.3155 14.6867 14.5874 14.1 15.9844C13.4899 17.4382 13.1837 19.0015 13.2 20.5781C13.2 21.6781 13.35 22.7271 13.65 23.725C13.95 24.775 14.35 25.725 14.9 26.6219C15.4 27.5219 16.1 28.3219 16.85 29.0719C17.3 29.5219 17.8 29.9208 18.35 30.2687C17.1916 30.7845 16.1002 31.4393 15.1 32.2188C13.8 33.2188 12.65 34.4156 11.7 35.7156C10.7571 37.0582 10.0315 38.541 9.55 40.1094C9.5 40.2094 9.5 40.3094 9.5 40.3594C5.55 36.3625 3.1 30.9688 3.1 24.975C3.1 12.9375 12.95 3.09687 25 3.09687C37.05 3.09687 46.9 12.9375 46.9 24.975C46.8935 30.7249 44.6104 36.2382 40.55 40.3094Z" fill="#4D3720" />
					</g>
					<defs>
						<clipPath id="clip0_4001_122">
						<rect width="50" height="50" fill="white" />
						</clipPath>
					</defs>
				</svg>
			</a>
		</div>
		</div>

		<svg class="menu-open" width="32" height="18" viewBox="0 0 32 18" fill="none" xmlns="http://www.w3.org/2000/svg">
		  <path d="M1 1H31" stroke="black" stroke-width="1.5" stroke-linecap="round" />
		  <path d="M6 9H31" stroke="black" stroke-width="1.5" stroke-linecap="round" />
		  <path d="M11 17H31" stroke="black" stroke-width="1.5" stroke-linecap="round" />
		</svg>
	</div>
</header>
	<section class="hero">
		<div class="container">
			<div class="hero-content">
				<h1 class="hero-title">LYNIK – Ihr Studio für Schönheit und Schulungen <span>auf höchstem Niveau</span></h1>
<div class="hero-wrapper">
	<div class="hero-content__text">
		<p class="hero-description">
			Werden Sie zum Profi im Permanent Make-up! Wir bieten Ihnen eine professionelle Ausbildung in den neuesten Techniken für einen erfolgreichen Einstieg in die Beauty-Branche.
		</p>
		<button onclick="location.href='#schulungen'" class="hero-button btn">Mehr über den Kurs</button>
	</div>
	<div class="hero-image hero-image__mobile">
		<img src="/wp-content/uploads/2025/08/fabula-ai-scaled.webp" alt="Hero Image">
	</div>
</div>

			</div>
			<div class="hero-image">
				<img src="/wp-content/uploads/2025/08/fabula-ai-scaled.webp" alt="Hero Image">
			</div>
		</div>
	</section>
	<section class="home-1">
		<div class="container">
			<div class="preparation">
				<div class="preparation-wrapper">
					<p class="preparation__desc">Ich biete eine detaillierte Online-Vorbereitung an, deren Zeit Sie selbst bestimmen.</p>
					<div class="preparation__wrap-img">
						<div class="preparation-image">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/2-01.webp">
						</div>
						<div class="preparation-image">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/2-02.webp">
						</div>
						<div class="preparation-image">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/2-03.webp">
						</div>
					</div>
				</div>
<div class="preparation__wrapper">
  <p class="preparation__content">
    Mit großer Leidenschaft und einem Streben nach Perfektion widme ich mich seit vielen Jahren der Kunst des Permanent Make-ups sowie der Wimpernverlängerung und -lifting. Als mehrfach zertifizierte PMU-Artistin ist es mein Ziel, jedem Kunden ein einzigartiges Ergebnis zu bieten, das die natürliche Schönheit unterstreicht und gleichzeitig individuelle Wünsche berücksichtigt.
    <span class="more-text" style="display:none;">
      <br><br>
      Mein Salon hat sich nicht nur als Anlaufstelle für PMU-Behandlungen etabliert, sondern ist seit mehreren Jahren auch eine anerkannte Kosmetikschule. Hier bilde ich angehende PMU-Artists in den neuesten Techniken und Methoden aus, die in der Branche gefragt sind. Für mich stehen Präzision, Ästhetik und eine fundierte Ausbildung an oberster Stelle.
    </span>
  </p>
  <button id="toggleText" class="btn-more btn">Mehr anzeigen</button>
</div>

<script>
document.getElementById("toggleText").addEventListener("click", function() {
  const moreText = document.querySelector(".more-text");
  if (moreText.style.display === "none") {
    moreText.style.display = "inline";
    this.textContent = "Weniger anzeigen";
  } else {
    moreText.style.display = "none";
    this.textContent = "Mehr anzeigen";
  }
});
</script>


			</div>
		</div>
	</section>
	<section class="home-2">
		<div class="container">
			<div class="features">
				<ul class="features__list">
					<li class="features__item">
						<div class="features__list-wrap">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/features-1.webp" alt="">
							<p>Zertifizierte Meisterin mit über 5 Jahren Erfahrung.</p>
						</div>
					</li>
					<li class="features__item">
						<div class="features__list-wrap">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/features-2.webp" alt="">
							<p>Anerkannte Kosmetikschule mit professionellem Ansatz.</p>
						</div>
					</li>
					<li class="features__item">
						<div class="features__list-wrap">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/features-3.webp" alt="">
							<p>Individuelle Schulungen in Gruppen von bis zu 3 Personen.</p>
						</div>
					</li>
					<li class="features__item">
						<div class="features__list-wrap">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/features-4.webp" alt="">
							<p>Praktisches Training an Modellen.</p>
						</div>
					</li>
					<li class="features__item">
						<div class="features__list-wrap">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/features-5.webp" alt="">
							<p>Unterstützung der Schüler auch nach Abschluss der Kurse.</p>
						</div>
					</li>
					<li class="features__item">
						<div class="features__list-wrap">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/features-6.webp" alt="">
							<p>Modernes Equipment und Materialien von höchster Qualität.</p>
						</div>
					</li>
				</ul>
			</div>
		</div>
	</section>
	<section class="hero-3" id="uber-mich">
		<div class="container">
			<div class="success">
				<div class="success-content">
					<h2 class="success-title">Das Geheimnis Ihres Erfolgs im PMU <span>beginnt hier!</span></h2>
					<p class="success-description">Mein Name ist Veronika Scharov, und ich bin Ihr Artist und Ausbilderin für Permanent Make-up. Ich bin eine selbstständige und erfolgreiche Frau, die die Herausforderungen des Lebens mit drei Kindern durch Engagement und effektives Zeitmanagement bewältigt.<br><br>
						Mit Leidenschaft und Präzision widme ich mich der Kunst des Permanent Make-ups. Als mehrfach zertifizierte PMU-Artistin bringe ich nicht nur fundiertes Fachwissen, sondern auch Kreativität und ein Auge für Details mit. Mein Ziel ist es, die natürliche Schönheit meiner Kunden zu unterstreichen und gleichzeitig eine individuelle Lösung zu bieten, die perfekt zu jedem passt.<br><br>
						Seit mehreren Jahren führe ich auch eine anerkannte Kosmetikschule, in der ich mein Wissen an angehende PMU-Artists weitergebe. In meinen Schulungen lernen meine Schüler nicht nur die neuesten Techniken, sondern auch, wie man selbstbewusst in der Beauty-Branche durchstartet.</p>
					<span class="success-desc">Vertrauen Sie auf meine Expertise – lassen Sie uns gemeinsam Ihre Schönheit oder Ihre Karriere auf das nächste Level bringen!</span>
					<button onclick="location.href='#schulungen'" class="success-button btn">Kurs-Tarif auswählen</button>
				</div>
				<div class="success-image">
					<img src="<?php echo get_template_directory_uri(); ?>/inc/img/success.webp" alt="">
				</div>
			</div>
		</div>
	</section>
	<section class="hero-4" id="schulungen">
		<div class="container">

			<div class="tarif">
				<h2 class="tarif__title">Bereit für eine Transformation?<span>
					Entdecken Sie den Kurs, der Ihr Leben verändern wird!</span></h2>
				<ul class="tarif__list">
					<?php
						$args = array(
								'post_type'      => 'product',  // Тип записи - товары
								'posts_per_page' => 4,          // Количество товаров
								'orderby'        => 'date',     // Сортировка по дате
								'order'          => 'DESC',     // От новых к старым
							);

							$loop = new WP_Query($args);

							if ($loop->have_posts()) :
								echo '';
								while ($loop->have_posts()) : $loop->the_post();
									wc_get_template_part('content', 'product'); // Используем шаблон WooCommerce
								endwhile;
								echo '';
							endif;

						wp_reset_postdata();
					?>

				</ul>
				<div class="tarif-sertifikat">
					<h4>Zertifikat – Dein Erfolg wird anerkannt!</h4>
					<p>Nach dem erfolgreichen Abschluss deiner Schulung erhältst du ein offizielles Zertifikat, das deine neu erlernten Fähigkeiten als PMU-Artistin bescheinigt. Dieses Zertifikat wird von meiner Kosmetikschule ausgestellt, die vom Bundesberufsverband der Fachkosmetikerinnen in Deutschland e.V. anerkannt ist. Es bestätigt nicht nur deine Fachkenntnisse im Bereich Permanent Make-up, sondern auch deine Teilnahme an einer anerkannten und qualitativ hochwertigen Ausbildung.<br><br>
						Mit diesem Zertifikat bist Du optimal gerüstet, um Deine Karriere als PMU-Artistin zu beginnen und Deinen eigenen Erfolg zu gestalten. Es eröffnet Dir neue Möglichkeiten und beweist Deinen zukünftigen Kunden, dass Du über umfassendes Wissen und professionelle Fähigkeiten verfügst.</p>
				</div>
			</div>
		</div>
	</section>
	<section class="hero-5" id="bewertungen">
		<div class="container">
			<div class="reviews">
				<div class="reviews-tab__wrapper">
					<h2>Was unsere SchÜler<span>über uns sagen</span></h2>
					<ul class="nav nav-tabs" id="myTab" role="tablist">
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="tab1-tab" data-bs-toggle="tab" data-bs-target="#tab1" type="button" role="tab" aria-controls="tab1" aria-selected="true">Videobewertungen</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="tab2-tab" data-bs-toggle="tab" data-bs-target="#tab2" type="button" role="tab" aria-controls="tab2" aria-selected="false">Fotobewertungen</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="tab3-tab" data-bs-toggle="tab" data-bs-target="#tab3" type="button" role="tab" aria-controls="tab3" aria-selected="false">Bewertungen von Google</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="tab4-tab" data-bs-toggle="tab" data-bs-target="#tab4" type="button" role="tab" aria-controls="tab4" aria-selected="false">Studenten</button>
						</li>
					</ul>
				</div>
				<!-- Контент табов -->
				<div class="tab-content" id="myTabContent">
					<div class="tab-pane fade show active" id="tab1" role="tabpanel" aria-labelledby="tab1-tab">
					<div class="slider slider__video ">
						<video class="slider-video" controls controlsList="nodownload" style="width: 100%;">
							<source src="https://lynik.eu/wp-content/uploads/2025/02/merge-40bd4b7d-8b71-475a-b335-38a769372bac.mp4" type="video/mp4">
							Ваш браузер не поддерживает видео.
						</video>
						<video class="slider-video" controls controlsList="nodownload" style="width: 100%;">
							<source src="https://lynik.eu/wp-content/uploads/2025/02/merge-99b9f3fc-fec4-484e-aec9-1a8611ef8d8b.mp4" type="video/mp4">
							Ваш браузер не поддерживает видео.
						</video>
						<video class="slider-video" controls controlsList="nodownload" style="width: 100%;">
							<source src="https://lynik.eu/wp-content/uploads/2025/02/merge-c3e69bbe-024f-48c0-b093-c45e5ffd42f7.mp4" type="video/mp4">
							Ваш браузер не поддерживает видео.
						</video>
						<video class="slider-video" controls controlsList="nodownload" style="width: 100%;">
							<source src="https://lynik.eu/wp-content/uploads/2025/02/merge-cb01aa9a-b728-4ba9-bdbf-26b8f74c5e73.mp4" type="video/mp4">
							Ваш браузер не поддерживает видео.
						</video>
						</div>



					</div>
					<div class="tab-pane fade" id="tab2" role="tabpanel" aria-labelledby="tab2-tab">
						<div class="slider slider__foto">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img20.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img21.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img22.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img23.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img24.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img25.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img26.webp" alt="">
						</div>
						
					</div>
					<div class="tab-pane fade" id="tab4" role="tabpanel" aria-labelledby="tab4-tab">
						<div class="slider slider__foto">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img01.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img02.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img03.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img04.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img05.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img06.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img07.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img08.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img09.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img10.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img11.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img12.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img13.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img14.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img15.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img16.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img17.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img18.webp" alt="">
							<img src="<?php echo get_template_directory_uri(); ?>/inc/img/img-review/slider-img19.webp" alt="">

						</div>
						
					</div>
					<div class="tab-pane fade" id="tab3" role="tabpanel" aria-labelledby="tab3-tab">
						<p><?php echo do_shortcode('[trustindex no-registration=google]'); ?>
						</p>
					</div>
				</div>
			</div>
		</div>
	</section>
	<section class="home-6" id="faq">
		<div class="container">
		  <div class="faq">
			<h2 class="faq-title">FAQ: <span>Häufig gestellte Fragen</span></h2>
			
			<div class="accordion" id="faqAccordion">
			  
				<!-- Вопрос 1 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingOne">
					<button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
					  Welche Voraussetzungen benötige ich, um an der PMU-Schulung teilzunehmen?
					</button>
				  </h3>
				  <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Es sind keine besonderen Vorkenntnisse notwendig. Leidenschaft für Schönheit und der Wunsch, Permanent Make-up zu erlernen, sind die wichtigsten Voraussetzungen.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 2 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingTwo">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
					  Wie lange dauert die Schulung und was beinhaltet sie?
					</button>
				  </h3>
				  <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
						<p>Die Schulung dauert je nach Kurswahl zwischen 8 und 14 Tagen. <a href="#schulungen">Suchen</a></p>
					  <p>Der Kurs umfasst theoretische und praktische Inhalte, darunter Hautkunde, Hygienestandards, Farblehre, sowie die Grundlagen des Pigmentierens in drei Bereichen: Augenbrauen, Lippen und Wimpernkranzverdichtung.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 3 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingThree">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
					  Erhalte ich nach Abschluss der Schulung ein Zertifikat?
					</button>
				  </h3>
				  <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Ja, nach erfolgreicher Teilnahme erhalten Sie ein anerkanntes Zertifikat, das Ihre PMU-Kenntnisse und Fertigkeiten bescheinigt.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 4 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingFour">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
					  Wie praxisorientiert ist die Schulung?
					</button>
				  </h3>
				  <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Abhängig vom Kurs ist die Schulung stark praxisorientiert. Teilnehmer arbeiten intensiv an Modellen, um realistische Fertigkeiten zu entwickeln.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 5 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingFive">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
					  Kann ich nach der Schulung direkt als PMU-Artistin arbeiten?
					</button>
				  </h3>
				  <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Ja, Absolventen haben eine solide Grundlage, um eigenständig als PMU-Artist zu arbeiten.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 6 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingSix">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
					  Ist eine Nachbetreuung nach der Schulung möglich?
					</button>
				  </h3>
				  <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Ja, eine kostenlose Nachbetreuung wird angeboten. Bei Fragen oder Unsicherheiten können Sie jederzeit Kontakt aufnehmen.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 7 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingSeven">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeven" aria-expanded="false" aria-controls="collapseSeven">
					  Wie groß sind die Schulungsgruppen?
					</button>
				  </h3>
				  <div id="collapseSeven" class="accordion-collapse collapse" aria-labelledby="headingSeven" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Die Gruppen sind bewusst klein gehalten (max. 1–3 Personen), um eine individuelle Betreuung sicherzustellen.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 8 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingEight">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEight" aria-expanded="false" aria-controls="collapseEight">
					  Welche Zahlungsmöglichkeiten gibt es?
					</button>
				  </h3>
				  <div id="collapseEight" class="accordion-collapse collapse" aria-labelledby="headingEight" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Vorkasse und Paypal sind verfügbar.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 9 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingNine">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNine" aria-expanded="false" aria-controls="collapseNine">
					  Gibt es spezielle Kurse für fortgeschrittene PMU-Artists?
					</button>
				  </h3>
				  <div id="collapseNine" class="accordion-collapse collapse" aria-labelledby="headingNine" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Ja, auch für fortgeschrittene PMU-Artists werden Kurse angeboten. <a href="#schulungen">Suchen</a></p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 10 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingTen">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTen" aria-expanded="false" aria-controls="collapseTen">
					  Kann ich ein individuelles Einzeltraining buchen?
					</button>
				  </h3>
				  <div id="collapseTen" class="accordion-collapse collapse" aria-labelledby="headingTen" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Ja, dafür können Sie sich direkt mit uns in Verbindung setzen.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 11 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingEleven">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEleven" aria-expanded="false" aria-controls="collapseEleven">
					  Wie viel kann ich nach Abschluss der Schulung verdienen?
					</button>
				  </h3>
				  <div id="collapseEleven" class="accordion-collapse collapse" aria-labelledby="headingEleven" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Nach einer erfolgreichen Schulung können Sie ein Einkommen im vier- bis fünfstelligen Bereich erzielen, abhängig von Ihrer Erfahrung und Nachfrage.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 12 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingTwelve">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwelve" aria-expanded="false" aria-controls="collapseTwelve">
					  Warum sollte ich eine Schulung bei Lynik buchen?
					</button>
				  </h3>
				  <div id="collapseTwelve" class="accordion-collapse collapse" aria-labelledby="headingTwelve" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Lynik bietet eine ausführliche Online-Vorbereitung, flexible Zeitgestaltung und die neuesten PMU-Techniken. Mit dieser Schulung starten Sie bestens vorbereitet in eine erfolgreiche Karriere.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 13 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingThirteen">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThirteen" aria-expanded="false" aria-controls="collapseThirteen">
					  Wie lange habe ich Zugang zu meinem Kurs?
					</button>
				  </h3>
				  <div id="collapseThirteen" class="accordion-collapse collapse" aria-labelledby="headingThirteen" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Zugangsdauer: <br>
					  Basiskurs: 1 Jahr. <br>
					  Perfektionskurs: 6 Monate. <br>
					  Verlängerungen sind jederzeit möglich.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 14 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingFourteen">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFourteen" aria-expanded="false" aria-controls="collapseFourteen">
					  Wer leitet den Kurs?
					</button>
				  </h3>
				  <div id="collapseFourteen" class="accordion-collapse collapse" aria-labelledby="headingFourteen" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Der Kurs wird ausschließlich von mir, Veronika Scharov, einer erfahrenen PMU-Expertin, geleitet.</p>
					</div>
				  </div>
				</div>
		
				<!-- Вопрос 15 -->
				<div class="accordion-item">
				  <h3 class="accordion-header" id="headingFifteen">
					<button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFifteen" aria-expanded="false" aria-controls="collapseFifteen">
					  Gibt es Videobewertungen von Schülern?
					</button>
				  </h3>
				  <div id="collapseFifteen" class="accordion-collapse collapse" aria-labelledby="headingFifteen" data-bs-parent="#faqAccordion">
					<div class="accordion-body">
					  <p>Ja, es gibt Videobewertungen von Schülern. <a href="#bewertungen">Suchen</a></p>
					</div>
				  </div>
				</div>
		
			  </div>
		  </div>
		</div>
	</section>
	<section class="home-7" id="kontaktieren">
		<div class="container">
			<div class="kontaktieren-wrapper">
				<div class="kontaktieren-content">
					<h2 class="kontaktieren-title">Kontaktieren <span>Sie mich</span></h2>
					<p>Haben Sie Fragen zu meinen PMU-Behandlungen oder meinen Schulungen? Ich freue mich darauf, von Ihnen zu hören!</p>
					<?php echo do_shortcode('[contact-form-7 id="b17e5b0" title="Контактная форма 1"]'); ?>
				</div>
				<div class="kontaktieren-image">
					<img src="<?php echo get_template_directory_uri(); ?>/inc/img/kontaktieren-img.webp" alt="">
				</div>
			</div>


		</div>
	</section>





	

	
<?php 

get_footer();

?>
