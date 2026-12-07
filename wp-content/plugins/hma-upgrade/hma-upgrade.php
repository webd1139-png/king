<?php
/**
 * Plugin Name: Hybrid Motors Africa – Site Upgrade
 * Description: The Hybrid Motors Africa design system, logo intro and premium homepage hero, layered on top of the Motors theme. It changes only how the site looks: no content, prices, logo files or settings are modified. Deactivate it to return to the previous look instantly.
 * Version: 0.2.0
 * Author: Hybrid Motors Africa
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * Text Domain: hma-upgrade
 */

defined( 'ABSPATH' ) || exit;

define( 'HMA_UPGRADE_VERSION', '0.2.0' );
define( 'HMA_UPGRADE_URL', plugin_dir_url( __FILE__ ) );
define( 'HMA_UPGRADE_DIR', plugin_dir_path( __FILE__ ) );

/** Business details shown in the new sections (taken from the existing site). */
function hma_upgrade_contact() {
	return array(
		'whatsapp'      => '233546519148',        // "Whatsapp us on" number on the vehicle pages
		'whatsapp_text' => 'Hello Hybrid Motors Africa, I would like to ask about a vehicle.',
		'hours'         => 'Mon – Sat 8:00 – 19:00',
	);
}

/* ------------------------------------------------------------------ */
/* Styles and fonts                                                    */
/* ------------------------------------------------------------------ */
add_action(
	'wp_enqueue_scripts',
	static function () {
		$file = HMA_UPGRADE_DIR . 'assets/css/hma-design-system.css';
		wp_enqueue_style(
			'hma-design-system',
			HMA_UPGRADE_URL . 'assets/css/hma-design-system.css',
			array(),
			HMA_UPGRADE_VERSION . '-' . ( file_exists( $file ) ? filemtime( $file ) : '0' )
		);
	},
	999
);

add_filter(
	'body_class',
	static function ( $classes ) {
		$classes[] = 'hma-ds';
		if ( is_front_page() ) {
			$classes[] = 'hma-home';
		}
		return $classes;
	}
);

/* ------------------------------------------------------------------ */
/* Stage 4 – logo intro                                                */
/* Shown once per visit, skippable, never for reduced motion or bots.  */
/* The page underneath is fully rendered, so search engines see it.    */
/* ------------------------------------------------------------------ */
add_action(
	'wp_head',
	static function () {
		$font = esc_url( HMA_UPGRADE_URL . 'assets/fonts/playfair-display-italic-600-latin.woff2' );
		echo '<link rel="preload" href="' . $font . '" as="font" type="font/woff2" crossorigin>' . "\n";
		if ( is_front_page() ) {
			$m = hma_upgrade_media();
			echo '<link rel="preload" as="image" href="' . esc_url( $m['hero'] ) . '" imagesrcset="' . esc_attr( $m['hero_srcset'] ) . '" imagesizes="100vw" fetchpriority="high">' . "\n";
		}
		?>
<script>/* HMA intro: decide before the page paints */
(function(){try{var d=document.documentElement,n=navigator.userAgent||'';
var demo=/[?&]intro=1/.test(location.search);/* ?intro=1 always replays it (for demos) */
if(!demo&&sessionStorage.getItem('hmaIntroSeen'))return;
if(!demo&&window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)return;
if(/bot|crawl|spider|slurp|lighthouse|pagespeed|headless/i.test(n)||navigator.webdriver)return;
d.classList.add('hma-intro-on');sessionStorage.setItem('hmaIntroSeen','1');}catch(e){}})();
</script>
		<?php
	},
	1
);

add_action(
	'wp_body_open',
	static function () {
		$m = hma_upgrade_media();
		?>
<?php $ib = HMA_UPGRADE_URL . 'assets/img/intro/'; ?>
<div class="hma-intro" id="hma-intro" aria-hidden="true">
	<span class="hma-intro__road"></span>
	<span class="hma-intro__sparks"><?php for ( $i = 0; $i < 16; $i++ ) : ?><i style="--x:<?php echo (int) ( ( $i * 37 + 11 ) % 100 ); ?>;--d:<?php echo esc_attr( number_format( ( $i % 5 ) * 0.35, 2 ) ); ?>s;--s:<?php echo (int) ( 2 + $i % 3 ); ?>"></i><?php endfor; ?></span>
	<span class="hma-intro__ripple"></span>
	<span class="hma-intro__line"></span>
	<span class="hma-intro__flash"></span>
	<div class="hma-intro__mark" style="--hma-logo-mask:url('<?php echo esc_url( $ib . 'logo-full.webp' ); ?>')">
		<span class="hma-intro__ambient"></span>
		<?php foreach ( array( 'car', 'plug', 'bolt', 'hma', 'dot', 'hybrid', 'motors' ) as $part ) : ?>
		<img class="hma-L hma-L--<?php echo esc_attr( $part ); ?>" src="<?php echo esc_url( $ib . 'logo-' . $part . '.webp' ); ?>" width="900" height="570" alt="" decoding="sync">
		<?php endforeach; ?>
		<span class="hma-intro__glint"></span>
		<span class="hma-intro__sheen"></span>
	</div>
	<div class="hma-intro__charge"><span class="hma-intro__charge-label">Charging the future</span><span class="hma-intro__charge-track"><span class="hma-intro__charge-fill"></span></span><span class="hma-intro__charge-pct"><b id="hma-intro-pct">0</b>%</span></div>
	<span class="hma-intro__weave"></span>
	<p class="hma-intro__tagline"><span class="hma-intro__helper">Electric mobility for</span> <em class="hma-intro__key">Ghana &amp; Uganda</em></p>
</div>
<script>
(function(){var d=document.documentElement;if(!d.classList.contains('hma-intro-on'))return;
var el=document.getElementById('hma-intro'),done=false,started=false;
function end(){if(done)return;done=true;d.classList.add('hma-intro-leaving');setTimeout(function(){d.classList.remove('hma-intro-on','hma-intro-go','hma-intro-leaving','hma-intro-full');},1300);}
/* no visible skip button (owner's choice); Esc or a click still ends it */
document.addEventListener('keydown',function(e){if(e.key==='Escape')end();});el&&el.addEventListener('click',end);
/* begin only when the logo parts are loaded and on screen, so a slow page never hides the show */
function go(){if(started)return;started=true;d.classList.add('hma-intro-go');d.setAttribute('data-hma-go',Math.round(performance.now()));
 /* charging counter 0 -> 100 % while the logo assembles (0.3 s - 2.6 s) */
 var pct=document.getElementById('hma-intro-pct'),t0=performance.now()+300;
 (function tick(t){var p=Math.max(0,Math.min(1,(t-t0)/2300));if(pct)pct.textContent=Math.round(100*(1-Math.pow(1-p,2.2)));if(p<1&&!done)requestAnimationFrame(tick);else if(p>=1)d.classList.add('hma-intro-full');})(performance.now());
 requestAnimationFrame(function(){requestAnimationFrame(function(){setTimeout(end,5600);});});}
var imgs=el?el.querySelectorAll('img'):[],left=imgs.length;
Array.prototype.forEach.call(imgs,function(i){if(i.complete){left--;}else{i.addEventListener('load',function(){if(--left<=0)go();});i.addEventListener('error',go);}});
if(left<=0)go();setTimeout(go,1800);})();
</script>
		<?php
	},
	1
);

/* ------------------------------------------------------------------ */
/* Stage 5 – upgraded homepage slider                                  */
/* The same 7 slides, photos and wording as the old "Home Slider"      */
/* (Slider Revolution), redesigned. The old slider is only hidden.     */
/* ------------------------------------------------------------------ */
function hma_upgrade_slides() {
	$charger = 'Every vehicle comes with a free gift of a 7kW home charger from HMA';
	$stock   = home_url( '/inventory/' );
	$stories = home_url( '/testimonies/' );
	return array(
		array( 'img' => '2025/05/electric-cars.jpg', 'pos' => '60% 60%', 'chips' => array( 'Electric car', 'EV' ), 'title' => 'VW ID4', 'price' => '$43.3K', 'tagline' => 'The future is here', 'note' => $charger, 'cta' => 'View the stock', 'link' => $stock ),
		array( 'img' => '2025/07/HMA-Delivered-scaled.jpg', 'pos' => '55% 40%', 'chips' => array( 'Full electric', 'SUV WM-EX5' ), 'title' => 'Delivered to Major Micheal', 'sub' => 'Ghana Army', 'cta' => 'Learn more', 'link' => $stories ),
		array( 'img' => '2025/12/testimonies-hma.jpg', 'pos' => '50% 35%', 'chips' => array( 'Brand new 2025', 'Changan Deepal S07' ), 'title' => 'Mr. Benjamin Baidoo', 'sub' => 'From Diaoso', 'cta' => 'Read customer stories', 'link' => $stories ),
		array( 'img' => '2025/12/543179599_122181026456503044_127111136490521408_n.jpg', 'pos' => '55% 45%', 'chips' => array( 'GWM Haval', 'F5 SUV' ), 'title' => 'Delivered to a great client of ours', 'cta' => 'Learn more', 'link' => $stories ),
		array( 'img' => '2025/12/IMG_20251123_162422-scaled.jpg', 'pos' => '55% 50%', 'chips' => array( 'Fully electric 2025 BYD', '4WD SUV' ), 'title' => 'Titanium 3', 'sub' => 'To Dr. Benedict in Ghana', 'cta' => 'Learn more', 'link' => $stories ),
		array( 'img' => '2025/05/byd-han-scaled-1.jpg', 'pos' => '62% 60%', 'chips' => array( 'Pure electric car', 'PHEVs' ), 'title' => '2025 BYD Han', 'price' => '$45.6K', 'tagline' => 'The future is here', 'note' => $charger, 'cta' => 'View the stock', 'link' => $stock ),
		array( 'img' => '2025/05/cars-for-sale.jpg', 'pos' => '55% 55%', 'chips' => array( 'PHEV' ), 'title' => 'Jetour T2', 'price' => '$38.2K', 'tagline' => 'Save 78.2% on fuel', 'note' => 'We source and sell all types of electric cars: sedans and saloons, SUVs, pickups, family vans, buses, P.S.Vs and more.', 'cta' => 'View the stock', 'link' => $stock ),
	);
}

/** Image URL plus responsive sizes from the media library (falls back to the plain file). */
function hma_upgrade_img( $rel ) {
	$up  = wp_get_upload_dir();
	$url = trailingslashit( $up['baseurl'] ) . $rel;
	$id  = attachment_url_to_postid( $url );
	if ( ! $id ) {
		$id = attachment_url_to_postid( str_replace( '-scaled.', '.', $url ) );
	}
	$srcset = $id ? wp_get_attachment_image_srcset( $id, 'full' ) : '';
	return array( 'src' => $url, 'srcset' => $srcset ? $srcset : '' );
}

function hma_upgrade_media() {
	$up    = wp_get_upload_dir();
	$first = hma_upgrade_slides();
	$img   = hma_upgrade_img( $first[0]['img'] );
	return array(
		'logo'        => trailingslashit( $up['baseurl'] ) . '2025/05/HYBRID-MOTORS-AFRICA-MAIN-LOGO-700x443.png', // header/other uses
		'hero'        => $img['src'],
		'hero_srcset' => $img['srcset'],
	);
}

function hma_upgrade_hero_html() {
	$c      = hma_upgrade_contact();
	$wa     = 'https://wa.me/' . $c['whatsapp'] . '?text=' . rawurlencode( $c['whatsapp_text'] );
	$slides = hma_upgrade_slides();
	$n      = count( $slides );
	ob_start();
	?>
<section class="hma-hero hma-slider" aria-roledescription="carousel" aria-label="Hybrid Motors Africa highlights" data-interval="6500">
	<h1 class="hma-sr-only">Hybrid Motors Africa – electric and plug-in hybrid vehicles in Ghana and Uganda</h1>
	<div class="hma-slider__track">
	<?php foreach ( $slides as $i => $s ) :
		$img = hma_upgrade_img( $s['img'] ); ?>
		<article class="hma-slide<?php echo 0 === $i ? ' is-active' : ''; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' of ' . $n ); ?>"<?php echo 0 === $i ? '' : ' aria-hidden="true"'; ?>>
			<img class="hma-slide__bg" src="<?php echo esc_url( $img['src'] ); ?>"<?php if ( $img['srcset'] ) : ?> srcset="<?php echo esc_attr( $img['srcset'] ); ?>" sizes="100vw"<?php endif; ?> alt="" style="object-position:<?php echo esc_attr( $s['pos'] ); ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?> decoding="async">
			<div class="hma-slide__shade" aria-hidden="true"></div>
			<div class="hma-hero__inner hma-slide__content">
				<p class="hma-hero__eyebrow"><?php foreach ( $s['chips'] as $chip ) : ?><span><?php echo esc_html( $chip ); ?></span><?php endforeach; ?></p>
				<h2 class="hma-hero__title hma-slide__title"><?php echo esc_html( $s['title'] ); ?></h2>
				<?php if ( ! empty( $s['sub'] ) ) : ?><p class="hma-slide__sub"><?php echo esc_html( $s['sub'] ); ?></p><?php endif; ?>
				<?php if ( ! empty( $s['price'] ) || ! empty( $s['tagline'] ) ) : ?>
				<div class="hma-slide__offer">
					<?php if ( ! empty( $s['price'] ) ) : ?><p class="hma-slide__price"><?php echo esc_html( $s['price'] ); ?></p><?php endif; ?>
					<?php if ( ! empty( $s['tagline'] ) ) : ?><p class="hma-slide__tagline"><em><?php echo esc_html( $s['tagline'] ); ?></em></p><?php endif; ?>
				</div>
				<?php endif; ?>
				<?php if ( ! empty( $s['note'] ) ) : ?><p class="hma-hero__lead hma-slide__note"><?php echo esc_html( $s['note'] ); ?></p><?php endif; ?>
				<div class="hma-hero__actions">
					<a class="hma-btn hma-btn--primary" href="<?php echo esc_url( $s['link'] ); ?>"<?php echo 0 === $i ? '' : ' tabindex="-1"'; ?>><?php echo esc_html( $s['cta'] ); ?></a>
					<a class="hma-btn hma-btn--ghost" href="<?php echo esc_url( $wa ); ?>" target="_blank" rel="noopener"<?php echo 0 === $i ? '' : ' tabindex="-1"'; ?>>
						<svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.3-.4.7-1.4.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>
						Chat on WhatsApp
					</a>
				</div>
			</div>
		</article>
	<?php endforeach; ?>
	</div>
	<div class="hma-slider__controls">
		<p class="hma-slider__count" aria-hidden="true"><span class="hma-slider__current">01</span> / <?php echo esc_html( sprintf( '%02d', $n ) ); ?></p>
		<div class="hma-slider__dots" role="tablist" aria-label="Choose a slide">
		<?php for ( $i = 0; $i < $n; $i++ ) : ?>
			<button type="button" class="hma-slider__dot<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" aria-label="<?php echo esc_attr( 'Slide ' . ( $i + 1 ) ); ?>"><span></span></button>
		<?php endfor; ?>
		</div>
		<button type="button" class="hma-slider__arrow hma-slider__prev" aria-label="Previous slide"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" d="M15 5l-7 7 7 7"/></svg></button>
		<button type="button" class="hma-slider__arrow hma-slider__next" aria-label="Next slide"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>
		<button type="button" class="hma-slider__pause" aria-label="Pause the slideshow" aria-pressed="false"><svg aria-hidden="true" width="16" height="16" viewBox="0 0 24 24"><path fill="currentColor" d="M7 5h3v14H7zM14 5h3v14h-3z"/></svg></button>
	</div>
	<span class="hma-weave-band hma-hero__weave" aria-hidden="true"></span>
</section>
<script>
(function(){
var root=document.currentScript.previousElementSibling;if(!root||!root.classList.contains('hma-slider'))return;
var slides=root.querySelectorAll('.hma-slide'),dots=root.querySelectorAll('.hma-slider__dot'),cur=root.querySelector('.hma-slider__current'),
pauseBtn=root.querySelector('.hma-slider__pause'),n=slides.length,i=0,timer=null,userPaused=false,
reduce=window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches,ms=+root.getAttribute('data-interval')||6500;
root.style.setProperty('--hma-slide-ms',ms+'ms');
function show(k){k=(k+n)%n;if(k===i)return;
 slides[i].classList.remove('is-active');slides[i].setAttribute('aria-hidden','true');
 slides[i].querySelectorAll('a').forEach(function(a){a.tabIndex=-1;});
 dots[i].classList.remove('is-active');dots[i].setAttribute('aria-selected','false');
 i=k;slides[i].classList.add('is-active');slides[i].removeAttribute('aria-hidden');
 slides[i].querySelectorAll('a').forEach(function(a){a.removeAttribute('tabindex');});
 dots[i].classList.add('is-active');dots[i].setAttribute('aria-selected','true');
 if(cur)cur.textContent=(i<9?'0':'')+(i+1);restart();}
function stop(){clearInterval(timer);timer=null;root.classList.add('is-paused');}
function start(){if(reduce||userPaused||document.hidden)return;clearInterval(timer);root.classList.remove('is-paused');timer=setInterval(function(){show(i+1);},ms);}
function restart(){if(timer){start();}
 dots.forEach(function(d){var s=d.querySelector('span');if(s){s.style.animation='none';void s.offsetWidth;s.style.animation='';}});}
root.querySelector('.hma-slider__next').addEventListener('click',function(){show(i+1);});
root.querySelector('.hma-slider__prev').addEventListener('click',function(){show(i-1);});
dots.forEach(function(d,k){d.addEventListener('click',function(){show(k);});});
pauseBtn.addEventListener('click',function(){userPaused=!userPaused;pauseBtn.setAttribute('aria-pressed',userPaused?'true':'false');
 pauseBtn.setAttribute('aria-label',userPaused?'Play the slideshow':'Pause the slideshow');userPaused?stop():start();});
/* keeps sliding automatically; only the pause button (or reduced-motion setting) stops it */
root.addEventListener('keydown',function(e){if(e.key==='ArrowRight')show(i+1);if(e.key==='ArrowLeft')show(i-1);});
var x0=null;root.addEventListener('touchstart',function(e){x0=e.touches[0].clientX;},{passive:true});
root.addEventListener('touchend',function(e){if(x0===null)return;var dx=e.changedTouches[0].clientX-x0;if(Math.abs(dx)>45)show(dx<0?i+1:i-1);x0=null;},{passive:true});
document.addEventListener('visibilitychange',function(){document.hidden?stop():start();});
if(reduce){userPaused=true;root.classList.add('is-paused');}
start();
})();
</script>
	<?php
	return ob_get_clean();
}

$GLOBALS['hma_upgrade_main_loop'] = false;
add_action(
	'loop_start',
	static function ( $query ) {
		// The drop-down menus are built before this point; the page's own content after it.
		if ( $query instanceof WP_Query && $query->is_main_query() ) {
			$GLOBALS['hma_upgrade_main_loop'] = true;
		}
	}
);

function hma_upgrade_prepend_hero( $content ) {
	static $done = false;
	if ( $done || is_admin() || ! is_front_page() || empty( $GLOBALS['hma_upgrade_main_loop'] ) ) {
		return $content;
	}
	if ( (int) get_the_ID() !== (int) get_option( 'page_on_front' ) ) {
		return $content;
	}
	$done = true;
	return hma_upgrade_hero_html() . $content;
}
add_filter( 'elementor/frontend/the_content', 'hma_upgrade_prepend_hero', 20 );
add_filter( 'the_content', 'hma_upgrade_prepend_hero', 20 );

/**
 * Stage 6: the inventory opens in grid view (several cars per row, 21 per page)
 * instead of the one-car-per-row list. Visitors can still pick list view
 * with the view buttons. No setting in the database is changed.
 */
function hma_upgrade_default_grid( $value, $key = '' ) {
	if ( 'listing_view_type' === $key || 'listing_view_type_mobile' === $key ) {
		return 'grid';
	}
	return $value;
}
add_filter( 'motors_vl_get_nuxy_mod', 'hma_upgrade_default_grid', 99, 2 );

/**
 * Footer "Social Network" widget: show each network with its official
 * brand-coloured logo, its name and the real handle taken from the saved link.
 * The widget's own links and settings are not changed.
 */
function hma_upgrade_social_label( $net, $url ) {
	$path = trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' );
	$first = $path ? explode( '/', $path )[0] : '';
	switch ( $net ) {
		case 'instagram':
		case 'x-twitter':
		case 'twitter':
			return $first ? '@' . $first : 'Hybrid Motors Africa';
		case 'youtube':
		case 'tiktok':
			return ( $first && '@' === $first[0] ) ? $first : 'Hybrid Motors Africa';
		default:
			return 'Hybrid Motors Africa';
	}
}
function hma_upgrade_social_widget( $instance, $widget, $args ) {
	if ( ! is_object( $widget ) || 'socials' !== $widget->id_base ) {
		return $instance;
	}
	ob_start();
	$widget->widget( $args, $instance );
	$html = ob_get_clean();
	$names = array(
		'facebook'  => 'Facebook',
		'x-twitter' => 'X',
		'twitter'   => 'X',
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'youtube'   => 'YouTube',
		'tiktok'    => 'TikTok',
	);
	$html = preg_replace_callback(
		'#<li>\s*<a href="([^"]+)"([^>]*)>\s*<i class="fab fa-([a-z-]+)"></i>\s*</a>\s*</li>#',
		function ( $m ) use ( $names ) {
			$url  = html_entity_decode( $m[1] );
			$net  = $m[3];
			$name = isset( $names[ $net ] ) ? $names[ $net ] : ucfirst( $net );
			return sprintf(
				'<li class="hma-soc hma-soc--%1$s"><a href="%2$s" target="_blank" rel="noopener me"><span class="hma-soc__logo" aria-hidden="true"><i class="fab fa-%1$s"></i></span><span class="hma-soc__text"><span class="hma-soc__name">%3$s</span><span class="hma-soc__handle">%4$s</span></span></a></li>',
				esc_attr( $net ),
				esc_url( $url ),
				esc_html( $name ),
				esc_html( hma_upgrade_social_label( $net, $url ) )
			);
		},
		$html
	);
	echo str_replace( 'widget_socials list-unstyled', 'widget_socials hma-socials list-unstyled', $html ); // phpcs:ignore
	return false; // already printed
}
add_filter( 'widget_display_callback', 'hma_upgrade_social_widget', 10, 3 );

/**
 * Footer credit line (owner request): "Designed by BorgTech AI".
 * Replaces the text through the theme's own filter; the saved theme
 * setting is not changed. The year updates automatically.
 */
function hma_upgrade_footer_credit( $value, $key = '' ) {
	if ( 'footer_copyright_text' !== $key ) {
		return $value;
	}
	return sprintf(
		'Copyright &copy; %1$s <a href="%2$s">Hybrid Motors Africa</a><span class="hma-credit-sep" aria-hidden="true"></span>Designed by <span class="hma-credit">BorgTech AI</span>',
		gmdate( 'Y' ),
		esc_url( home_url( '/' ) )
	);
}
add_filter( 'stm_me_get_nuxy_mod', 'hma_upgrade_footer_credit', 99, 2 );

/* Stage 8: HMA Dashboard (most-viewed cars, newsroom, news ticker, currency). */
require_once HMA_UPGRADE_DIR . 'includes/admin-centre.php';

/* Currency switcher with flags and symbols (owner request, 2026-12-04). */
require_once HMA_UPGRADE_DIR . 'includes/currency-flags.php';

/* Live exchange rates from a free API, checked every 6 hours (owner request, 2026-12-04). */
require_once HMA_UPGRADE_DIR . 'includes/fx-live.php';

/* Site-wide premium motion: scroll reveal, count-up, hover shine (owner request, 2026-12-04). */
require_once HMA_UPGRADE_DIR . 'includes/motion.php';

/* Car search: header search panel + homepage search bar, instant results (owner request, 2026-12-04). */
require_once HMA_UPGRADE_DIR . 'includes/search.php';

/* Stage 9: online car payments with Paystack (owner decision 2026-12-04). OFF and TEST mode by default. */
require_once HMA_UPGRADE_DIR . 'includes/payments.php';

/* Owner brief 2026-12-04: "HMA Advantage" section + office contact band on the homepage (added, nothing removed). */
require_once HMA_UPGRADE_DIR . 'includes/advantage.php';

/* Owner brief design 2026-12-04: hero search panel, Popular / Sell / Latest News sections, menu additions (added, nothing removed). */
require_once HMA_UPGRADE_DIR . 'includes/home-design.php';

/* Header logo animation in the installed arthurcbrooks timing style (logo file unchanged). */
require_once HMA_UPGRADE_DIR . 'includes/logo-motion.php';

/* Meta (Facebook/Instagram) Pixel: off until the owner's Pixel ID is entered (HMA Dashboard → Meta Pixel). */
require_once HMA_UPGRADE_DIR . 'includes/meta-pixel.php';
/* "Cinematic text" headings (arthurcbrooks skill style): serif-italic key word + ghost-line word reveal. */
require_once HMA_UPGRADE_DIR . 'includes/cinematic.php';

/* Step 8: seller registration (phone with country code / email; Google & TikTok once keys are saved; QR code). */
require_once HMA_UPGRADE_DIR . 'includes/seller-signup.php';

/* Fingerprint / Face ID sign-in for sellers (passkeys / WebAuthn): biometrics stay on the user's device. */
// Switched OFF (boss's revamp prompt, 2026-12-05: "Do NOT add fingerprint, Face ID or biometric authentication right now").
// The file is kept; remove the two slashes below to switch it back on later.
// require_once HMA_UPGRADE_DIR . 'includes/passkeys.php';

/* Website security hardening: CVE-2025-4322 shield, login guard, XML-RPC off, headers, Security page. */
require_once HMA_UPGRADE_DIR . 'includes/security.php';

/* Seller activity → admin: activity log, email alerts, Approve / Reject with reason. */
require_once HMA_UPGRADE_DIR . 'includes/seller-activity.php';

/* Seller account (dashboard): overview, my cars with status, account details, password, fingerprint / face sign-in. */
require_once HMA_UPGRADE_DIR . 'includes/seller-account.php';


/* Keys from a .env file one folder above the public site (Paystack, Google, TikTok, HMA_SITE_URL). */
require_once HMA_UPGRADE_DIR . 'includes/env.php';

/* Homepage revamp (boss: "looks like the old website"): new hero, own instant tabs, body types; slider moved lower, old sections only hidden. */
require_once HMA_UPGRADE_DIR . 'includes/home-revamp.php';

/* Checkout page: premium Paystack checkout (card / Mobile Money / bank transfer) on the tested payment flow. */
require_once HMA_UPGRADE_DIR . 'includes/checkout.php';

/* New header (revamp "make it 10/10"): fresh sticky header + phone menu; old theme header only hidden. */
require_once HMA_UPGRADE_DIR . 'includes/header-revamp.php';

/* Inventory + car page revamp ("make all 10/10"): intro band, modern cards, car page clean-up, sticky phone bar. */
require_once HMA_UPGRADE_DIR . 'includes/pages-revamp.php';

/* Phone polish: tidier layout on phones only (long description "Read more", compact footer, forms, banners). */
require_once HMA_UPGRADE_DIR . 'includes/mobile-polish.php';
