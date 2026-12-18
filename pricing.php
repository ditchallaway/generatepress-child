<?php
/**
 * Template Name: Pricing
 * Template Post Type: page
 *
 * Dedicated ReadyPlat pricing page (conversion tracking & dashboard "Order New" destination).
 *
 * @package GeneratePressChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$asset_base            = trailingslashit( get_stylesheet_directory_uri() . '/assets/readyplat' );
$home_page_url         = brokertricks_get_template_page_url( 'readyplat-home.php', '/' );
$basic_bundle_url      = brokertricks_get_template_page_url( 'basic-bundle.php', '/basic-bundle/' );
$full_bundle_url       = brokertricks_get_template_page_url( 'full-bundle.php', '/full-bundle/' );
$pricing_page_url      = brokertricks_get_template_page_url( 'pricing.php', '/pricing/' );
$dashboard_url         = home_url( '/dash' );
$overview_checkout_url = 'https://brokertricks.com/map/?cf6ro4a2lm=c88d107b-bce8-4a78-a98d-d4cd62e671b2&cfd3r3gjpt=3cac6d12-f07a-4637-97eb-4ffee4731a28';
$listing_checkout_url  = 'https://brokertricks.com/map/?cf6ro4a2lm=bd0197ce-24d8-459e-b46d-1ab48c9d5bc4&cfd3r3gjpt=df31d8f8-6168-4024-b713-6e882421fd6d';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Choose your ReadyPlat parcel line image pack: Partial Listing Image Pack ($49) or Full Listing Image Pack ($99). Preview your lot on the map before you pay.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>

<body <?php body_class( 'readyplat-page readyplat-pricing' ); ?>>
  <?php wp_body_open(); ?>
  <a class="skip-link" href="#main">Skip to main content</a>
  <!-- =====================================================================
       TOP NAVIGATION
       ===================================================================== -->
  <header class="topbar">
    <div class="container topbar__inner">
      <a href="<?php echo esc_url( $home_page_url ); ?>" class="brand" aria-label="ReadyPlat Home">
        <span class="brand__mark" aria-hidden="true">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
            <path d="M4 7.5L14.5 4L20 11.5L16.5 20L5.5 17.5L4 7.5Z" stroke="currentColor" stroke-width="2.4"
              stroke-linejoin="round" />
            <circle cx="14.5" cy="4" r="2" fill="currentColor" />
            <circle cx="20" cy="11.5" r="2" fill="currentColor" />
            <circle cx="16.5" cy="20" r="2" fill="currentColor" />
            <circle cx="5.5" cy="17.5" r="2" fill="currentColor" />
            <circle cx="4" cy="7.5" r="2" fill="currentColor" />
          </svg>
        </span>
        <span class="brand__name">ReadyPlat</span>
        <span class="brand__tag">by BrokerTricks</span>
      </a>

      <nav class="topbar__nav" aria-label="Page sections">
        <a href="<?php echo esc_url( $basic_bundle_url ); ?>">Partial Listing ($49)</a>
        <a href="<?php echo esc_url( $full_bundle_url ); ?>">Full Listing ($99)</a>
        <a href="<?php echo esc_url( $pricing_page_url ); ?>" class="is-current" aria-current="page">Pricing</a>
        <a href="#pricing-faq">FAQ</a>
      </nav>

      <div class="topbar__cta">
        <?php if ( ! is_user_logged_in() ) : ?>
          <a href="<?php echo esc_url( $dashboard_url ); ?>" class="btn btn--topbar-login btn--sm">Log in</a>
        <?php else : ?>
          <a href="<?php echo esc_url( $dashboard_url ); ?>" class="btn btn--topbar-login btn--sm">Dashboard</a>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <main id="main">
    <!-- =====================================================================
         1. IMAGE PACK PRICING
         ===================================================================== -->
    <section class="section order-section order-section--page" id="packages" aria-labelledby="packages-title">
      <div class="container">
        <div class="order-shell">
          <div class="order-shell__header">
            <p class="eyebrow eyebrow--gold">One-Time Purchase · No Subscription</p>
            <h1 class="order-shell__title" id="packages-title">Only Pay For What You Need.</h1>
            <p class="order-shell__lede">Pick the image pack that matches where your listing stands right now—you can always switch if you want to compare.</p>
          </div>

          <ul class="pricing-grid" role="list">
            <!-- PARTIAL LISTING IMAGE PACK (PERSONA 1) -->
            <li class="plan-card">
              <div class="plan-card__head">
                <div>
                  <p class="plan-card__kicker">3 Overhead Views</p>
                  <h2 class="plan-card__name">Partial Listing Image Pack</h2>
                </div>
                <p class="plan-card__price-wrap"><span class="plan-card__price">$49</span></p>
              </div>
              <p class="plan-card__best-if">Already have listing photos and just need clear lot lines?</p>
              <a href="<?php echo esc_url( $overview_checkout_url ); ?>" class="pack-showcase" tabindex="-1" aria-hidden="true">
                <img src="<?php echo esc_url( $asset_base . 'packs/partial-listing-pack.jpg' ); ?>"
                  alt="Partial Listing Image Pack showing 3 overhead zoom levels"
                  width="1024" height="1024">
              </a>
              <p class="plan-card__fit">Best for agents who already have listing photos and need an attractive boundary line image—at three overhead zoom levels—so potential buyers know exactly what is for sale.</p>
              <div class="plan-card__actions">
                <a href="<?php echo esc_url( $overview_checkout_url ); ?>" class="btn btn--dark btn--lg btn--block">Order Partial Listing Pack ($49) <span class="btn__arrow" aria-hidden="true">→</span></a>
                <a href="<?php echo esc_url( $basic_bundle_url ); ?>" class="plan-card__direct">Not sure yet? See real examples &amp; details →</a>
              </div>
            </li>

            <!-- FULL LISTING IMAGE PACK (PERSONA 2) -->
            <li class="plan-card">
              <div class="plan-card__head">
                <div>
                  <p class="plan-card__kicker">Full 360° Coverage</p>
                  <h2 class="plan-card__name">Full Listing Image Pack</h2>
                </div>
                <p class="plan-card__price-wrap">
                  <span class="plan-card__price">$99</span>
                </p>
              </div>
              <p class="plan-card__best-if">No photos yet and want to list the property right away?</p>
              <a href="<?php echo esc_url( $listing_checkout_url ); ?>" class="pack-showcase" tabindex="-1" aria-hidden="true">
                <img src="<?php echo esc_url( $asset_base . 'packs/full-listing-pack.jpg' ); ?>"
                  alt="Full Listing Image Pack showing 3 overhead zoom levels plus North, South, East, and West views"
                  width="1024" height="1024">
              </a>
              <p class="plan-card__fit">Best for agents without any photos who still want to list the property right away—three overhead zoom levels plus North, South, East, and West angled aerials.</p>
              <div class="plan-card__actions">
                <a href="<?php echo esc_url( $listing_checkout_url ); ?>" class="btn btn--gold btn--lg btn--block">Order Full Listing Pack ($99) <span class="btn__arrow" aria-hidden="true">→</span></a>
                <a href="<?php echo esc_url( $full_bundle_url ); ?>" class="plan-card__direct">Not sure yet? See real examples &amp; details →</a>
              </div>
            </li>
          </ul>

          <p class="order-shell__trust"><strong>Preview your lot on the map before you pay.</strong> Ready-to-upload images arrive in your inbox in about 30 minutes—no software or ZIP files.</p>

          <!-- FREE DIY KIT: secondary path, below the paid options -->
          <div class="diy-card" aria-labelledby="diy-title">
            <div class="diy-card__visual" aria-hidden="true">
              <svg viewBox="0 0 120 90" width="120" height="90" fill="none">
                <path d="M18 30L70 14L102 46L84 78L28 70L18 30Z" stroke="currentColor" stroke-width="3.5" stroke-linejoin="round" />
                <circle cx="70" cy="14" r="4.5" fill="currentColor" /><circle cx="102" cy="46" r="4.5" fill="currentColor" />
                <circle cx="84" cy="78" r="4.5" fill="currentColor" /><circle cx="28" cy="70" r="4.5" fill="currentColor" />
                <circle cx="18" cy="30" r="4.5" fill="currentColor" />
              </svg>
              <span class="diy-card__file">parcel.kml</span>
            </div>
            <div class="diy-card__body">
              <div class="diy-card__head">
                <h2 class="diy-card__title" id="diy-title">Rather Do It Yourself? <span>Get the DIY Kit Free.</span></h2>
                <p class="diy-card__price"><span class="plan-card__price">$0</span></p>
              </div>
              <ul class="diy-card__list">
                <li>Your parcel's boundary as a KML file, from county records</li>
                <li>Step-by-step tutorial using free tools</li>
                <li>Practical tips for a clean, listing-ready result</li>
              </ul>
              <p class="diy-card__note">Plan on about an hour using free tools—no processing or enhancement included.</p>
            </div>
            <div class="diy-card__actions">
              <!-- TODO (wire-up): DIY kit flow (KML + walkthrough delivery) -->
              <a href="#" class="btn btn--ghost btn--lg btn--block">Get the Free Kit <span class="btn__arrow" aria-hidden="true">→</span></a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         2. PRICING FAQ
         ===================================================================== -->
    <section class="section faq" id="pricing-faq">
      <div class="container faq__inner">
        <div class="section-header section-header--center">
          <h2 class="section-title">Frequently Asked Questions</h2>
        </div>

        <div class="faq-list">
          <details class="faq-item">
            <summary>How does ordering work?</summary>
            <p>Placing an order is simple and takes about two minutes. Just find your property on our nationwide parcel
              map and click your lot—official parcel lines appear right on the map so you don't have to guess where
              your property sits.</p>
          </details>
          <details class="faq-item">
            <summary>How long does delivery take, and will I be able to use the files?</summary>
            <p>Orders are typically ready in about 30 minutes and emailed straight to your inbox. You receive standard,
              MLS-ready web and high-res print image files—ready to upload directly to your MLS or listing apps with no
              extra formatting or technical steps.</p>
          </details>
          <details class="faq-item">
            <summary>Do I need to upload a survey or KML file?</summary>
            <p>No. Just find the property on our map and click it. We pull the lot lines directly from official county
              parcel records.</p>
          </details>
          <details class="faq-item">
            <summary>Are these meant to replace a legal land survey?</summary>
            <p>No. These are marketing images made to show location, lot lines, and surrounding context for listings
              and print materials.</p>
          </details>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container footer__inner">
      <div class="footer__brand">
        <strong>ReadyPlat</strong> <span>by BrokerTricks · Parcel Line Images from Official County Records</span>
      </div>
      <div class="footer__links">
        <a href="<?php echo esc_url( $home_page_url ); ?>">Home</a>
        <a href="<?php echo esc_url( $basic_bundle_url ); ?>">Partial Listing ($49)</a>
        <a href="<?php echo esc_url( $full_bundle_url ); ?>">Full Listing ($99)</a>
        <a href="#pricing-faq">FAQ</a>
      </div>
      <div class="footer__copy">© <span id="year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> BrokerTricks. All rights reserved.</div>
    </div>
  </footer>

  <?php wp_footer(); ?>
</body>

</html>
