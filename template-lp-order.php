<?php
/**
 * Template Name: Landing Page — Order Pack Selection
 * Description: Standalone 2-Pack ($49) vs 6-Pack ($99) order selection page.
 *
 * @package GeneratePressChild
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( have_posts() ) {
    the_post();
}

$alt_url  = brokertricks_get_template_page_url( 'template-lp-parcel-lines-alt.php', '/__none__' );
$main_url = brokertricks_get_template_page_url( 'template-lp-parcel-lines.php', '/__none__' );

if ( $alt_url !== home_url( '/__none__' ) ) {
    $back_url = $alt_url;
    $diy_url  = $alt_url . '#diy';
} elseif ( $main_url !== home_url( '/__none__' ) ) {
    $back_url = $main_url;
    $diy_url  = $main_url . '#free';
} else {
    $back_url = home_url( '/' );
    $diy_url  = home_url( '/#diy' );
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class( 'bt-lp bt-lp-order' ); ?>>
<?php wp_body_open(); ?>
<header><a class="logo" href="<?php echo esc_url( $back_url ); ?>">Ready<b>Plat</b></a><a class="back" href="<?php echo esc_url( $back_url ); ?>">← Back</a></header>
<main>
  <h1>Choose your pack</h1>
  <p class="sub">Delivered in <b>under 30 minutes</b>. 100% unbranded. Sourced from official county records.</p>
  <div class="grid">
    <div class="plan">
      <h2>2-Pack</h2><div class="price">$49</div>
      <ul><li>Close-up overhead</li><li>Wide-angle overhead</li><li>MLS-ready</li></ul>
      <!-- TODO: set checkout URL -->
      <a class="btn" href="#">Order 2-Pack →</a>
    </div>
    <div class="plan best">
      <span class="tag">BEST VALUE</span>
      <h2>6-Pack</h2><div class="price">$99</div>
      <ul><li>2 overheads + 4 cardinal views (N, S, E, W)</li><li>Complete listing set</li><li>MLS-ready</li></ul>
      <!-- TODO: set checkout URL -->
      <a class="btn" href="#">Order 6-Pack →</a>
    </div>
  </div>
  <p class="note">Prefer to do it yourself? <a href="<?php echo esc_url( $diy_url ); ?>" style="color:var(--ink)">Get the free Google Earth parcel lines.</a></p>
</main>
<?php wp_footer(); ?>
</body>
</html>
