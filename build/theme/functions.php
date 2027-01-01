<?php
/**
 * Jiser.AI classic theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function jiser_setup() {
	load_theme_textdomain( 'jiser-ai' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 60, 'width' => 200, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'custom-header', array( 'width' => 1920, 'height' => 800, 'flex-height' => true, 'header-text' => false ) );
	set_post_thumbnail_size( 800, 500, true );
	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'jiser-ai' ),
			'footer'  => __( 'Footer Menu', 'jiser-ai' ),
		)
	);
}
add_action( 'after_setup_theme', 'jiser_setup' );

function jiser_scripts() {
	wp_enqueue_style( 'jiser-fonts', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Poppins:wght@500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'dashicons' );
	wp_enqueue_style( 'jiser-style', get_stylesheet_uri(), array( 'dashicons' ), wp_get_theme()->get( 'Version' ) );
	wp_enqueue_script( 'jiser-nav', get_template_directory_uri() . '/js/navigation.js', array(), wp_get_theme()->get( 'Version' ), true );
}
add_action( 'wp_enqueue_scripts', 'jiser_scripts' );

function jiser_widgets() {
	$shared = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	);
	register_sidebar( array_merge( $shared, array( 'name' => __( 'Blog Sidebar', 'jiser-ai' ), 'id' => 'sidebar-1' ) ) );
	for ( $i = 1; $i <= 3; $i++ ) {
		/* translators: %d: footer column number */
		register_sidebar( array_merge( $shared, array( 'name' => sprintf( __( 'Footer Column %d', 'jiser-ai' ), $i ), 'id' => 'footer-' . $i ) ) );
	}
}
add_action( 'widgets_init', 'jiser_widgets' );

/**
 * Customizer: Appearance > Customize > Jiser.AI Home Page.
 */
function jiser_defaults() {
	return array(
		'hero_tag'       => __( 'Now forming', 'jiser-ai' ),
		'hero_title'     => __( 'A community for enterprise AI leaders is taking shape.', 'jiser-ai' ),
		'hero_text'      => __( 'Jiser.AI is bringing together C-level executives and business leaders in the Middle East to connect, discuss how to adopt AI in the enterprise, and create new AI concepts and innovations. We are now open to members.', 'jiser-ai' ),
		'contact_email'  => '',
		'location'       => __( 'Dubai, United Arab Emirates', 'jiser-ai' ),
		'about_image'    => '',
		'form_shortcode' => '',
		'founder1_name'  => 'Karthikeyan Jayaraman',
		'founder1_role'  => __( 'Co-founder', 'jiser-ai' ),
		'founder1_bio'   => '',
		'founder1_linkedin' => 'https://www.linkedin.com/in/kcjayaraman/',
		'founder1_photo' => get_template_directory_uri() . '/images/founder-1.jpg',
		'founder2_name'  => 'Haya Abulfeilat',
		'founder2_role'  => __( 'Co-founder', 'jiser-ai' ),
		'founder2_bio'   => '',
		'founder2_linkedin' => 'https://www.linkedin.com/in/haya-abulfeilat-394771b2/',
		'founder2_photo' => get_template_directory_uri() . '/images/founder-2.jpg',
	);
}

function jiser_opt( $key ) {
	$defaults = jiser_defaults();
	return get_theme_mod( 'jiser_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

function jiser_customize( $wp_customize ) {
	$wp_customize->add_section( 'jiser_home', array( 'title' => __( 'Jiser.AI Home Page', 'jiser-ai' ), 'priority' => 30 ) );
	$fields = array(
		'hero_tag'       => array( __( 'Hero label', 'jiser-ai' ), 'text', 'sanitize_text_field' ),
		'hero_title'     => array( __( 'Hero headline', 'jiser-ai' ), 'text', 'sanitize_text_field' ),
		'hero_text'      => array( __( 'Hero text', 'jiser-ai' ), 'textarea', 'sanitize_textarea_field' ),
		'contact_email'  => array( __( 'Contact email', 'jiser-ai' ), 'email', 'sanitize_email' ),
		'location'       => array( __( 'Location', 'jiser-ai' ), 'text', 'sanitize_text_field' ),
		'form_shortcode' => array( __( 'Join form shortcode (from your form plugin)', 'jiser-ai' ), 'text', 'sanitize_text_field' ),
	);
	$defaults = jiser_defaults();
	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting( 'jiser_' . $key, array( 'default' => $defaults[ $key ], 'sanitize_callback' => $f[2] ) );
		$wp_customize->add_control( 'jiser_' . $key, array( 'label' => $f[0], 'section' => 'jiser_home', 'type' => $f[1] ) );
	}
	$wp_customize->add_setting( 'jiser_about_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'jiser_about_image', array( 'label' => __( 'About section image (replaces the bundled illustration)', 'jiser-ai' ), 'section' => 'jiser_home' ) ) );
}
add_action( 'customize_register', 'jiser_customize' );

/**
 * Customizer: Appearance > Customize > Jiser.AI Founders.
 */
function jiser_customize_founders( $wp_customize ) {
	$wp_customize->add_section( 'jiser_founders', array( 'title' => __( 'Jiser.AI Founders', 'jiser-ai' ), 'priority' => 31 ) );
	$defaults = jiser_defaults();
	for ( $i = 1; $i <= 2; $i++ ) {
		$fields = array(
			'name' => array( __( 'Co-founder %d name', 'jiser-ai' ), 'text', 'sanitize_text_field' ),
			'role' => array( __( 'Co-founder %d role', 'jiser-ai' ), 'text', 'sanitize_text_field' ),
			'bio'  => array( __( 'Co-founder %d short bio', 'jiser-ai' ), 'textarea', 'sanitize_textarea_field' ),
			'linkedin' => array( __( 'Co-founder %d LinkedIn address', 'jiser-ai' ), 'url', 'esc_url_raw' ),
		);
		foreach ( $fields as $key => $f ) {
			$id = 'jiser_founder' . $i . '_' . $key;
			$wp_customize->add_setting( $id, array( 'default' => $defaults[ 'founder' . $i . '_' . $key ], 'sanitize_callback' => $f[2] ) );
			$wp_customize->add_control( $id, array( 'label' => sprintf( $f[0], $i ), 'section' => 'jiser_founders', 'type' => $f[1] ) );
		}
		$id = 'jiser_founder' . $i . '_photo';
		$wp_customize->add_setting( $id, array( 'default' => $defaults[ 'founder' . $i . '_photo' ], 'sanitize_callback' => 'esc_url_raw' ) );
		/* translators: %d: co-founder number */
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, array( 'label' => sprintf( __( 'Co-founder %d photo', 'jiser-ai' ), $i ), 'section' => 'jiser_founders' ) ) );
	}
}
add_action( 'customize_register', 'jiser_customize_founders' );

function jiser_initials( $name ) {
	$parts = preg_split( '/\s+/', trim( $name ) );
	$first = mb_substr( $parts[0], 0, 1 );
	$last  = count( $parts ) > 1 ? mb_substr( end( $parts ), 0, 1 ) : '';
	return mb_strtoupper( $first . $last );
}

/**
 * The Founders page is the page with the slug "founders".
 * It is created once when the theme is activated.
 */
function jiser_founders_url() {
	$page = get_page_by_path( 'founders' );
	return ( $page && 'publish' === $page->post_status ) ? get_permalink( $page ) : '';
}

function jiser_create_founders_page() {
	if ( get_page_by_path( 'founders' ) ) {
		return;
	}
	wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_title'  => __( 'Founders', 'jiser-ai' ),
			'post_name'   => 'founders',
			'post_status' => 'publish',
		)
	);
}
add_action( 'after_switch_theme', 'jiser_create_founders_page' );

/**
 * The two launch articles are added once as blog posts when the theme is
 * activated. After that they are ordinary posts, edited under Posts.
 */
function jiser_launch_articles() {
	return array(
		'erp-organisational-dna' => array(
			'title'   => __( 'Build an ERP That Carries What Makes You Different', 'jiser-ai' ),
			'excerpt' => __( 'Industry process knowledge is now abundant. The real value in an ERP programme has moved to two things: fungible architecture on the delivery side, and your own organisational DNA on the business side.', 'jiser-ai' ),
		),
		'your-erp-your-ai-edge'  => array(
			'title'   => __( 'Your ERP, Your AI Edge', 'jiser-ai' ),
			'excerpt' => __( 'The iPhone moment for enterprise systems: a fungible AI layer above the ledger that holds your rules, exceptions and business DNA, then posts a clean transaction into the core.', 'jiser-ai' ),
		),
	);
}

function jiser_create_articles() {
	foreach ( jiser_launch_articles() as $slug => $article ) {
		$file = get_template_directory() . '/articles/' . $slug . '.html';
		if ( get_page_by_path( $slug, OBJECT, 'post' ) || ! is_readable( $file ) ) {
			continue;
		}
		$content = str_replace( '{{THEME_URI}}', get_template_directory_uri(), file_get_contents( $file ) );
		wp_insert_post(
			array(
				'post_type'    => 'post',
				'post_title'   => $article['title'],
				'post_name'    => $slug,
				'post_excerpt' => $article['excerpt'],
				'post_content' => wp_slash( $content ),
				'post_status'  => 'publish',
			)
		);
	}
}
add_action( 'after_switch_theme', 'jiser_create_articles' );

/**
 * Menu shown until a Primary Menu is assigned under Appearance > Menus.
 */
function jiser_fallback_menu() {
	$home  = esc_url( home_url( '/' ) );
	$items = array(
		'#about'       => __( 'About', 'jiser-ai' ),
		'#who'         => __( 'Who It\'s For', 'jiser-ai' ),
		'#agenda'      => __( 'Agenda', 'jiser-ai' ),
		'#innovation'  => __( 'Innovation', 'jiser-ai' ),
		'#how'         => __( 'What to Expect', 'jiser-ai' ),
		'#insights'    => __( 'Insights', 'jiser-ai' ),
	);
	echo '<ul id="primary-menu" class="menu">';
	foreach ( $items as $hash => $label ) {
		echo '<li><a href="' . $home . esc_attr( $hash ) . '">' . esc_html( $label ) . '</a></li>';
	}
	if ( jiser_founders_url() ) {
		echo '<li><a href="' . esc_url( jiser_founders_url() ) . '">' . esc_html__( 'Founders', 'jiser-ai' ) . '</a></li>';
	}
	echo '<li class="menu-cta"><a href="' . $home . '#join">' . esc_html__( 'Request to Join', 'jiser-ai' ) . '</a></li>';
	echo '</ul>';
}

function jiser_section_title( $sub, $title, $text = '' ) {
	echo '<div class="section-title"><span class="sub">' . esc_html( $sub ) . '</span><h2>' . esc_html( $title ) . '</h2>';
	if ( $text ) {
		echo '<p>' . esc_html( $text ) . '</p>';
	}
	echo '</div>';
}

function jiser_excerpt_length() {
	return 40;
}
add_filter( 'excerpt_length', 'jiser_excerpt_length' );
