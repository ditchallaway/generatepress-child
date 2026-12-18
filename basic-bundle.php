<?php
/**
 * Template Name: Basic Bundle
 * Template Post Type: page
 *
 * Partial Listing Image Pack ($49 · 3 Overhead Views) product page.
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
$dashboard_url         = home_url( '/dash' );
$overview_checkout_url = 'https://brokertricks.com/map/?cf6ro4a2lm=c88d107b-bce8-4a78-a98d-d4cd62e671b2&cfd3r3gjpt=3cac6d12-f07a-4637-97eb-4ffee4731a28';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Three clean overhead parcel boundary images at distinct zoom levels—close-up, mid-range, and wide context—drawn from official county records and delivered to your inbox in about 30 minutes.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>

<body <?php body_class( 'readyplat-page readyplat-basic-bundle' ); ?>>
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
        <a href="<?php echo esc_url( $basic_bundle_url ); ?>" class="is-current" aria-current="page">Partial Listing ($49)</a>
        <a href="<?php echo esc_url( $full_bundle_url ); ?>">Full Listing ($99)</a>
        <a href="#zoom-levels">3 Zoom Levels</a>
        <a href="#overview-faq">FAQ</a>
      </nav>

      <div class="topbar__cta">
        <?php if ( ! is_user_logged_in() ) : ?>
          <a href="<?php echo esc_url( $dashboard_url ); ?>" class="btn btn--topbar-login btn--sm">Log in</a>
        <?php else : ?>
          <a href="<?php echo esc_url( $dashboard_url ); ?>" class="btn btn--topbar-login btn--sm">Dashboard</a>
        <?php endif; ?>
        <a href="<?php echo esc_url( $overview_checkout_url ); ?>"
          class="btn btn--gold btn--sm">Order<span class="hide-sm"> Partial Listing ($49)</span> <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </header>

  <main id="main">
    <!-- =====================================================================
         1. PRODUCT HERO (Persona 1: Non-Technical Agent)
         ===================================================================== -->
    <section class="product-hero">
      <div class="container product-hero__grid">
        <div class="hero__copy">
          <a href="<?php echo esc_url( $home_page_url . '#packages' ); ?>" class="breadcrumb">← All image packs</a>

          <div class="hero__pill hero__pill--audience">
            <img src="<?php echo esc_url( $asset_base . 'avatars/audience-avatars.png' ); ?>" alt="" width="149" height="65" class="hero__avatars-img" aria-hidden="true">
            <div class="hero__audience-copy">
              <strong class="hero__audience-title">For Real Estate Professionals.</strong>
              <span class="hero__audience-roles">
                <span class="hero__audience-role"><span class="hero__audience-check" aria-hidden="true">✓</span> Agents</span>
                <span class="hero__audience-role"><span class="hero__audience-check" aria-hidden="true">✓</span> Listing Coordinators</span>
              </span>
            </div>
          </div>

          <h1 class="hero__title">
            Quick and Easy Property Line Images <span class="hero__title-accent">for Real Estate</span>
          </h1>

          <p class="hero__lead">
            Three crisp overhead boundary images at distinct zoom levels—drawn from official county records and
            delivered to your email in about 30 minutes. No software, no tech favors, no monthly subscription.
          </p>

          <div class="hero__actions">
            <a href="<?php echo esc_url( $overview_checkout_url ); ?>"
              class="btn btn--gold btn--lg">
              Order Partial Listing Image Pack ($49) <span class="btn__arrow" aria-hidden="true">→</span>
            </a>
          </div>

          <p class="inline-switch inline-switch--left">Listing without any photos yet? <a href="<?php echo esc_url( $full_bundle_url ); ?>">See the Full Listing Image Pack ($99) →</a></p>

          <div class="hero__proof-strip">
            <div class="hero__proof-item">
              <strong>Easy to Order</strong>
              <span>Simply point to your subject property on a map. Placing an order takes about two minutes.</span>
            </div>
            <div class="hero__proof-item">
              <strong>Fast Turnaround</strong>
              <span>MLS-ready images in about 30 min.</span>
            </div>
            <div class="hero__proof-item">
              <strong>No Monthly Subscription</strong>
              <span>Affordable one-time purchase of $49.</span>
            </div>
          </div>
        </div>

        <!-- Interactive Overhead Example Viewer -->
        <div class="hero__visual">
          <div class="hero-card" id="overview-viewer">
            <div class="hero-card__bar hero-card__bar--compact">
              <div class="hero-card__switch" role="group" aria-label="Switch example property">
                <button type="button" class="hero-switch-btn ov-prop-btn is-active" aria-pressed="true"
                  data-dir="Parcel_291365000"
                  data-label="0.4-ACRE LAKEFRONT LOT"
                  data-caption="0.4-acre lakefront lot — driveway, shoreline docks, and crisp parcel lines">
                  Lakefront
                </button>
                <button type="button" class="hero-switch-btn ov-prop-btn" aria-pressed="false"
                  data-dir="El-Dorado-County-California-1acres"
                  data-label="LAKE TAHOE, CA (1 ACRE)"
                  data-caption="1-acre Lake Tahoe parcel — home footprint, pier access, and wooded lot boundaries">
                  Tahoe
                </button>
                <button type="button" class="hero-switch-btn ov-prop-btn" aria-pressed="false"
                  data-dir="Clay-County-Kansas-0.5acres"
                  data-label="CLAY COUNTY, KS (0.5 ACRE)"
                  data-caption="Half-acre waterfront lot — street frontage, corners, and neighboring homes">
                  Infill
                </button>
                <button type="button" class="hero-switch-btn ov-prop-btn" aria-pressed="false"
                  data-dir="island"
                  data-label="PRIVATE ISLAND (3.3 ACRES)"
                  data-caption="3.3-acre private island — complete shoreline boundary and acreage callout">
                  Island
                </button>
              </div>
            </div>

            <div class="hero-card__frame">
              <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_291365000/1-Close-Up_Overhead.png' ); ?>"
                alt="0.4-acre lakefront lot — Close-Up Overhead" id="overview-img"
                width="1536" height="1024">
              <div class="hero-card__overlay-tag">
                <span class="status-dot" aria-hidden="true"></span>
                <span id="overview-sample-label">Close-Up Overhead</span>
              </div>
              <button type="button" class="hero-card__zoom" id="overview-zoom-btn" aria-label="View example full size"><span aria-hidden="true">⤢</span> Full size</button>
            </div>

            <!-- TODO: When a dedicated mid-zoom sample PNG (e.g. Mid-Range_Overhead.png) is added to example-images/, add a third .ov-zoom-btn here. -->
            <div class="ov-controls">
              <div class="ov-controls__group" role="group" aria-label="Switch overhead zoom level">
                <span class="ov-controls__label">Zoom View:</span>
                <button type="button" class="ov-zoom-btn is-active" aria-pressed="true"
                  data-file="1-Close-Up_Overhead" data-zoom-label="Close-Up Overhead">Close-Up Overhead</button>
                <button type="button" class="ov-zoom-btn" aria-pressed="false"
                  data-file="2-Wide-Angle_Overhead" data-zoom-label="Wide Context">Wide Context</button>
              </div>
              <span class="ov-controls__note">3 zoom levels delivered</span>
            </div>

            <div class="hero-card__footer">
              <p id="overview-sample-caption">0.4-acre lakefront lot — driveway, shoreline docks, and crisp parcel lines (Close-Up Overhead)</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         2. THREE OVERHEAD ZOOM LEVELS
         ===================================================================== -->
    <section class="section" id="zoom-levels">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow">What You Receive · $49</span>
          <h2 class="section-title">Show Both the Lot Details and the Neighborhood</h2>
          <p class="shots__lede">Every order includes three overhead views at distinct zoom levels—so buyers understand the property at a glance without you cropping or editing anything.</p>
        </div>

        <div class="zoom-grid">
          <div class="zoom-card reveal">
            <span class="why-card__num">01 · Close-Up</span>
            <h3>Close-Up Overhead</h3>
            <p>Tight framing straight down on the parcel so buyers clearly see lot corners, driveways, structures, and yard boundaries.</p>
          </div>
          <div class="zoom-card reveal">
            <span class="why-card__num">02 · Mid-Range</span>
            <h3>Mid-Range Overhead</h3>
            <p>Balanced framing that shows the full subject parcel alongside adjacent lots, road frontage, and immediate surroundings.</p>
          </div>
          <div class="zoom-card reveal">
            <span class="why-card__num">03 · Wide Context</span>
            <h3>Wide Context Overhead</h3>
            <p>Pulled-back neighborhood view highlighting main roads, nearby water, parks, and everything around the property.</p>
          </div>
        </div>

        <p class="inline-switch">Need angled aerial views around acreage or wooded land too? <a href="<?php echo esc_url( $full_bundle_url ); ?>">Switch to the Full Listing Image Pack ($99) →</a></p>
      </div>
    </section>

    <!-- =====================================================================
         3. HOW EASY ORDERING IS (Objection #1: "How hard/easy is it?")
         ===================================================================== -->
    <section class="section faq" id="how-easy">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <h2 class="section-title">Ordering Takes Two Minutes</h2>
          <p class="shots__lede">Nothing to install, no files to upload, and you confirm your exact lot line on screen before you pay.</p>
        </div>

        <div class="easy-steps">
          <div class="step-card reveal">
            <div class="step-card__top">
              <span class="step-card__num">01</span>
              <span class="step-card__time">Search</span>
            </div>
            <h3>Find your property on the map</h3>
            <p>Type the address on our nationwide parcel map. Official county boundary lines appear right on the map automatically.</p>
          </div>
          <div class="step-card reveal">
            <div class="step-card__top">
              <span class="step-card__num">02</span>
              <span class="step-card__time">Confirm</span>
            </div>
            <h3>Click your lot to confirm</h3>
            <p>Preview the highlighted parcel outline right on screen before you pay, so you know for sure you picked the right lot.</p>
          </div>
          <div class="step-card reveal">
            <div class="step-card__top">
              <span class="step-card__num">03</span>
              <span class="step-card__time">~30 min</span>
            </div>
            <h3>Check your inbox</h3>
            <p>In about 30 minutes, we email all three finished overhead boundary images directly to you—ready to upload.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         4. ZERO FILE HEADACHES (Objection #2: "Will I even be able to use them?")
         ===================================================================== -->
    <section class="section" id="easy-files">
      <div class="container">
        <div class="story-band__card reveal">
          <div>
            <h2 class="story-band__headline">No ZIP files. No software. Just <em>ready-to-upload</em> images.</h2>
          </div>
          <ul class="reassure-list">
            <li><strong>Individual image files in your inbox</strong> — Save each photo with one click. Never struggle with compressed ZIP folders or strange file extensions.</li>
            <li><strong>MLS &amp; listing-app ready</strong> — Sized for smooth uploading to your MLS so they push cleanly to Zillow, Redfin, Homes.com, Trulia, and LoopNet.</li>
            <li><strong>High-res print copies included</strong> — Drop straight into listing presentations, brochures, and flyers without resizing.</li>
            <li><strong>Done on your own in minutes</strong> — Add accurate lot lines to any listing without waiting on a photographer or colleague.</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         5. OVERVIEW FAQ
         ===================================================================== -->
    <section class="section faq" id="overview-faq">
      <div class="container faq__inner">
        <div class="section-header section-header--center">
          <h2 class="section-title">Frequently Asked Questions</h2>
        </div>

        <div class="faq-list">
          <details class="faq-item">
            <summary>Is it complicated to order or download the images?</summary>
            <p>Not at all. If you can search an address on a map and save a photo from your email, you have everything you need—no special software or extra accounts.</p>
          </details>
          <details class="faq-item">
            <summary>Will the images arrive in a ZIP file or a format my MLS won't accept?</summary>
            <p>No. You receive standard, ready-to-upload image files directly in your email—no unzipping, converting, or resizing needed for your MLS or print flyers.</p>
          </details>
          <details class="faq-item">
            <summary>Do I need a survey, plat map, or KML file?</summary>
            <p>No. Just click your property on our map. We pull the boundary lines directly from official county parcel records and let you preview them before checkout.</p>
          </details>
          <details class="faq-item">
            <summary>Are these meant to replace a legal land survey?</summary>
            <p>No. These are marketing images made to show location, lot lines, and surrounding context for listings and print materials.</p>
          </details>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         6. FINAL CTA BAR WITH INVERSE CROSS-JOURNEY LINK
         ===================================================================== -->
    <section class="final-cta" id="order-overview">
      <div class="container">
        <div class="final-cta__bar final-cta__bar--stacked reveal">
          <div>
            <h2 class="final-cta__title">Ready to Add Clean Lot Lines to Your Listing?</h2>
            <p>Three overhead boundary images at distinct zoom levels for $49—delivered to your inbox in about 30 minutes.</p>
          </div>
          <div class="final-cta__actions">
            <a href="<?php echo esc_url( $overview_checkout_url ); ?>"
              class="btn btn--gold btn--lg">
              Order Partial Listing Image Pack ($49) <span class="btn__arrow" aria-hidden="true">→</span>
            </a>
            <span class="final-cta__alt-label">Need more than overheads?</span>
            <a href="<?php echo esc_url( $full_bundle_url ); ?>" class="btn btn--ghost btn--wrap">
              I want to skip the drone shoot and get full 360° aerial coverage live today <span class="btn__arrow" aria-hidden="true">→</span>
            </a>
            <a href="<?php echo esc_url( $home_page_url . '#packages' ); ?>" class="final-cta__back">← Compare both image packs on the home page</a>
          </div>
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
        <a href="<?php echo esc_url( $full_bundle_url ); ?>">Full Listing ($99)</a>
        <a href="#overview-faq">FAQ</a>
      </div>
      <div class="footer__copy">© <span id="year"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> BrokerTricks. All rights reserved.</div>
    </div>
  </footer>

  <!-- Full-resolution lightbox -->
  <div class="modal" id="lightbox-modal" aria-hidden="true" role="dialog" aria-modal="true" aria-label="Full resolution example image">
    <div class="modal__backdrop" data-close-lightbox></div>
    <div class="modal__content modal__content--image">
      <button type="button" class="modal__close" data-close-lightbox aria-label="Close full size view">✕</button>
      <img src="" alt="" id="lightbox-img">
      <div class="modal__caption" id="lightbox-caption"></div>
    </div>
  </div>

  <?php wp_footer(); ?>
</body>

</html>
