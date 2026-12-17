<?php
/**
 * EKOLINK — functions.php
 * Repris de l'Eco Starter Pack (functions.php de référence du cours) :
 * uniquement les blocs qui concernent le composant carte (S3 et S4).
 *
 * @package ekolink
 */

// Sécurité : ce fichier ne s'exécute que dans le backend de WordPress.
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}


/* ===========================================================================
 * 0. LES INTERRUPTEURS — la seule partie à modifier
 * ===========================================================================
 * true  = activé
 * false = désactivé
 * <!> Gardez la virgule à la fin de chaque ligne. */

function eco_reglages() {
	return array(

		// S4 · Composition — Propose « Carte éco » et « Carte mise en avant »
		// dans Groupe › Styles. Le client choisit en un clic (niveau 4).
		'styles_de_blocs' => true,

	);
}

/**
 * Lit un interrupteur. Exemple : eco_actif( 'styles_de_blocs' ).
 *
 * @param string $cle Nom de l'interrupteur.
 * @return bool
 */
function eco_actif( $cle ) {
	$reglages = eco_reglages();
	return ! empty( $reglages[ $cle ] );
}


/* ===========================================================================
 * Outil : numéro de version d'un fichier (pour vider le cache du navigateur)
 * ===========================================================================
 * On utilise la date de dernière modification du fichier :
 * dès que vous enregistrez, le navigateur recharge la nouvelle version. */

function eco_version( $chemin_relatif ) {
	$chemin = get_stylesheet_directory() . '/' . ltrim( $chemin_relatif, '/' );
	return file_exists( $chemin ) ? (string) filemtime( $chemin ) : wp_get_theme()->get( 'Version' );
}


/* ===========================================================================
 * 1. S3 · Structure — Charger le CSS du thème enfant
 * ===========================================================================
 * Ajoute le style.css du thème enfant, puis chaque composant de assets/css/components/.
 * Pour ajouter un composant : créez le fichier .css dans ce dossier, c'est tout. */

function eco_charger_styles() {
	wp_enqueue_style(
		'eco-style',
		get_stylesheet_uri(),
		array(),
		eco_version( 'style.css' )
	);

	foreach ( eco_fichiers_composants() as $fichier ) {
		$nom = basename( $fichier, '.css' );
		wp_enqueue_style(
			'eco-' . $nom,
			get_stylesheet_directory_uri() . '/assets/css/components/' . $nom . '.css',
			array( 'eco-style' ),
			eco_version( 'assets/css/components/' . $nom . '.css' )
		);
	}
}
add_action( 'wp_enqueue_scripts', 'eco_charger_styles' );

/*
 * Liste les fichiers CSS du dossier assets/css/components/.
 *
 * @return string[] Chemins complets, triés par ordre alphabétique.
 */
function eco_fichiers_composants() {
	$fichiers = glob( get_stylesheet_directory() . '/assets/css/components/*.css' );
	if ( ! $fichiers ) {
		return array();
	}
	sort( $fichiers );
	return $fichiers;
}


/* ===========================================================================
 * 2. S4 · Composition — Les mêmes styles dans l'éditeur Gutenberg
 * ===========================================================================
 * Sans ce bloc, une carte .eco-card est stylée sur le site mais pas dans
 * l'éditeur : le client ne voit pas ce qu'il compose. */

function eco_styles_editeur() {
	$fichiers = array( 'style.css' );
	foreach ( eco_fichiers_composants() as $fichier ) {
		$fichiers[] = 'assets/css/components/' . basename( $fichier );
	}
	add_editor_style( $fichiers );
}
add_action( 'after_setup_theme', 'eco_styles_editeur' );


/* ===========================================================================
 * 2 bis. Charger aussi les styles DANS la zone d'édition de Gutenberg
 * ===========================================================================
 * Sur WordPress 7.1, add_editor_style() (bloc 2) n'arrive pas dans la zone
 * d'édition. enqueue_block_assets charge les fichiers directement dedans.
 * is_admin() : seulement dans l'admin, le site est déjà géré par le bloc 1. */

function eco_styles_zone_edition() {
	if ( ! is_admin() ) {
		return;
	}
	wp_enqueue_style(
		'eco-style-editeur',
		get_stylesheet_uri(),
		array(),
		eco_version( 'style.css' )
	);
	foreach ( eco_fichiers_composants() as $fichier ) {
		$nom = basename( $fichier, '.css' );
		wp_enqueue_style(
			'eco-' . $nom . '-editeur',
			get_stylesheet_directory_uri() . '/assets/css/components/' . $nom . '.css',
			array( 'eco-style-editeur' ),
			eco_version( 'assets/css/components/' . $nom . '.css' )
		);
	}
}
add_action( 'enqueue_block_assets', 'eco_styles_zone_edition' );


/* ===========================================================================
 * 3. S4 · Composition — Styles de bloc « Carte éco » (niveau 4)
 * ===========================================================================
 * Ajoute deux choix dans Groupe › Styles.
 * WordPress pose alors la classe is-style-eco-card ou is-style-eco-card-featured,
 * stylée dans assets/css/components/card.css. */

function eco_styles_de_blocs() {
	if ( ! eco_actif( 'styles_de_blocs' ) ) {
		return;
	}
	register_block_style(
		'core/group',
		array(
			'name'  => 'eco-card',
			'label' => 'Carte éco',
		)
	);
	register_block_style(
		'core/group',
		array(
			'name'  => 'eco-card-featured',
			'label' => 'Carte mise en avant',
		)
	);
}
add_action( 'init', 'eco_styles_de_blocs' );


/* ===========================================================================
 * 4. Page Coach — donner les classes de card.css aux résultats
 * ===========================================================================
 * Chargé uniquement sur la page qui contient le code court [eco_ia_coach]. */

function eco_script_coach() {
	$page = is_singular() ? get_post() : null;
	if ( ! $page || ! has_shortcode( $page->post_content, 'eco_ia_coach' ) ) {
		return;
	}
	wp_enqueue_script(
		'eco-coach-cartes',
		get_stylesheet_directory_uri() . '/assets/js/coach-cartes.js',
		array(),
		eco_version( 'assets/js/coach-cartes.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'eco_script_coach' );


/* ===========================================================================
 * 5. Fiche mission — inscription simulée
 * ===========================================================================
 * Chargé uniquement sur les pages qui contiennent le formulaire d'une fiche. */

function eco_script_fiche() {
	$page = is_singular() ? get_post() : null;
	if ( ! $page || false === strpos( $page->post_content, 'fiche-formulaire' ) ) {
		return;
	}
	wp_enqueue_script(
		'eco-fiche-inscription',
		get_stylesheet_directory_uri() . '/assets/js/fiche-inscription.js',
		array(),
		eco_version( 'assets/js/fiche-inscription.js' ),
		true
	);
}
add_action( 'wp_enqueue_scripts', 'eco_script_fiche' );

/* ===========================================================================
 * 6. SEO — meta description des pages principales
 * ===========================================================================
 * WordPress n'en ajoute pas tout seul. La clé est le « slug » (la fin de
 * l'adresse) de la page ; « accueil » désigne la page d'accueil. */

function eco_meta_description() {
	$descriptions = array(
		'accueil'           => 'EKO LINK relie les étudiants aux associations et communes de Bruxelles : trouve une mission écologique, inscris-toi et suis tes heures de bénévolat.',
		'page-missions'     => 'Plantation, nettoyage, compost, vélo : découvre les missions écologiques à Bruxelles, avec leur date, leur lieu, leur durée et les places disponibles.',
		'coach'             => 'Réponds à 3 questions : l’assistant IA d’EKO LINK te propose 3 missions écologiques à Bruxelles qui correspondent à ton temps et à tes envies.',
		'page-se-connecter' => 'Connecte-toi à EKO LINK pour t’inscrire aux missions écologiques à Bruxelles et retrouver tes inscriptions. Pas encore de compte ? Inscris-toi.',
		'page-mon-espace'   => 'Ton espace EKO LINK : retrouve tes prochaines missions, suis tes heures de bénévolat et découvre ton niveau d’engagement pour l’environnement.',
		'page-associations' => 'Associations et communes de Bruxelles : publiez vos missions écologiques sur EKO LINK, gagnez en visibilité et trouvez des bénévoles étudiants.',
	);

	if ( is_front_page() ) {
		$cle = 'accueil';
	} elseif ( is_page() ) {
		$cle = get_post_field( 'post_name', get_queried_object_id() );
	} else {
		return;
	}

	if ( isset( $descriptions[ $cle ] ) ) {
		echo '<meta name="description" content="' . esc_attr( $descriptions[ $cle ] ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'eco_meta_description', 1 );
