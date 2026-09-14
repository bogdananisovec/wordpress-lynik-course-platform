<?php 

/*
*Template name: Home
*/

get_header();

?>

<header class="header">
        <div class="container">
            <div class="logo">
                <img src="<?php echo get_template_directory_uri(); ?>/inc/img/logo.webp" alt="Logo">
            </div>
            <nav class="menu">
                <ul class="menu-list">
                    <li><a href="/">Home</a></li>
                    <li><a href="#uber-mich">Über mich</a></li>
                    <li><a href="#schulungen">Schulungen</a></li>
                    <li><a href="#bewertungen">Bewertungen</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <li><a href="#kontakt">Kontakt</a></li>
                </ul>
            </nav>
            <button onclick="location.href='#schulungen'" class="menu-button">Anmelden/Registrieren
					<svg width="38" height="38" viewBox="0 0 38 38" fill="none" xmlns="http://www.w3.org/2000/svg">
						<rect width="38" height="38" rx="19" fill="#C5966B" />
						<path d="M27 19L20.1429 26M27 19L20.1429 12M27 19L11 19" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
					  </svg>
            </button>
        </div>
    </header>

