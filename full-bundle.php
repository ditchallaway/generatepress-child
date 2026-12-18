<?php
/**
 * Template Name: Full Bundle
 * Template Post Type: page
 *
 * Full Listing Image Pack ($99 · Full 360° Coverage) product page.
 *
 * @package GeneratePressChild
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$asset_base           = trailingslashit( get_stylesheet_directory_uri() . '/assets/readyplat' );
$home_page_url        = brokertricks_get_template_page_url( 'readyplat-home.php', '/' );
$basic_bundle_url     = brokertricks_get_template_page_url( 'basic-bundle.php', '/basic-bundle/' );
$full_bundle_url      = brokertricks_get_template_page_url( 'full-bundle.php', '/full-bundle/' );
$dashboard_url        = home_url( '/dash' );
$listing_checkout_url = 'https://brokertricks.com/map/?cf6ro4a2lm=bd0197ce-24d8-459e-b46d-1ab48c9d5bc4&cfd3r3gjpt=df31d8f8-6168-4024-b713-6e882421fd6d';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Skip the drone shoot and go live today. Get overhead parcel line shots at distinct zoom levels plus North, South, East, and West angled aerials in about 30 minutes for $99.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>

<body <?php body_class( 'readyplat-page readyplat-full-bundle' ); ?>>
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
        <a href="<?php echo esc_url( $full_bundle_url ); ?>" class="is-current" aria-current="page">Full Listing ($99)</a>
        <a href="#views">360° Walkthrough</a>
        <a href="#vs-drone">Vs. Drone</a>
        <a href="#listing-faq">FAQ</a>
      </nav>

      <div class="topbar__cta">
        <?php if ( ! is_user_logged_in() ) : ?>
          <a href="<?php echo esc_url( $dashboard_url ); ?>" class="btn btn--topbar-login btn--sm">Log in</a>
        <?php else : ?>
          <a href="<?php echo esc_url( $dashboard_url ); ?>" class="btn btn--topbar-login btn--sm">Dashboard</a>
        <?php endif; ?>
        <a href="<?php echo esc_url( $listing_checkout_url ); ?>"
          class="btn btn--gold btn--sm">Order<span class="hide-sm"> Full Listing ($99)</span> <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </header>

  <main id="main">
    <!-- =====================================================================
         1. PRODUCT HERO (Persona 2: Early Adopter)
         ===================================================================== -->
    <section class="product-hero product-hero--centered">
      <div class="container product-hero__inner">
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
          Skip the Drone Shoot.<br>
          <span class="hero__title-accent">Go Live Today.</span>
        </h1>

        <p class="hero__lead">
          Get complete 360° aerial boundary coverage for any US property—sourced from official county records and
          delivered to your inbox in about 30 minutes for $99.
        </p>

        <div class="hero__actions">
          <a href="<?php echo esc_url( $listing_checkout_url ); ?>"
            class="btn btn--gold btn--lg">
            Order Full Listing Image Pack ($99) <span class="btn__arrow" aria-hidden="true">→</span>
          </a>
          <a href="#views" class="btn btn--outline-dark btn--lg">
            Inspect Real 360° Examples ↓
          </a>
        </div>

        <p class="inline-switch">Already have listing photos and only need overheads? <a href="<?php echo esc_url( $basic_bundle_url ); ?>">See the Partial Listing Image Pack ($49) →</a></p>

        <div class="hero__proof-strip">
          <div class="hero__proof-item">
            <strong>Live Today (~30 min)</strong>
            <span>No pilot scheduling, travel, or weather delays.</span>
          </div>
          <div class="hero__proof-item">
            <strong>$99 Flat One-Time</strong>
            <span>Fraction of a drone shoot—no recurring fees.</span>
          </div>
          <div class="hero__proof-item">
            <strong>Full 360° Coverage</strong>
            <span>Distinct overhead zooms + N / S / E / W angled views.</span>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         2. WHAT YOU GET — scroll-driven walkthrough of the full Listing Pack
         ===================================================================== -->
    <section class="section shots" id="views" aria-labelledby="shots-title">
      <div class="container shots__head reveal">
        <span class="eyebrow"><span class="eyebrow__dot"></span> What You Get</span>
        <h2 id="shots-title" class="section-title">Everything you need to list lots and land <em>today.</em></h2>
        <p class="shots__lede">Overhead views give buyers a clear, map-like perspective of where the lines sit, while a
          virtual camera orbits the property to capture every side. Scroll to walk around a real parcel.</p>
      </div>

      <div class="container shots__layout">
        <div class="stage">
          <div class="stage__frame" id="stage-frame" role="button" tabindex="0" aria-label="View current example image full size">
            <img class="stage__img is-on" id="img-a" alt="" decoding="async"
              src="<?php echo esc_url( $asset_base . 'example-images/Parcel_291365000/1-Close-Up_Overhead.png' ); ?>">
            <img class="stage__img" id="img-b" alt="" decoding="async">
            <span class="tick tl"></span><span class="tick tr"></span><span class="tick bl"></span><span
              class="tick br"></span>

            <div class="stage__label">
              <span class="stage__count" id="stage-count">01 / 06</span>
              <span class="stage__view" id="stage-view">Close-Up Overhead</span>
            </div>

            <div class="compass" id="compass" aria-hidden="true">
              <svg viewBox="0 0 100 100">
                <circle cx="50" cy="50" r="44" class="compass__ring" />
                <circle cx="50" cy="50" r="30" class="compass__ring compass__ring--in" />
                <circle cx="50" cy="50" r="6" class="compass__core" id="compass-core" />
                <g class="compass__dirs" font-family="IBM Plex Mono, monospace" font-weight="600" font-size="11"
                  text-anchor="middle">
                  <text data-d="N" x="50" y="16">N</text>
                  <text data-d="E" x="86" y="54">E</text>
                  <text data-d="S" x="50" y="92">S</text>
                  <text data-d="W" x="14" y="54">W</text>
                </g>
              </svg>
            </div>
          </div>

          <p class="stage__hint">Click the image to inspect full resolution</p>

          <div class="stage__bar">
            <div class="shot-tabs" role="tablist" aria-label="Choose an example property">
              <button class="shot-tab is-active" role="tab" aria-selected="true" data-prop="lake">Lakefront</button>
              <button class="shot-tab" role="tab" aria-selected="false" data-prop="farm">Farmland</button>
              <button class="shot-tab" role="tab" aria-selected="false" data-prop="coastal">Coastal</button>
              <button class="shot-tab" role="tab" aria-selected="false" data-prop="island">Island</button>
              <button class="shot-tab" role="tab" aria-selected="false" data-prop="ca">Tahoe</button>
            </div>
            <div class="shot-dots" id="shot-dots" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
          </div>
        </div>

        <ol class="shot-steps" id="shot-steps">
          <li class="shot-step" data-dir="top" data-file="1-Close-Up_Overhead" data-name="Close-Up Overhead">
            <span class="shot-step__n">01</span>
            <h3>The boundary, up close.</h3>
            <p>Straight down on the lot. Corners, structures and driveways sit inside one crisp yellow line.</p>
            <span class="shot-step__tag">Overhead · Close-Up</span>
          </li>
          <li class="shot-step" data-dir="top" data-file="2-Wide-Angle_Overhead" data-name="Wide-Angle Overhead">
            <span class="shot-step__n">02</span>
            <h3>The neighborhood, in context.</h3>
            <p>Pull back to show roads, neighbors, water and land around the parcel, so buyers see where it sits.</p>
            <span class="shot-step__tag">Overhead · Wide Context</span>
          </li>
          <li class="shot-step" data-dir="N" data-file="3-North_View" data-name="North View">
            <span class="shot-step__n">03</span>
            <h3>Looking north.</h3>
            <p>An angled aerial across the parcel. The line follows the land, not just the map.</p>
            <span class="shot-step__tag">Angled · North</span>
          </li>
          <li class="shot-step" data-dir="S" data-file="4-South_View" data-name="South View">
            <span class="shot-step__n">04</span>
            <h3>Looking south.</h3>
            <p>Show buyers exactly where the property ends and the view begins.</p>
            <span class="shot-step__tag">Angled · South</span>
          </li>
          <li class="shot-step" data-dir="E" data-file="5-East_View" data-name="East View">
            <span class="shot-step__n">05</span>
            <h3>Looking east.</h3>
            <p>Frontage, access and what lies just beyond the boundary.</p>
            <span class="shot-step__tag">Angled · East</span>
          </li>
          <li class="shot-step" data-dir="W" data-file="6-West_View" data-name="West View">
            <span class="shot-step__n">06</span>
            <h3>Looking west.</h3>
            <p>The last angle completes the picture: every side of the property, clearly outlined.</p>
            <span class="shot-step__tag">Angled · West</span>
          </li>
        </ol>
      </div>

      <div class="container">
        <p class="inline-switch">Only need the overhead perspectives? <a href="<?php echo esc_url( $basic_bundle_url ); ?>">Switch to the Partial Listing Image Pack ($49) →</a></p>
      </div>
    </section>

    <!-- =====================================================================
         3. DRONE VS READYPLAT + PLAIN MECHANICS
         ===================================================================== -->
    <section class="section" id="vs-drone">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <h2 class="section-title">How It Compares to a Drone Shoot</h2>
          <p class="shots__lede">We combine official county GIS parcel polygons with recent high-resolution satellite
            and 3D terrain imagery, then clean and enhance every angle for MLS and print.</p>
        </div>

        <div class="versus reveal">
          <div class="versus__col versus__col--old">
            <h3>Traditional Drone Shoot</h3>
            <ul>
              <li>Schedule a pilot, drive out, and wait on flyable weather (days)</li>
              <li>$250–$500+ per property—often coming back as mostly trees with no clear lot lines</li>
              <li>Struggles to fit large acreage or irregular tracts into a single frame</li>
              <li>Lot lines still have to be guessed and drawn manually afterward</li>
            </ul>
          </div>
          <div class="versus__col versus__col--new">
            <h3>Full Listing Image Pack ($99)</h3>
            <ul>
              <li>Order on the map in 2 minutes; MLS-ready images in ~30 minutes</li>
              <li>Flat $99 one-time purchase—no subscriptions or travel fees</li>
              <li>Cleanly frames 0.4-acre lots up to 260+ acre tracts from every side</li>
              <li>Official county parcel lines drawn accurately across all 360° angles</li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         4. LISTING PACK FAQ
         ===================================================================== -->
    <section class="section faq" id="listing-faq">
      <div class="container faq__inner">
        <div class="section-header section-header--center">
          <h2 class="section-title">Frequently Asked Questions</h2>
        </div>

        <div class="faq-list">
          <details class="faq-item">
            <summary>How do you create angled North, South, East, and West views without a drone?</summary>
            <p>We map official county parcel polygons onto high-resolution satellite and 3D terrain data from four
              cardinal angles, then process and enhance each frame so the boundary follows hills, trees, and water
              naturally.</p>
          </details>
          <details class="faq-item">
            <summary>Will sellers actually approve these for their listing?</summary>
            <p>Yes—inspect any of the five real deliveries in the 360° walkthrough above at full resolution. Sellers get
              clear boundary context from every side instead of vague ground shots or tree canopies.</p>
          </details>
          <details class="faq-item">
            <summary>Does this work on large acreage, dense timber, or sloped terrain?</summary>
            <p>Yes. That is where the Full Listing Image Pack shines most—where a drone has trouble framing the entire tract or
              showing where lines run through timber and ridgelines. We frame parcels from sub-acre lots up to 260+ acre
              tracts.</p>
          </details>
          <details class="faq-item">
            <summary>Can I confirm the exact boundary before paying?</summary>
            <p>Yes. You locate and preview the official county parcel outline right on our map before checkout, so you
              know you've selected the right property.</p>
          </details>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         5. FINAL CTA BAR WITH INVERSE CROSS-JOURNEY LINK
         ===================================================================== -->
    <section class="final-cta" id="order-listing">
      <div class="container">
        <div class="final-cta__bar final-cta__bar--stacked reveal">
          <div>
            <h2 class="final-cta__title">Have a Listing Ready to Go Live Today?</h2>
            <p>Get overhead zoom levels plus angled North, South, East, and West views in about 30 minutes for $99.</p>
          </div>
          <div class="final-cta__actions">
            <a href="<?php echo esc_url( $listing_checkout_url ); ?>"
              class="btn btn--gold btn--lg">
              Order Full Listing Image Pack ($99) <span class="btn__arrow" aria-hidden="true">→</span>
            </a>
            <span class="final-cta__alt-label">Only need overhead lot lines?</span>
            <a href="<?php echo esc_url( $basic_bundle_url ); ?>" class="btn btn--ghost btn--wrap">
              I already have listing photos and just want clean overhead lot lines <span class="btn__arrow" aria-hidden="true">→</span>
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
        <a href="<?php echo esc_url( $basic_bundle_url ); ?>">Partial Listing ($49)</a>
        <a href="#listing-faq">FAQ</a>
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
