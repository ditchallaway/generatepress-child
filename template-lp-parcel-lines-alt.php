<?php
/**
 * Template Name: Landing Page — Parcel Lines Alt (ReadyPlat)
 * Description: Standalone ReadyPlat landing page with interactive 6-view gallery and brutalist card styling.
 *
 * @package GeneratePressChild
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( have_posts() ) {
    the_post();
}

$order_url = brokertricks_get_template_page_url( 'template-lp-order.php', '/order/' );
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'bt-lp bt-lp-parcel-lines-alt' ); ?>>
<?php wp_body_open(); ?>
<nav id="nav"><div class="wrap"><a class="logo" href="#">Ready<b>Plat</b></a><a class="btn" href="<?php echo esc_url( $order_url ); ?>">Get Yours →</a></div></nav>

<header class="hero">
  <div class="hero-bg"></div>
  <svg class="parcel" viewBox="0 0 520 420" aria-hidden="true"><polygon points="60,60 470,20 500,300 230,390 40,230"/></svg>
  <div class="wrap">
    <h1>Parcel Line Images. <span>No Drone Required.</span></h1>
    <p>Get clear parcel line images for <b>any property in the US.</b> Sourced from <b>official county records</b> and MLS-ready for your listing in minutes.</p>
    <a class="btn" href="<?php echo esc_url( $order_url ); ?>">Get Yours in Under 30 Min →</a> <a class="btn ghost" href="#examples">See Real Examples ↓</a>
    <div class="chips"><span>⚡ Delivered in under 30 min</span><span>✓ 100% unbranded</span><span>✓ Nationwide coverage</span></div>
  </div>
</header>

<section class="proof"><div class="wrap">
  <div><strong>6</strong><small>images per property</small></div>
  <div><strong>50 states</strong><small>county GIS records</small></div>
  <div><strong>0.5 – 41+ ac</strong><small>lots of any size</small></div>
  <div><strong>&lt; 30 min</strong><small>order to inbox</small></div>
</div></section>

<section class="examples" id="examples"><div class="wrap">
  <div class="head rv"><div class="eyebrow">Real deliveries</div><h2>See exactly what <mark>your listing gets</mark></h2><p>Pick a property, then flip through all six images: overhead, wide, and four angled views.</p></div>
  <div class="tabs rv" id="tabs"></div>
  <div class="card rv">
    <div class="stage">
      <img id="main" alt="">
      <button class="arrow l" id="prev" aria-label="Previous">‹</button>
      <button class="arrow r" id="next" aria-label="Next">›</button>
      <div class="cap" id="cap"></div>
    </div>
    <div class="side">
      <div><h3 id="ptitle"></h3><p id="pmeta"></p></div>
      <div class="thumbs" id="thumbs"></div>
      <div class="ticks"><span>✓ Unbranded</span><span>✓ County GIS verified</span><span>✓ MLS-ready</span></div>
    </div>
  </div>
</div></section>

<section class="how"><div class="wrap">
  <div class="head rv"><div class="eyebrow">How it works</div><h2>Easy as <mark>1, 2, 3.</mark> Done in under 30 minutes.</h2><p>No software. No site visit. No drone.</p></div>
  <div class="steps">
    <div class="step rv"><b>1</b><h3>Tell us the property</h3><p>Address or parcel number. <em>About 1 minute.</em></p></div>
    <div class="step rv"><b>2</b><h3>We do the work</h3><p>We pull the county boundary and build your images. <em>Done for you.</em></p></div>
    <div class="step rv"><b>3</b><h3>Upload to your MLS</h3><p>Images land in your inbox, ready to post. <em>Under 30 min total.</em></p></div>
  </div>
<div style="text-align:center;margin-top:44px"><a class="btn" href="<?php echo esc_url( $order_url ); ?>">Get Yours in Under 30 Min →</a></div>
</div></section>

<section class="diy" id="diy"><div class="wrap rv">
  <h2>Want to make them yourself for free?</h2>
  <p>Download our <strong>FREE</strong> parcel boundary for Google Earth and we'll show you how to make your own at zero cost.</p>
  <!-- TODO: point href at the real download / opt-in URL -->
  <a class="btn" href="#">Download FREE Parcel Lines for Google Earth</a>
  <small>No credit card. Includes a step-by-step tutorial.</small>
</div></section>

<footer>© ReadyPlat by BrokerTricks</footer>

<?php wp_footer(); ?>
</body>
</html>
