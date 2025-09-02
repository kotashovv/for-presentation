<?php
if (substr($_SERVER['HTTP_HOST'], 0, 4) !== 'www.') {
	header('Location: https://www.' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'], TRUE, 301);
	exit;
}
/**
 * allegro_tour functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package allegro_tour
 */
if (!function_exists('allegro_tour_setup')):
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 *
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function allegro_tour_setup()
	{
		/*
		 * Make theme available for translation.
		 * Translations can be filed in the /languages/ directory.
		 * If you're building a theme based on allegro_tour, use a find and replace
		 * to change 'allegro_tour' to the name of your theme in all the template files.
		 */
		load_theme_textdomain('allegro_tour', get_template_directory() . '/languages');

		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');

		/*
		 * Let WordPress manage the document title.
		 * By adding theme support, we declare that this theme does not use a
		 * hard-coded <title> tag in the document head, and expect WordPress to
		 * provide it for us.
		 */
		add_theme_support('title-tag');

		/*
		 * Enable support for Post Thumbnails on posts and pages.
		 *
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support('post-thumbnails');

		// This theme uses wp_nav_menu() in one location.
		register_nav_menus(array(
			'menu-1' => esc_html__('Primary', 'allegro_tour'),
		));

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support('html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		));

		// Set up the WordPress core custom background feature.
		add_theme_support('custom-background', apply_filters('allegro_tour_custom_background_args', array(
			'default-color' => 'ffffff',
			'default-image' => '',
		)));

		// Add theme support for selective refresh for widgets.
		add_theme_support('customize-selective-refresh-widgets');

		/**
		 * Add support for core custom logo.
		 *
		 * @link https://codex.wordpress.org/Theme_Logo
		 */
		add_theme_support('custom-logo', array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		));
	}
endif;
add_action('after_setup_theme', 'allegro_tour_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function allegro_tour_content_width()
{
	// This variable is intended to be overruled from themes.
	// Open WPCS issue: {@link https://github.com/WordPress-Coding-Standards/WordPress-Coding-Standards/issues/1043}.
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound
	$GLOBALS['content_width'] = apply_filters('allegro_tour_content_width', 640);
}
add_action('after_setup_theme', 'allegro_tour_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function allegro_tour_widgets_init()
{
	register_sidebar(array(
		'name' => esc_html__('Sidebar', 'allegro_tour'),
		'id' => 'sidebar-1',
		'description' => esc_html__('Add widgets here.', 'allegro_tour'),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget' => '</section>',
		'before_title' => '<h2 class="widget-title">',
		'after_title' => '</h2>',
	));
}
add_action('widgets_init', 'allegro_tour_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function allegro_tour_scripts()
{
	if (!is_admin()) {
		wp_deregister_script('jquery');
		if (!is_front_page()) {
			wp_register_script('jquery', '//ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js', false, null, false);
		} else {
			wp_register_script('jquery', '//ajax.googleapis.com/ajax/libs/jquery/1/jquery.min.js', false, null, true);
		}
		// wp_register_script( 'jquery', get_template_directory_uri().'/js/jquery.min.js','','',true); // добавляем свой

		wp_enqueue_script('jquery');

		wp_enqueue_script('jquery-ui-slider');
	}
	wp_enqueue_style('allegro_tour-bootstrap_grid', get_template_directory_uri() . '/css/bootstrap_grid.min.css', array(), '20151216');
	wp_enqueue_style('allegro_tour-style-css', get_stylesheet_directory_uri() . '/style.css', array(), '20250418', 'all');
	//wp_enqueue_style( $handle, $src, $deps, $ver, $media );
//wp_enqueue_style( string $handle, string $src = '', string[] $deps = array(), string|bool|null $ver = false, string $media = 'all' )
	//wp_enqueue_style('fontawesome', 'https://use.fontawesome.com/releases/v5.6.3/css/all.css');
	//wp_enqueue_style('fontawesome', 'https://site-assets.fontawesome.com/releases/v6.0.0/css/all.css',array(),'20151216');

	wp_enqueue_style('allegro_tour-forms', get_template_directory_uri() . '/css/forms.css', array(), '20151216');
	wp_enqueue_style('fancybox-css', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css', array(), '0.2');

	wp_enqueue_script('dynamic-js', get_template_directory_uri() . '/js/dynamic-adaptive.js', array(), '20151216', true);
	wp_enqueue_script('slick', get_template_directory_uri() . '/js/slick.min.js', array(), '20151216', true);
	wp_enqueue_script('cookie', get_template_directory_uri() . '/js/jquery.cookie.js', '', '', true); // jquery.cookie.js

	wp_enqueue_style('allegro_tour-fotorama', get_template_directory_uri() . '/css/fotorama.css', array(), '20151216');
	wp_enqueue_style('header_update', get_template_directory_uri() . '/css/header-update.css', array(), '20151217');

	wp_enqueue_script('allegro_tour-fotorama-js', get_template_directory_uri() . '/js/fotorama.js', array(), '20151216', true);
	if (!is_front_page()) {
		wp_enqueue_style('datepicker-style', get_template_directory_uri() . '/css/datepicker.css');

		wp_enqueue_style(
			'allegro_tour-pages-style',
			get_template_directory_uri() . '/css/pages-style.css',
			array(),
			'1.0.4' 
		);

		wp_enqueue_style('allegro_tour-slick', get_template_directory_uri() . '/css/slick.css', array(), '20151217');

		wp_enqueue_script('page-script', get_template_directory_uri() . '/js/page-script.js', array(), '20151217', true);
		wp_enqueue_script('datepicker-js', get_template_directory_uri() . '/js/datepicker.js', array(), '20151216', true);
	}

	wp_enqueue_script('fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js', array(), '0.2', true);
	wp_enqueue_script('fancybox-js', get_template_directory_uri() . '/js/fancybox-js.js', array('fancybox'), '0.2', true);
	// wp_enqueue_script('allegro_tour-scripts-js', get_template_directory_uri() . '/js/scripts.min.js' . filemtime(get_stylesheet_directory() . '/js/scripts.min.js'), array(), '20151217', true);
	wp_enqueue_script(
		'allegro_tour-scripts-js',
		get_template_directory_uri() . '/js/scripts.min.js',
		array(),
		filemtime(get_stylesheet_directory() . '/js/scripts.min.js'),
		true
	);
	wp_enqueue_script('touch-punch-js', get_template_directory_uri() . '/js/jquery.ui.touch-punch.min.js', array(), '20151216', true);



	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
	//wp_enqueue_style('fontawesome', 'https://site-assets.fontawesome.com/releases/v6.0.0/css/all.css',array('allegro_tour-slick','allegro_tour-style'),'20151216');
}
add_action('wp_enqueue_scripts', 'allegro_tour_scripts');

function admin_style()
{
	wp_enqueue_style('admin-styles', get_template_directory_uri() . '/css/admin.css');
}
add_action('admin_enqueue_scripts', 'admin_style');

/**
 * Redirect page
 */

if ($_SERVER['REQUEST_URI'] == '/bus-rental-in-moscow-and-moscow-district') {
	wp_redirect('/landing_eng', 301);
	exit;
}
if ($_SERVER['REQUEST_URI'] == '/uvedomlenie-v-gibdd') {
	wp_redirect('/articles/uvedomlenie-v-gibdd', 301);
	exit;
}
if ($_SERVER['REQUEST_URI'] == '/uvedomlenie-v-gibdd/') {
	wp_redirect('/articles/uvedomlenie-v-gibdd', 301);
	exit;
}
if ($_SERVER['REQUEST_URI'] == '/wishlist/') {
	wp_redirect('/wishlist', 301);
	exit;
}

if ($_SERVER['REQUEST_URI'] == '/izmeneniya-pravil-organizovannoj-perevozki-detej') {
	wp_redirect('/articles/izmeneniya-pravil-organizovannoj-perevozki-detej', 301);
	exit;
}
if ($_SERVER['REQUEST_URI'] == '/usloviya-arendy') {
	wp_redirect('/articles/usloviya-arendy', 301);
	exit;
}
if ($_SERVER['REQUEST_URI'] == '/buses/avtobus-yutong') {
	wp_redirect('/arenda-big-tur-avtobusa/utong', 301);
	exit;
}
if ($_SERVER['REQUEST_URI'] == '/buses/avtobus-man-nizkopolnyj-2') {
	wp_redirect('/avtobus-man-nizkopolnyj-2', 301);
	exit;
}
if (
	($_SERVER['REQUEST_URI'] == '/arenda-avtobusa-na-20-mest') ||
	($_SERVER['REQUEST_URI'] == '/arenda-avtobusa-na-20-mest/')
) {
	wp_redirect(home_url());
}
function wporg_wp_robots_add_follow($robots)
{
	unset($robots['max-image-preview']);
	$robots['noindex'] = true;
	$robots['nofollow'] = true;
	return $robots;
}






/**
 * Register nav menues.
 */
add_action('init', function () {
	register_nav_menus([
		'main_menu' => __('Верхнее горизонтальное меню', 'text_domain'),
		'side_limuzin_menu' => __('Меню в сайд-баре для лимузинов', 'text_domain'),
		'side_big_menu' => __('Большое меню в сайд-баре', 'text_domain'),
		'side_small_menu' => __('Малое меню в сайд-баре', 'text_domain'),
		'footer_menu_1' => __('Футер: меню 1', 'text_domain'),
		'footer_menu_2' => __('Футер: меню 2', 'text_domain'),
		'footer_menu_3' => __('Футер: меню 3', 'text_domain'),
		'footer_menu_4' => __('Футер: меню 4', 'text_domain'),
	]);
});


if (!class_exists('\\Allegro\\SeoTemplate')) {
	require_once __DIR__ . '/core/SeoTemplate.php';
}

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-shortcodes.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';


/**
 * Add rating
 */
require get_template_directory() . '/inc/get_rating.php';



/**
 * Customizer gutenberg.
 */
require get_template_directory() . '/inc/gutenberg.php';



/**********************************  Запрос API (старый) и PDF доки **************************************/

/**
 * add mpdf.
 */
//require_once 'mpdf/mpdf.php';

/**
 * Functions which enhance the requests.
 */
require get_template_directory() . '/inc/template-request.php';

/********************************** //  Запрос API (старый) и PDF доки **************************************/


/**
 * Отключить emoji
 */
function mhdn_disable_emoji()
{
	remove_action('wp_head', 'print_emoji_detection_script', 7);
	remove_action('admin_print_scripts', 'print_emoji_detection_script');
	remove_action('wp_print_styles', 'print_emoji_styles');
	remove_action('admin_print_styles', 'print_emoji_styles');
	remove_filter('the_content_feed', 'wp_staticize_emoji');
	remove_filter('comment_text_rss', 'wp_staticize_emoji');
	remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
	add_filter('tiny_mce_plugins', 'mhdn_disable_tinymce_emoji');
}
add_action('init', 'mhdn_disable_emoji', 1);

/**
 * Отключить плагин tinymce emoji
 */
function mhdn_disable_tinymce_emoji($plugins)
{
	return array_diff($plugins, array('wpemoji'));
}

add_filter('wp_mail_from_name', function ($from_name) {
	return 'Ваш перевозчик <zakaz@tk-allegro.ru>'; // тут можно указать свою почту: asd@asd.ru
});

function rr_404_my_event()
{
	global $post, $wp_query;
	if (is_singular('reviews')) {
		// ставим статус
		$wp_query->set_404();
		status_header(404);
		// выводим файл 404.php
		include(get_query_template('404'));
		exit;
	}
}
add_action('template_redirect', 'rr_404_my_event', 1);


// if( 'Disable REST API' ){

// 	// Отключаем сам REST API
// 	add_filter( 'rest_enabled', '__return_false' );

// 	// Отключаем фильтры REST API
// 	remove_action( 'xmlrpc_rsd_apis',            'rest_output_rsd' );
// 	remove_action( 'wp_head',                    'rest_output_link_wp_head', 10 );
// 	remove_action( 'template_redirect',          'rest_output_link_header', 11 );
// 	remove_action( 'auth_cookie_malformed',      'rest_cookie_collect_status' );
// 	remove_action( 'auth_cookie_expired',        'rest_cookie_collect_status' );
// 	remove_action( 'auth_cookie_bad_username',   'rest_cookie_collect_status' );
// 	remove_action( 'auth_cookie_bad_hash',       'rest_cookie_collect_status' );
// 	remove_action( 'auth_cookie_valid',          'rest_cookie_collect_status' );
// 	remove_filter( 'rest_authentication_errors', 'rest_cookie_check_errors', 100 );

// 	// Отключаем события REST API
// 	remove_action( 'init',          'rest_api_init' );
// 	remove_action( 'rest_api_init', 'rest_api_default_filters', 10 );
// 	remove_action( 'parse_request', 'rest_api_loaded' );

// 	// Отключаем Embeds связанные с REST API
// 	remove_action( 'rest_api_init',          'wp_oembed_register_route'              );
// 	remove_filter( 'rest_pre_serve_request', '_oembed_rest_pre_serve_request', 10 );

// 	remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
// 	// если собираетесь выводить вставки из других сайтов на своем, то закомментируйте след. строку.
// 	remove_action( 'wp_head', 'wp_oembed_add_host_js' );

// }


// add_filter('style_loader_tag', 'clean_style_tag');
// function clean_style_tag($src)
// {
// 	return str_replace("type='text/css'", '', $src);
// }



// add_filter('script_loader_tag', 'clean_script_tag');
// function clean_script_tag($src)
// {
// 	return str_replace("type='text/javascript'", '', $src);
// }

function show_cars_function()
{
	ob_start(); ?>
	<table class="trans-table" style="width: 100%;border-collapse:collapse;">
		<thead style="background-color: #fd6837; color: white;">
			<tr>
				<th style="width: 400px;">
					<div>
						<p style="text-align: left; width: 270px;">Марка автобуса</p>
					</div>
				</th>
				<th style="width: 100px; margin: 0 30px 0 30px;">Количество мест</th>
				<th style="text-align: center; width: 200px; margin: 0 30px 0 0;">Последний звонок (25.05.2020)</th>
				<th style="width: 95px;">Выпускной (20.06.2020)</th>
			</tr>
		</thead>
		<tbody>
			<tr>
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/toiota-hais">Тойота Хайс</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">11</td>
				<td style="text-align: center;" class="toyota-hais-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="toyota-hais-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/folksvagen-caddy">Фольксваген Кедди</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">6</td>
				<td style="text-align: center;" class="vw-caddy-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="vw-caddy-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/mersedes-vito">Мерседес Вито</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">6</td>
				<td style="text-align: center;" class="m-vito-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="m-vito-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/mersedes-v-klass">Мерседес V-класса</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">6</td>
				<td style="text-align: center;" class="m-v-class-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="m-v-class-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/folksvagen-karavella_7286">Фольксваген Каравелла</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">7</td>
				<td style="text-align: center;" class="vw-caravella-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="vw-caravella-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/hendai-n1">Хендай Н1</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">7</td>
				<td style="text-align: center;" class="hyundai-h1-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="hyundai-h1-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/taiota-alfard">Тойота Альфард</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">7</td>
				<td style="text-align: center;" class="toyota-alfard-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="toyota-alfard-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/pejo-traveler">Пежо Травелер</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">7</td>
				<td style="text-align: center;" class="peugeot-traveler-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="peugeot-traveler-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/mercedes-viano-grey">
								<span style="font-weight: 400;">Мерседес Виано</span>
							</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">7</td>
				<td style="text-align: center;" class="m-viano-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="m-viano-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/sitroen-djampi">Ситроен Джампи</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">8</td>
				<td style="text-align: center;" class="citroen-jumpy-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="citroen-jumpy-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-mikroavtobusa/mersedes-sprinter-vip_6875">Мерседес Спринтер VIP</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">8</td>
				<td style="text-align: center;" class="m-sprinter-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="m-sprinter-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="https://miniven-taxi.ru/hendai-grand-stareks_3742">Хендай Гранд Старекс</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">10</td>
				<td style="text-align: center;" class="hyundai-grand-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="hyundai-grand-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-mikroavtobusa/pejo-bokser_3081">Пежо Боксер</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">17</td>
				<td style="text-align: center;" class="peugeot-boxer-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="peugeot-boxer-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="/arenda-mikroavtobusa/mersedes-sprinter-klassik_1846">Мерседес Classic</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">19</td>
				<td style="text-align: center;" class="m-sprinter-classic-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="m-sprinter-classic-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-mikroavtobusa/ford-tranzit_5910">Форд Транзит без кондиционера</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">19</td>
				<td style="text-align: center;" class="ford-tranzit-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="ford-tranzit-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="/arenda-mikroavtobusa/iveko-deili_4337">Ивеко Дейли без кондиционера</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">19</td>
				<td style="text-align: center;" class="iveco-daily-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="iveco-daily-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-mikroavtobusa/ford-tranzit_5910">Форд Транзит с кондиционером</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">19</td>
				<td style="text-align: center;" class="ford-tranzit-c-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="ford-tranzit-c-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="/arenda-mikroavtobusa/iveko-deili_4337">Ивеко Дейли с кондиционером</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">19</td>
				<td style="text-align: center;" class="iveco-daily-c-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="iveco-daily-c-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-mikroavtobusa/mersedes-sprinter-vip_4226">Мерседес Спринтер VIP</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">20</td>
				<td style="text-align: center;" class="m-sprinter-vip-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="m-sprinter-vip-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="/arenda-mikroavtobusa/mersedes-sprinter-515_3814">Мерседес Спринтер 515</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">20</td>
				<td style="text-align: center;" class="m-sprinter-n-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="m-sprinter-n-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-midiavtobusa/toiota-koaster_1826">Тойота Коастер</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">21</td>
				<td style="text-align: center;" class="toyota-coaster-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="toyota-coaster-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="/arenda-midiavtobusa/hendai-kaynti_5505">Хендай Каунти</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">28</td>
				<td style="text-align: center;" class="hyundai-county-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="hyundai-county-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-midiavtobusa/foksbas_5266">Фоксбас</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">32</td>
				<td style="text-align: center;" class="foxbus-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="foxbus-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="/arenda-midiavtobusa/hendai-aerotayn_7151">Хендай Аэротаун</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">33</td>
				<td style="text-align: center;" class="hyundai-aerotown-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="hyundai-aerotown-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-midiavtobusa/haiger_6531">Хайгер</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">35</td>
				<td style="text-align: center;" class="haiger-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="haiger-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="/arenda-tur-avtobusa/man-spalnik_6558">Ман</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">50</td>
				<td style="text-align: center;" class="man-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="man-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-tur-avtobusa/king-long_4976">Кинг-Лонг</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">50</td>
				<td style="text-align: center;" class="king-long-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="king-long-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="/arenda-big-tur-avtobusa/skaniya_3775">Скания</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">52</td>
				<td style="text-align: center;" class="scania-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="scania-graduate"><span></span> руб./час</td>
			</tr>
			<tr>
				<td>
					<div>
						<p>
							<a href="/arenda-big-tur-avtobusa/utong_5909">Ютонг</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">54</td>
				<td style="text-align: center;" class="yutong-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="yutong-graduate"><span></span> руб./час</td>
			</tr>
			<tr style="background: #F8F8F8;">
				<td>
					<div>
						<p>
							<a href="/arenda-big-tur-avtobusa/skaniya_4758">Скания</a>
						</p>
					</div>
				</td>
				<td style="text-align: center;">60</td>
				<td style="text-align: center;" class="scania-2-last-call"><span></span> руб./час</td>
				<td style="text-align: center;" class="scania-2-graduate"><span></span> руб./час</td>
			</tr>
		</tbody>
	</table>

	<script>
		$(function () {
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/toiota-hais', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.toyota-hais-last-call span').text(last_call_price);
				$('.toyota-hais-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/folksvagen-caddy', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.vw-caddy-last-call span').text(last_call_price);
				$('.vw-caddy-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/mersedes-vito', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.m-vito-last-call span').text(last_call_price);
				$('.m-vito-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/mersedes-v-klass', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.m-v-class-last-call span').text(last_call_price);
				$('.m-v-class-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/folksvagen-karavella_7286', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.vw-caravella-last-call span').text(last_call_price);
				$('.vw-caravella-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/hendai-n1', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.hyundai-h1-last-call span').text(last_call_price);
				$('.hyundai-h1-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/taiota-alfard', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.toyota-alfard-last-call span').text(last_call_price);
				$('.toyota-alfard-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/pejo-traveler', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.peugeot-traveler-last-call span').text(last_call_price);
				$('.peugeot-traveler-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/mercedes-viano-grey', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.m-viano-last-call span').text(last_call_price);
				$('.m-viano-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/sitroen-djampi', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.citroen-jumpy-last-call span').text(last_call_price);
				$('.citroen-jumpy-graduate span').text(graduate_price);
			});
			$.get('https://cors-anywhere.herokuapp.com/https://miniven-taxi.ru/hendai-grand-stareks_3742', function (result) {
				var last_call_price = $(result).find('.last-call-price').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.graduate-price').text().replace(/[^\d\.]/g, '');
				$('.hyundai-grand-last-call span').text(last_call_price);
				$('.hyundai-grand-graduate span').text(graduate_price);
			});
			$.get('/arenda-mikroavtobusa/mersedes-sprinter-vip_6875', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.m-sprinter-last-call span').text(last_call_price);
				$('.m-sprinter-graduate span').text(graduate_price);
			});
			$.get('/arenda-mikroavtobusa/pejo-bokser_3081', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.peugeot-boxer-last-call span').text(last_call_price);
				$('.peugeot-boxer-graduate span').text(graduate_price);
			});
			$.get('/arenda-mikroavtobusa/mersedes-sprinter-klassik_1846', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.m-sprinter-classic-last-call span').text(last_call_price);
				$('.m-sprinter-classic-graduate span').text(graduate_price);
			});
			$.get('/arenda-mikroavtobusa/ford-tranzit_5910', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.ford-tranzit-last-call span').text(last_call_price);
				$('.ford-tranzit-graduate span').text(graduate_price);
			});
			$.get('/arenda-mikroavtobusa/iveko-deili_4337', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.iveco-daily-last-call span').text(last_call_price);
				$('.iveco-daily-graduate span').text(graduate_price);
			});
			$.get('/arenda-mikroavtobusa/ford-tranzit_5910', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.ford-tranzit-c-last-call span').text(last_call_price);
				$('.ford-tranzit-c-graduate span').text(graduate_price);
			});
			$.get('/arenda-mikroavtobusa/iveko-deili_4337', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.iveco-daily-c-last-call span').text(last_call_price);
				$('.iveco-daily-c-graduate span').text(graduate_price);
			});
			$.get('/arenda-mikroavtobusa/mersedes-sprinter-vip_4226', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.m-sprinter-vip-last-call span').text(last_call_price);
				$('.m-sprinter-vip-graduate span').text(graduate_price);
			});
			$.get('/arenda-mikroavtobusa/mersedes-sprinter-515_3814', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.m-sprinter-n-last-call span').text(last_call_price);
				$('.m-sprinter-n-graduate span').text(graduate_price);
			});
			$.get('/arenda-midiavtobusa/toiota-koaster_1826', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.toyota-coaster-last-call span').text(last_call_price);
				$('.toyota-coaster-graduate span').text(graduate_price);
			});
			$.get('/arenda-midiavtobusa/hendai-kaynti_5505', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.hyundai-county-last-call span').text(last_call_price);
				$('.hyundai-county-graduate span').text(graduate_price);
			});
			$.get('/arenda-midiavtobusa/foksbas_5266', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.foxbus-last-call span').text(last_call_price);
				$('.foxbus-graduate span').text(graduate_price);
			});
			$.get('/arenda-midiavtobusa/hendai-aerotayn_7151', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.hyundai-aerotown-last-call span').text(last_call_price);
				$('.hyundai-aerotown-graduate span').text(graduate_price);
			});
			$.get('/arenda-midiavtobusa/haiger_6531', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.haiger-last-call span').text(last_call_price);
				$('.haiger-graduate span').text(graduate_price);
			});
			$.get('/arenda-tur-avtobusa/man-spalnik_6558', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.man-last-call span').text(last_call_price);
				$('.man-graduate span').text(graduate_price);
			});
			$.get('/arenda-tur-avtobusa/king-long_4976', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.king-long-last-call span').text(last_call_price);
				$('.king-long-graduate span').text(graduate_price);
			});
			$.get('/arenda-big-tur-avtobusa/skaniya_3775', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.scania-last-call span').text(last_call_price);
				$('.scania-graduate span').text(graduate_price);
			});
			$.get('/arenda-big-tur-avtobusa/utong_5909', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.yutong-last-call span').text(last_call_price);
				$('.yutong-graduate span').text(graduate_price);
			});
			$.get('/arenda-big-tur-avtobusa/skaniya_4758', function (result) {
				var last_call_price = $(result).find('.single-price-item.last-call').text().replace(/[^\d\.]/g, '');
				var graduate_price = $(result).find('.single-price-item.graduate').text().replace(/[^\d\.]/g, '');
				$('.scania-2-last-call span').text(last_call_price);
				$('.scania-2-graduate span').text(graduate_price);
			});
		});
	</script>

	<?php

	return ob_get_clean();
}
add_shortcode('price-table', 'show_cars_function');

add_filter('wp_calculate_image_sizes', '__return_false', 99);

add_filter('posts_results', 'cache_meta_data', 9999, 2);
function cache_meta_data($posts, $object)
{
	$posts_to_cache = array();
	if (empty($posts) || is_wp_error($posts) || is_single() || is_page() || count($posts) < 3)
		return $posts;
	foreach ($posts as $post) {
		if (isset($post->ID) && isset($post->post_type)) {
			$posts_to_cache[$post->ID] = 1;
		}
	}
	if (empty($posts_to_cache))
		return $posts;
	update_meta_cache('post', array_keys($posts_to_cache));
	unset($posts_to_cache);
	return $posts;
}
add_filter('disable_wpseo_json_ld_search', '__return_true');



function get_myname()
{

	$buses = get_posts(
		array(
			'posts_per_page' => -1,
			'post_type' => 'cars',
			'tax_query' => array(
				array(
					'taxonomy' => 'places_category',
					'field' => 'term_id',
					'terms' => get_queried_object()->term_id
				)
			)
		)
	);

	$buses_prices = [];

	foreach ($buses as $bus) {
		$buses_prices[] = (int) get_field('price', $bus);
	}

	$min_price = min($buses_prices);
	return $min_price;
}
// define the action for register yoast_variable replacments
function register_custom_yoast_variables()
{
	wpseo_register_var_replacement('%%prices%%', 'get_myname', 'advanced', ' ');
}
// Add action
add_action('wpseo_register_extra_replacements', 'register_custom_yoast_variables');







if (!wp_next_scheduled('get_crm_data_hook'))
	wp_schedule_event(time(), 'hourly', 'get_crm_data_hook');

add_action('get_crm_data_hook', 'get_crm_paams', 10, 3);
function get_crm_paams()
{
	$bus_field = file_get_contents('http://avto-tema.ru//api.php?method=get_statistics&cartype=34&customer=140&site=vash-perevozchik.ru');
	if ($bus_field) {
		update_field('field_5df1dc95d1f37', unserialize($bus_field), 'option');
	}
	$van_field = file_get_contents('http://avto-tema.ru//api.php?method=get_statistics&cartype=35&customer=140&site=vash-perevozchik.ru');
	if ($van_field) {
		update_field('field_5df1dffed1f38', unserialize($van_field), 'option');
	}
}

//COPYSTAR for RSS yandex turbopage
function my_custom_title_for_turbo($title)
{
	$title = 'Статья: ' . get_the_title();
	//удаляем эмоджи (яндекс выдает на них ошибку)
	$title = yturbo_remove_emoji($title);
	//устанавливаем заголовком название сайта, если заголовок пустой
	$title = yturbo_empty_title($title);
	//преобразуем спец. символы в html-сущности
	$title = esc_html($title);
	//обрезаем заголовок по словам, чтобы не превышать ограничение в 240 символов
	$title = yturbo_cut_by_words(237, $title);
	return $title;
}
add_filter('yturbo_custom_title', 'my_custom_title_for_turbo');

function yturbo_replace_src_links($content)
{
	$pattern = '/src="\/(.*?)"/i';
	$replacement = 'src="' . get_bloginfo('url') . '/$1"';
	$content = preg_replace($pattern, $replacement, $content);
	return $content;
}
add_filter('yturbo_the_content', 'yturbo_replace_src_links');
function yturbo_replace_date($content)
{
	$pattern = '%<pubDate>(.*?)</pubDate>%';
	$replacement = '<pubDate>' . date('F, d M Y H:i:s +0300') . '</pubDate>';// Tue, 19 Feb 2019 23:01:45 +0300
	$content = preg_replace($pattern, $replacement, $content);
	return $content;
}
add_filter('yturbo_the_content', 'yturbo_replace_date');

//!COPYSTAR for RSS yandex turbopage


//wp_clear_scheduled_hook( 'get_crm_data_hook', array('vitaliy060282@gmail.com', 'Тест тема', 'Тест сообщение') );
/********************************************************/
// Adding Dashicons in WordPress Front-end
/********************************************************/
function debug_load_dashicons_for_all_users()
{
	if (!is_admin()) {
		wp_enqueue_style('dashicons');
		// Временный код для проверки
		error_log('Dashicons добавлены в очередь стилей');
	}
}
add_action('wp_enqueue_scripts', 'debug_load_dashicons_for_all_users');

function force_load_dashicons()
{
	echo '<link rel="stylesheet" id="dashicons-css" href="' . includes_url('css/dashicons.min.css') . '" type="text/css" media="all" />';
}
add_action('wp_head', 'force_load_dashicons');

//добавление alt и title для миниатюр записей start
function wph_alt_title_for_thumbnail($html)
{
	$post_title = esc_attr(get_the_title());
	//добавляем alt
	$html = preg_replace('/(alt=")(.*?)(")/i', '$1' . $post_title . '$3', $html);
	//добавляем title
	$html = str_replace('/>', 'title="' . $post_title . '" />', $html);
	return $html;
}
add_filter('post_thumbnail_html', 'wph_alt_title_for_thumbnail', 10, 1);
//добавление alt и title для миниатюр записей end

//add_filter('wpseo_sitemap_entry', function ($url) {
//	if ($url['loc'] === 'https://www.vash-perevozchik.ru/avtobus-dlja-mezhdunarodnyh-pojezdok') {
//		return;
//	}
//
//	return $url;
//});

function wpdocs_dequeue_dashicon()
{
	if (current_user_can('update_core')) {
		return;
	}
	wp_deregister_style('dashicons');
}
add_action('wp_enqueue_scripts', 'wpdocs_dequeue_dashicon');


add_action('template_redirect', function () {
	global $post;
	if ((is_object_in_term($post->ID, 'purpose', 'mourning') && !is_object_in_term($post->ID, 'purpose', 'avtopark') && !is_object_in_term($post->ID, 'places_category', 'arenda-mikroavtobusa')) && !is_tax()) {
		global $wp_query;
		$wp_query->set_404(); //set to 404 not found page
		status_header(404);
	}
});

add_filter('layf_turbo_content_feed', 'custom_turbo_content_feed_filter', 100);
add_filter('layf_content_feed', 'custom_turbo_content_feed_filter', 100);

function priceFormat($price)
{
	$return = number_format((int) $price, 0, ',', ' ');

	return $return;
}
//function getCookiesArr()   {
//    $wishlist = [];
//    if (isset($_COOKIE['product'])) {
//        foreach ($_COOKIE['product'] as $name => $value) {
//            $name = htmlspecialchars($name);
//            $value = htmlspecialchars($value);
//            $wishlist[] = $value;
//        }
//    }
//    return $wishlist;
//}
function getCookiesArr()
{
	if (!isset($_COOKIE["wishlist"]) || $_COOKIE["wishlist"] === '') {
		return []; // Если куки нет или она пустая
	}

	$wishlist = explode(" ", $_COOKIE["wishlist"]);

	// Проверяем, что массив не пустой и не состоит из пустых значений
	if (empty(array_filter($wishlist))) {
		return [];
	}

	return $wishlist;
}

function allegro_get_seasons($day = null)
{
	$now = $day ? $day : date('z');
	$get_field = get_fields('option');

	$low_season_start = $get_field['low_season_start'];
	$low_season_end = $get_field['low_season_end'];

	$date['period']['low'] = get_date_by_number($low_season_start) . ' - ' . get_date_by_number($low_season_end);

	$mid_season_start = $get_field['mid_season_start'];
	$mid_season_end = $get_field['mid_season_end'];
	$mid_season_start_else = $get_field['mid_season_start_else'];
	$mid_season_end_else = $get_field['mid_season_end_else'];
	$date['period']['mid'] = get_date_by_number($mid_season_start) . ' - ' . get_date_by_number($mid_season_end) . '<br>' . get_date_by_number($mid_season_start_else) . ' - ' . get_date_by_number($mid_season_end_else);

	$hidht_season_start = $get_field['hidht_season_start'];
	$hidht_season_end = $get_field['hidht_season_end'];
	$hidht_season_start_else = $get_field['hidht_season_start_else'];
	$hidht_season_end_else = $get_field['hidht_season_end_else'];
	$date['period']['hight'] = get_date_by_number($hidht_season_start) . ' - ' . get_date_by_number($hidht_season_end) . '<br>' . get_date_by_number($hidht_season_start_else) . ' - ' . get_date_by_number($hidht_season_end_else);


	if ((int) $hidht_season_start_else > (int) $hidht_season_end_else) {
		$hidht_season_end_else += 365;
	}

	if (($now >= $low_season_start && $now <= $low_season_end)) {
		$date['season'] = 'low';
	} elseif (($now >= $mid_season_start && $now <= $mid_season_end) || ($now >= $mid_season_start_else && $now <= $mid_season_end_else)) {
		$date['season'] = 'mid';
	} elseif (($now >= $hidht_season_start && $now <= $hidht_season_end) || ($now >= $hidht_season_start_else && $now <= $hidht_season_end_else)) {
		$date['season'] = 'hight';
	} else {
		$date['season'] = 'uncnown';
		//перепроверка на высокий сезон
		if (is_date_in_range()) {
			$date['season'] = 'hight';
		}
	}

	return $date;
}

//перепроверка на высокий сезон
function is_date_in_range()
{
	$now = new DateTime();
	$year = $now->format('Y');
	// Создаем даты начала и конца диапазона для текущего года
	$start_date = new DateTime("$year-12-15");
	$end_date = new DateTime("$year-01-14");
	// Если текущая дата меньше 15 января, проверяем диапазон с прошлого года
	if ($now < $end_date) {
		$start_date->modify('-1 year');
	} else {
		$end_date->modify('+1 year');
	}
	// Проверяем, находится ли текущая дата в диапазоне
	return $now >= $start_date && $now <= $end_date;
}



function get_date_by_number($num)
{
	$_monthsList = array(
		".01" => "янв",
		".02" => "фев",
		".03" => "мар",
		".04" => "апр",
		".05" => "мая",
		".06" => "июн",
		".07" => "июл",
		".08" => "авг",
		".09" => "сен",
		".10" => "окт",
		".11" => "ноя",
		".12" => "дек"
	);

	// Используем високосный год (например, 2020) для корректной работы с 29 февраля
	$date = DateTime::createFromFormat('z Y', $num . ' 2020');
	if ($date === false) {
		return "Неверный номер дня";
	}

	$day = $date->format('d');
	$monthKey = $date->format('.m');

	if (!isset($_monthsList[$monthKey])) {
		return "Неверный месяц";
	}

	return $day . ' ' . $_monthsList[$monthKey];
}

function add_custom_headers()
{

	add_filter('rest_pre_serve_request', function ($value) {
		header('Access-Control-Allow-Headers: Authorization, X-WP-Nonce,Content-Type, X-Requested-With');
		header('Access-Control-Allow-Origin: *');
		header('Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE');
		header('Access-Control-Allow-Credentials: true');

		return $value;
	});
}
add_action('rest_api_init', 'add_custom_headers', 15);

// Social Media Shortcode


function wpdocs_social_func()
{

	$output = '<a style="margin-right:4px;" rel="nofollow" href="https://api.whatsapp.com/send?phone=' . str_replace(['+', ' ', '(', ')', '-', '+'], '', get_field('phone_messengers', 'option')) . '  &text=Здравствуйте.+Я+обращаюсь+с+сайта+vash-perevozchik.ru"><span class="whatsapp icon"></span></a><a style="margin-right:4px;" href="tg://resolve?domain=tkallegro"><span class="telegram icon"></span></a><span class="text">+7 925 295 76 95</span>';

	return $output;
}
add_action('init', 'wpdocs_add_custom_shortcode');

function wpdocs_add_custom_shortcode()
{
	add_shortcode('socialicons', 'wpdocs_social_func');
}

function viewed_cars()
{
	if (get_post_type() == 'cars') {
		if (isset($_COOKIE['viewed_cars']) && $_COOKIE['viewed_cars']) {
			$id = get_the_ID();
			$_cook = explode(',', $_COOKIE['viewed_cars']);

			if (!in_array($id, $_cook)) {
				$cook = $_COOKIE['viewed_cars'] . ',' . get_the_ID();
				setcookie('viewed_cars', $cook, time() + 60 * 60 * 24, '/', 'vash-perevozchik.ru');
			}
		} else {
			$cook = get_the_ID();
			setcookie('viewed_cars', $cook, time() + 60 * 60 * 24, '/', 'vash-perevozchik.ru');
		}
	}
}
add_action('wp', 'viewed_cars');

//Отключение публичных страниц у терминов "places_category"
add_action('template_redirect', 'true_slider_301');
function true_slider_301()
{
	if (is_tax('places_category', array(52, 53, 44))) {
		wp_redirect(home_url('/404/'));
		exit;
	}
}


function review_block_shortcode()
{
	ob_start(); ?>

	<?php
	$cataloxy_rating = str_ireplace(",", ".", get_field('cataloxy_rating', 'options'));
	$cataloxy_count = str_ireplace(",", ".", get_field('cataloxy_count', 'options'));
	$otzyvru_rating = str_ireplace(",", ".", get_field('otzyvru_rating', 'options'));
	$otzyvru_count = str_ireplace(",", ".", get_field('otzyvru_count', 'options'));
	$yell_rating = str_ireplace(",", ".", get_field('yell_rating', 'options'));
	$yell_count = str_ireplace(",", ".", get_field('yell_count', 'options'));

	$twogis_rating = str_ireplace(",", ".", get_field('twogis_rating', 'options'));
	$twogis_count = str_ireplace(",", ".", get_field('twogis_count', 'options'));
	$zoon_rating = str_ireplace(",", ".", get_field('zoon_rating', 'options'));
	$zoon_count = str_ireplace(",", ".", get_field('zoon_count', 'options'));
	$yandex_map_rating = str_ireplace(",", ".", get_field('yandex_map_rating', 'options'));
	$yandex_map_count = str_ireplace(",", ".", get_field('yandex_map_count', 'options'));

	$otzovik_rating = str_ireplace(",", ".", get_field('otzovik_rating', 'options'));
	$otzovik_count = str_ireplace(",", ".", get_field('otzovik_count', 'options'));
	$otzovy_moskvy_rating = str_ireplace(",", ".", get_field('otzovy_moskvy_rating', 'options'));
	$otzovy_moskvy_count = str_ireplace(",", ".", get_field('otzovy_moskvy_count', 'options'));

	?>
	<div class="b-reviewsmenu">
		<div class="reviews__item">
			<div class="reviews__rating">
				<div class="rating__stars">
					<span class="rating__stars-empty"></span>
					<span class="rating__stars-fill" style="width: <?php echo 20 * $yandex_map_rating; ?>%;"></span>
				</div>
				<div class="reviews__rating-num"><?php echo $yandex_map_rating; ?></div>
			</div>
			<div class="reviews__text"><?php echo $yandex_map_count; ?> отзывов на Яндекс картах</div>
			<div class="reviews__logo"><a
					href="https://yandex.ru/maps/org/allegro/208460491598/reviews/?ll=37.702544%2C55.810370&z=16"
					target="_blank" rel="nofollow"><img alt="yandex-logo" width="220"
						src="<?php echo get_template_directory_uri(); ?>/images/яндекс-карты.jpg"
						style="margin: 5px;max-width: 220px;width: 100%;"></a></div>
		</div>

		<div class="reviews__item">
			<div class="reviews__rating">
				<div class="rating__stars">
					<span class="rating__stars-empty"></span>
					<span class="rating__stars-fill" style="width: <?php echo 20 * $twogis_rating; ?>%;"></span>
				</div>
				<div class="reviews__rating-num"><?php echo $twogis_rating; ?></div>
			</div>
			<div class="reviews__text"><?php echo $twogis_count; ?> отзывов на 2GIS</div>
			<div class="reviews__logo"><a href="https://2gis.ru/moscow/firm/4504128908530503/tab/reviews" target="_blank"
					rel="nofollow"><img alt="2gis-logo" src="<?php echo get_template_directory_uri(); ?>/images/2-gis.jpg"
						style="margin: 5px;max-width: 2200px;width: 100%;" width="220"></a></div>
		</div>

		<div class="reviews__item">
			<div class="reviews__rating">
				<div class="rating__stars">
					<span class="rating__stars-empty"></span>
					<span class="rating__stars-fill" style="width: <?php echo 20 * $zoon_rating; ?>%;"></span>
				</div>
				<div class="reviews__rating-num"><?php echo $zoon_rating; ?></div>
			</div>
			<div class="reviews__text"><?php echo $zoon_count; ?> отзыва на Zoon</div>
			<div class="reviews__logo"><a
					href="https://zoon.ru/msk/autoservice/transportnaya_kompaniya_allegro_na_krasnobogatyrskoj_ulitse/"
					target="_blank" rel="nofollow"><img alt="zoon-logo" width="220"
						src="<?php echo get_template_directory_uri(); ?>/images/zoon.jpg"
						style="margin: 5px;max-width: 220px;width: 100%;"></a></div>
		</div>
	</div>

	<div class="b-reviewsmenu">
		<div class="reviews__item">
			<div class="reviews__rating">
				<div class="rating__stars">
					<span class="rating__stars-empty"></span>
					<span class="rating__stars-fill" style="width: <?php echo 20 * $otzovik_rating; ?>%;"></span>
				</div>
				<div class="reviews__rating-num"><?php echo $otzovik_rating; ?></div>
			</div>
			<div class="reviews__text"><?php echo $otzovik_count; ?> отзыва на Отзовик</div>
			<div class="reviews__logo"><a href="https://otzovik.com/reviews/transportnaya_kompaniya_allegro/"
					target="_blank" rel="nofollow"><img alt="yell-logo"
						src="<?php echo get_template_directory_uri(); ?>/images/otzovik_logo.svg"
						style="margin: 5px; width: 180px;"></a></div>
		</div>

		<div class="reviews__item">
			<div class="reviews__rating">
				<div class="rating__stars">
					<span class="rating__stars-empty"></span>
					<span class="rating__stars-fill" style="width: <?php echo 20 * $yell_rating; ?>%;"></span>
				</div>
				<div class="reviews__rating-num"><?php echo $yell_rating; ?></div>
			</div>
			<div class="reviews__text"><?php echo $yell_count; ?> отзывов на Yell</div>
			<div class="reviews__logo"><a href="https://www.yell.ru/moscow/com/transportnaya-kompaniya-allegro_14176727/"
					target="_blank" rel="nofollow"><img alt="yell-logo"
						src="<?php echo get_template_directory_uri(); ?>/images/yell-logo_158_58.png"
						style="margin: 5px; width: 158px; height: 58px;"></a></div>
		</div>
		<div class="reviews__item">
			<div class="reviews__rating">
				<div class="rating__stars">
					<span class="rating__stars-empty"></span>
					<span class="rating__stars-fill" style="width: <?php echo 20 * $otzovy_moskvy_rating; ?>%;"></span>
				</div>
				<div class="reviews__rating-num"><?php echo $otzovy_moskvy_rating; ?></div>
			</div>
			<div class="reviews__text"><?php echo $otzovy_moskvy_count; ?> отзыва на Справочник Москвы</div>
			<div class="reviews__logo"><a href="https://otzovy-moskvy.ru/firm/transportnaya-kompaniya-allegro-83549"
					target="_blank" rel="nofollow"><img alt="yell-logo"
						src="<?php echo get_template_directory_uri(); ?>/images/logo_moscow_1.png"
						style="margin: 0px; width: 222px;height: auto;"></a></div>
		</div>
	</div>


	<?php return ob_get_clean();
}
add_shortcode('review_block', 'review_block_shortcode');

// remove_filter('template_redirect', 'redirect_canonical');
// remove_action('template_redirect', 'wp_old_slug_redirect');




// Функция для оборачивания слов "Автобусы" и "автобус" в тег <noindex>
function wrapWordsWithNoindex($text)
{
	$pattern = '/\b(Автобусы|автобус)\b/u';
	$replacement = '<noindex>$1</noindex>';
	return preg_replace($pattern, $replacement, $text);
}

/**
 * og:image cars post type
 */
function alter_existing_opengraph_image($image)
{
	if (get_post_type() == 'cars') {
		$id = get_the_ID();
		$gal = get_field('gallery', $id);
		if ($gal && count($gal))
			$image = $gal[0]['url'];
	}
	return $image;
}
function change_opengraph_image_width($width)
{
	if (get_post_type() == 'cars') {
		$id = get_the_ID();
		$gal = get_field('gallery', $id);
		if ($gal && count($gal))
			$width = $gal[0]['width'];
	}
	return $width;
}
function change_opengraph_image_height($height)
{
	if (get_post_type() == 'cars') {
		$id = get_the_ID();
		$gal = get_field('gallery', $id);
		if ($gal && count($gal))
			$height = $gal[0]['height'];
	}
	return $height;
}
function change_opengraph_image_type($type)
{
	if (get_post_type() == 'cars') {
		$id = get_the_ID();
		$gal = get_field('gallery', $id);
		if ($gal && count($gal))
			$type = $gal[0]['mime_type'];
	}
	return $type;
}
add_filter('wpseo_opengraph_image', 'alter_existing_opengraph_image');
add_filter('wpseo_opengraph_image_width', 'change_opengraph_image_width');
add_filter('wpseo_opengraph_image_height', 'change_opengraph_image_height');
add_filter('wpseo_opengraph_image_type', 'change_opengraph_image_type');

add_filter('the_content', 'my_the_content_filter', 100000);
function my_the_content_filter($content)
{
	return html_entity_decode($content);
}

//добавим атрибуты alt и title к изображениям в the_content()
function add_title_alt_to_images($content)
{
	$post_title = get_the_title();

	libxml_use_internal_errors(true); // предупреждения
	$doc = new DOMDocument();
	$doc->loadHTML(mb_convert_encoding($content, 'HTML-ENTITIES', 'UTF-8'));

	$images = $doc->getElementsByTagName('img');

	foreach ($images as $img) {
		// alt
		if (!$img->hasAttribute('alt') || trim($img->getAttribute('alt')) === '') {
			$img->setAttribute('alt', $post_title);
		}

		// title
		if (!$img->hasAttribute('title') || trim($img->getAttribute('title')) === '') {
			$img->setAttribute('title', $post_title);
		}
	}

	// Сохраняем
	$body = $doc->getElementsByTagName('body')->item(0);
	$new_content = '';
	foreach ($body->childNodes as $child) {
		$new_content .= $doc->saveHTML($child);
	}

	return $new_content;
}
add_filter('the_content', 'add_title_alt_to_images');


function add_custom_menu_item($items, $args) {
    // Проверяем, что это нужное нам меню
    if ($args->menu_class === 'new-header__bot-menu') {
        $custom_item = '<li class="open-calculator">
            <a onclick="yaCounter17167285.reachGoal("use_calc");return true;" href="#">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M18.75 2.25H5.25C4.85218 2.25 4.47064 2.40804 4.18934 2.68934C3.90804 2.97064 3.75 3.35218 3.75 3.75V20.25C3.75 20.6478 3.90804 21.0294 4.18934 21.3107C4.47064 21.592 4.85218 21.75 5.25 21.75H18.75C19.1478 21.75 19.5294 21.592 19.8107 21.3107C20.092 21.0294 20.25 20.6478 20.25 20.25V3.75C20.25 3.35218 20.092 2.97064 19.8107 2.68934C19.5294 2.40804 19.1478 2.25 18.75 2.25ZM8.25 18.75C8.0275 18.75 7.80999 18.684 7.62498 18.5604C7.43998 18.4368 7.29578 18.2611 7.21064 18.0555C7.12549 17.85 7.10321 17.6238 7.14662 17.4055C7.19002 17.1873 7.29717 16.565 8.03052 16.5216C8.24875 16.4782 8.47495 16.5005 8.68052 16.5856C8.88609 16.6708 9.06179 16.815 9.1854 17C9.30902 17.185 9.375 17.4025 9.375 17.625C9.375 17.9234 9.25647 18.2095 9.0455 18.4205C8.83452 18.6315 8.54837 18.75 8.25 18.75ZM8.25 15C8.0275 15 7.80999 14.934 7.62498 14.8104C7.43998 14.6868 7.29578 14.5111 7.21064 14.3055C7.12549 14.1 7.10321 13.8738 7.14662 13.6555C7.19002 13.4373 7.29717 13.2368 7.4545 13.0795C7.61184 12.9222 7.81229 12.815 8.03052 12.7716C8.24875 12.7282 8.47495 12.7505 8.68052 12.8356C8.88609 12.9208 9.06179 13.065 9.1854 13.25C9.30902 13.435 9.375 13.6525 9.375 13.875C9.375 14.1734 9.25647 14.4595 9.0455 14.6705C8.83452 14.8815 8.54837 15 8.25 15ZM12 18.75C11.7775 18.75 11.56 18.684 11.375 18.5604C11.19 18.4368 11.0458 18.2611 10.9606 18.0555C10.8755 17.85 10.8532 17.6238 10.8966 17.4055C10.94 17.1873 11.0472 16.9868 11.2045 16.8295C11.3618 16.6722 11.5623 16.565 11.7805 16.5216C11.9988 16.4782 12.225 16.5005 12.4305 16.5856C12.6361 16.6708 12.8118 16.815 12.9354 17C13.059 17.185 13.125 17.4025 13.125 17.625C13.125 17.9234 13.0065 18.2095 12.7955 18.4205C12.5845 18.6315 12.2984 18.75 12 18.75ZM12 15C11.7775 15 11.56 14.934 11.375 14.8104C11.19 14.6868 11.0458 14.5111 10.9606 14.3055C10.8755 14.1 10.8532 13.8738 10.8966 13.6555C10.94 13.4373 11.0472 13.2368 11.2045 13.0795C11.3618 12.9222 11.5623 12.815 11.7805 12.7716C11.9988 12.7282 12.225 12.7505 12.4305 12.8356C12.6361 12.9208 12.8118 13.065 12.9354 13.25C13.059 13.435 13.125 13.6525 13.125 13.875C13.125 14.1734 13.0065 14.4595 12.7955 14.6705C12.5845 14.8815 12.2984 15 12 15ZM15.75 18.75C15.5275 18.75 15.31 18.684 15.125 18.5604C14.94 18.4368 14.7958 18.2611 14.7106 18.0555C14.6255 17.85 14.6032 17.6238 14.6466 17.4055C14.69 17.1873 14.7972 16.9868 14.9545 16.8295C15.1118 16.6722 15.3123 16.565 15.5305 16.5216C15.7488 16.4782 15.975 16.5005 16.1805 16.5856C16.3861 16.6708 16.5618 16.815 16.6854 17C16.809 17.185 16.875 17.4025 16.875 17.625C16.875 17.9234 16.7565 18.2095 16.5455 18.4205C16.3345 18.6315 16.0484 18.75 15.75 18.75ZM15.75 15C15.5275 15 15.31 14.934 15.125 14.8104C14.94 14.6868 14.7958 14.5111 14.7106 14.3055C14.6255 14.1 14.6032 13.8738 14.6466 13.6555C14.69 13.4373 14.7972 13.2368 14.9545 13.0795C15.1118 12.9222 15.3123 12.815 15.5305 12.7716C15.7488 12.7282 15.975 12.7505 16.1805 12.8356C16.3861 12.9208 16.5618 13.065 16.6854 13.25C16.809 13.435 16.875 13.6525 16.875 13.875C16.875 14.1734 16.7565 14.4595 16.5455 14.6705C16.3345 14.8815 16.0484 15 15.75 15ZM17.25 9.75C17.25 9.94891 17.171 10.1397 17.0303 10.2803C16.8897 10.421 16.6989 10.5 16.5 10.5H7.5C7.30109 10.5 7.11032 10.421 6.96967 10.2803C6.82902 10.1397 6.75 9.94891 6.75 9.75V6C6.75 5.80109 6.82902 5.61032 6.96967 5.46967C7.11032 5.32902 7.30109 5.25 7.5 5.25H16.5C16.6989 5.25 16.8897 5.32902 17.0303 5.46967C17.171 5.61032 17.25 5.80109 17.25 6V9.75Z"
                        fill="white" />
                </svg>
            </a>
        </li>';
        
        // Добавляем кастомный пункт в конец меню
        $items .= $custom_item;
    }
    
    return $items;
}
add_filter('wp_nav_menu_items', 'add_custom_menu_item', 10, 2);