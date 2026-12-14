<?php
/**
 * Template Name: ReadyPlat Home
 * Template Post Type: page
 *
 * Main ReadyPlat landing page (two-path persona fork + Free DIY kit).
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
$overview_checkout_url = 'https://brokertricks.com/map/?cf6ro4a2lm=c88d107b-bce8-4a78-a98d-d4cd62e671b2&cfd3r3gjpt=3cac6d12-f07a-4637-97eb-4ffee4731a28';
$listing_checkout_url  = 'https://brokertricks.com/map/?cf6ro4a2lm=bd0197ce-24d8-459e-b46d-1ab48c9d5bc4&cfd3r3gjpt=df31d8f8-6168-4024-b713-6e882421fd6d';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Get clear, MLS-ready parcel line images for any property in the US. Sourced from official county records and delivered to your inbox in about 30 minutes.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <?php wp_head(); ?>
</head>

<body <?php body_class( 'readyplat-page readyplat-home' ); ?>>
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
        <a href="<?php echo esc_url( $basic_bundle_url ); ?>">Overview ($49)</a>
        <a href="<?php echo esc_url( $full_bundle_url ); ?>">Listing Pack ($99)</a>
        <a href="#packages">Compare</a>
        <a href="#faq">FAQ</a>
      </nav>

      <div class="topbar__cta">
        <a href="#packages" class="btn btn--gold btn--sm">Order<span class="hide-sm"> Your Parcel Images</span> <span aria-hidden="true">→</span></a>
      </div>
    </div>
  </header>

  <main id="main">
    <!-- =====================================================================
         1. ABOVE THE FOLD (Hero + Visual Proof)
         ===================================================================== -->
    <section class="hero">
      <div class="container hero__grid">
        <div class="hero__copy">
          <div class="hero__pill hero__pill--audience">
            <img src="<?php echo esc_url( $asset_base . 'avatars/audience-avatars.png' ); ?>" alt="" width="149" height="65" class="hero__avatars-img" aria-hidden="true">
            <span>For Agents &amp; Listing Coordinators</span>
          </div>

          <h1 class="hero__title">
            Parcel Line Images.<br>
            <span class="hero__title-accent">No Drone Required.</span>
          </h1>

          <p class="hero__lead">
            Get clear, MLS-ready parcel line images for any property in the US. Sourced from official county records
            and delivered to your inbox in about 30 minutes.
          </p>

          <div class="hero__actions">
            <a href="#packages" class="btn btn--gold btn--lg">
              Order Your Parcel Images <span class="btn__arrow" aria-hidden="true">→</span>
            </a>
          </div>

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
              <span>Affordable one-time purchase, starting at $49.</span>
            </div>
          </div>
        </div>

        <!-- Hero visual: auto-cycling slider. The <img> below is the static fallback (works without JS). -->
        <div class="hero__visual">
          <div class="hero-card" id="hero-slider">
            <div class="hero-card__bar hero-card__bar--compact">
              <div class="hero-card__switch" role="group" aria-label="Switch example property">
                <button type="button" class="hero-switch-btn is-active" aria-pressed="true"
                  data-hero-src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/1-Close-Up_Overhead.png' ); ?>"
                  data-hero-label="Overhead · Close-Up"
                  data-hero-caption="Large acreage — 263.8-acre riverfront farmland with road frontage and acreage label">
                  Farmland
                </button>
                <button type="button" class="hero-switch-btn" aria-pressed="false"
                  data-hero-src="<?php echo esc_url( $asset_base . 'example-images/island/3-North_View.png' ); ?>"
                  data-hero-label="Angled · North"
                  data-hero-caption="Private island — 3.3-acre wooded island shown from an angled 360° aerial view">
                  Island
                </button>
                <button type="button" class="hero-switch-btn" aria-pressed="false"
                  data-hero-src="<?php echo esc_url( $asset_base . 'example-images/Robertson-County-Texas-41acres/3-North_View.png' ); ?>"
                  data-hero-label="Angled · North"
                  data-hero-caption="Ranch &amp; timber — 41-acre tract angled north to show surrounding countryside and lake">
                  Ranch
                </button>
                <button type="button" class="hero-switch-btn" aria-pressed="false"
                  data-hero-src="<?php echo esc_url( $asset_base . 'example-images/El-Dorado-County-California-1acres/1-Close-Up_Overhead.png' ); ?>"
                  data-hero-label="Overhead · Close-Up"
                  data-hero-caption="Waterfront estate — 1-acre lakefront parcel with private dock and wooded lot lines">
                  Waterfront
                </button>
                <button type="button" class="hero-switch-btn" aria-pressed="false"
                  data-hero-src="<?php echo esc_url( $asset_base . 'example-images/Clay-County-Kansas-0.5acres/2-Wide-Angle_Overhead.png' ); ?>"
                  data-hero-label="Overhead · Wide"
                  data-hero-caption="Infill lot — half-acre waterfront lot with street frontage and neighboring homes">
                  Infill
                </button>
              </div>
            </div>

            <div class="hero-card__frame">
              <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/1-Close-Up_Overhead.png' ); ?>"
                alt="Aerial property image of 263.8-acre riverfront farmland with a crisp yellow county parcel boundary line" id="hero-preview-img"
                width="1536" height="1024">
              <div class="hero-card__overlay-tag">
                <span class="status-dot" aria-hidden="true"></span>
                <span id="hero-sample-label">Overhead · Close-Up</span>
              </div>
              <button type="button" class="hero-card__zoom" id="hero-zoom-btn" aria-label="View example full size"><span aria-hidden="true">⤢</span> Full size</button>
              <div class="hero-card__progress" aria-hidden="true"><span id="hero-progress"></span></div>
            </div>

            <div class="hero-card__footer">
              <button type="button" class="hero-card__pause" id="hero-pause-btn" aria-pressed="false">
                <span class="hero-card__pause-icon" aria-hidden="true"></span><span class="hero-card__pause-text">Pause</span>
              </button>
              <p id="hero-sample-caption">Large acreage — 263.8-acre riverfront farmland with road frontage and acreage
                label</p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         2. MLS & LISTING APPS BRAND STRIP
         ===================================================================== -->
    <section class="brands" aria-labelledby="brands-title">
      <div class="container brands__inner reveal">
        <p class="brands__title" id="brands-title">Ready to upload to your MLS and push to apps everywhere</p>
        <ul class="brands__list" role="list">
          <li><img src="<?php echo esc_url( $asset_base . 'brands/zillow.png' ); ?>" alt="Zillow" width="250" height="59" loading="lazy"></li>
          <li><img src="<?php echo esc_url( $asset_base . 'brands/redfin.png' ); ?>" alt="Redfin" width="250" height="59" loading="lazy"></li>
          <li><img src="<?php echo esc_url( $asset_base . 'brands/homes.png' ); ?>" alt="Homes.com" width="250" height="59" loading="lazy"></li>
          <li><img src="<?php echo esc_url( $asset_base . 'brands/trulia.png' ); ?>" alt="Trulia" width="250" height="59" loading="lazy"></li>
          <li><img src="<?php echo esc_url( $asset_base . 'brands/loopnet.png' ); ?>" alt="LoopNet" width="250" height="59" loading="lazy"></li>
        </ul>
      </div>
    </section>

    <!-- =====================================================================
         3. PACKAGES (Two-Path Persona Fork)
         Paid tiers lead; the free DIY kit sits below so it never interrupts checkout.
         ===================================================================== -->
    <section class="section order-section" id="packages" aria-labelledby="packages-title">
      <div class="container">
        <div class="order-shell reveal">
          <div class="order-shell__header">
            <p class="eyebrow eyebrow--gold">Two Packs · One-Time Purchase · No Subscription</p>
            <h2 class="order-shell__title" id="packages-title">Which One Fits Your Listing?</h2>
            <p class="order-shell__lede">Pick the option that matches where your listing stands right now—you can always switch if you want to compare.</p>
          </div>

          <ul class="pricing-grid" role="list">
            <!-- BOUNDARY LINE OVERVIEW (FEATURED / PERSONA 1) -->
            <li class="plan-card plan-card--featured">
              <p class="plan-card__ribbon">Add-On to Existing Photos</p>
              <div class="plan-card__head">
                <div>
                  <p class="plan-card__kicker">3 Overhead Views</p>
                  <h3 class="plan-card__name">Boundary Line Overview</h3>
                </div>
                <p class="plan-card__price-wrap"><span class="plan-card__price">$49</span></p>
              </div>
              <p class="plan-card__best-if">Already have listing photos and just need clear lot lines?</p>
              <div class="overview-showcase">
                <span class="radial-showcase__pill radial-showcase__pill--tl" aria-hidden="true">3 ZOOM LEVELS</span>
                <button type="button" class="thumb-btn overview-shot overview-shot--primary"
                  data-lightbox-src="<?php echo esc_url( $asset_base . 'example-images/Parcel_291365000/1-Close-Up_Overhead.png' ); ?>"
                  data-lightbox-caption="Boundary Line Overview (Close-Up) — 0.4-acre lakefront lot with official boundary lines">
                  <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_291365000/1-Close-Up_Overhead.png' ); ?>"
                    alt="Close-up overhead of a 0.4-acre lakefront lot with a yellow parcel boundary. View full size."
                    loading="lazy" width="1536" height="1024">
                  <span class="shot-cap">Lot Close-Up</span>
                </button>
                <button type="button" class="thumb-btn overview-shot overview-shot--secondary"
                  data-lightbox-src="<?php echo esc_url( $asset_base . 'example-images/Parcel_291365000/2-Wide-Angle_Overhead.png' ); ?>"
                  data-lightbox-caption="Boundary Line Overview (Wide Context) — 0.4-acre lakefront lot showing road and neighbors">
                  <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_291365000/2-Wide-Angle_Overhead.png' ); ?>"
                    alt="Wide overhead of a 0.4-acre lakefront lot showing surrounding road and neighbors. View full size."
                    loading="lazy" width="1536" height="1024">
                  <span class="shot-cap">Wide Context</span>
                </button>
                <span class="radial-showcase__pill radial-showcase__pill--br" aria-hidden="true">+ Mid-Range Zoom</span>
              </div>
              <p class="plan-card__sample">Shown: 0.4-acre lakefront lot (2 of 3 included zoom levels)</p>
              <p class="plan-card__fit">Three overhead boundary images at close, mid, and wide zoom levels—ready to drop straight alongside your ground photos, with no software or ZIP files.</p>
              <div class="plan-card__actions">
                <a href="<?php echo esc_url( $basic_bundle_url ); ?>" class="btn btn--gold btn--lg btn--block">Explore Overview ($49) <span class="btn__arrow" aria-hidden="true">→</span></a>
                <a href="<?php echo esc_url( $overview_checkout_url ); ?>" class="plan-card__direct">Already sure? Go straight to the map →</a>
              </div>
            </li>

            <!-- BOUNDARY LINE LISTING PACK (PERSONA 2) -->
            <li class="plan-card">
              <div class="plan-card__head">
                <div>
                  <p class="plan-card__kicker">Full 360° Coverage</p>
                  <h3 class="plan-card__name">Boundary Line Listing Pack</h3>
                </div>
                <p class="plan-card__price-wrap">
                  <span class="plan-card__price">$99</span>
                </p>
              </div>
              <p class="plan-card__best-if">Listing vacant land or acreage and skipping the drone shoot?</p>
              <div class="radial-showcase">
                <span class="radial-showcase__pill radial-showcase__pill--tl" aria-hidden="true">ALL 6 AERIALS</span>
                <span class="radial-showcase__ring" aria-hidden="true"></span>
                <div class="radial-showcase__hub" aria-hidden="true">
                  <strong>6<span>/6</span></strong>
                  <small>Complete Set</small>
                </div>
                <button type="button" class="thumb-btn radial-shot radial-shot--wide" data-lightbox-src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/2-Wide-Angle_Overhead.png' ); ?>"
                  data-lightbox-caption="Boundary Line Listing Pack (2 of 6) — Wide-angle overhead showing winding river and roads">
                  <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/2-Wide-Angle_Overhead.png' ); ?>" alt="Wide context overhead, 2 of 6. View full size." loading="lazy" width="1536" height="1024">
                  <span class="shot-cap">Wide Context</span>
                </button>
                <button type="button" class="thumb-btn radial-shot radial-shot--close" data-lightbox-src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/1-Close-Up_Overhead.png' ); ?>"
                  data-lightbox-caption="Boundary Line Listing Pack (1 of 6) — Close-up overhead of 263.8-acre riverfront farmland">
                  <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/1-Close-Up_Overhead.png' ); ?>" alt="Lot close-up overhead, 1 of 6. View full size." loading="lazy" width="1536" height="1024">
                  <span class="shot-cap">Lot Close-Up</span>
                </button>
                <button type="button" class="thumb-btn radial-shot radial-shot--north" data-lightbox-src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/3-North_View.png' ); ?>"
                  data-lightbox-caption="Boundary Line Listing Pack (3 of 6) — North angled aerial of 263.8-acre farmland">
                  <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/3-North_View.png' ); ?>" alt="North angled view, 3 of 6. View full size." loading="lazy" width="1536" height="1024">
                  <span class="shot-cap">North View</span>
                </button>
                <button type="button" class="thumb-btn radial-shot radial-shot--east" data-lightbox-src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/5-East_View.png' ); ?>"
                  data-lightbox-caption="Boundary Line Listing Pack (5 of 6) — East angled aerial of 263.8-acre farmland">
                  <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/5-East_View.png' ); ?>" alt="East angled view, 5 of 6. View full size." loading="lazy" width="1536" height="1024">
                  <span class="shot-cap">East View</span>
                </button>
                <button type="button" class="thumb-btn radial-shot radial-shot--west" data-lightbox-src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/6-West_View.png' ); ?>"
                  data-lightbox-caption="Boundary Line Listing Pack (6 of 6) — West angled aerial of 263.8-acre farmland">
                  <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/6-West_View.png' ); ?>" alt="West angled view, 6 of 6. View full size." loading="lazy" width="1536" height="1024">
                  <span class="shot-cap">West View</span>
                </button>
                <button type="button" class="thumb-btn radial-shot radial-shot--south" data-lightbox-src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/4-South_View.png' ); ?>"
                  data-lightbox-caption="Boundary Line Listing Pack (4 of 6) — South angled aerial of 263.8-acre farmland">
                  <img src="<?php echo esc_url( $asset_base . 'example-images/Parcel_J37000584040000/4-South_View.png' ); ?>" alt="South angled view, 4 of 6. View full size." loading="lazy" width="1536" height="1024">
                  <span class="shot-cap">South View</span>
                </button>
                <span class="radial-showcase__pill radial-showcase__pill--br" aria-hidden="true">360° COVERAGE</span>
              </div>
              <p class="plan-card__sample">Shown: 263.8-acre riverfront farmland</p>
              <p class="plan-card__fit">Overhead perspectives plus angled aerials orbiting all four sides—everything you need to show large lots, acreage, waterfront, or wooded tracts today.</p>
              <div class="plan-card__actions">
                <a href="<?php echo esc_url( $full_bundle_url ); ?>" class="btn btn--dark btn--lg btn--block">Explore Listing Pack ($99) <span class="btn__arrow" aria-hidden="true">→</span></a>
                <a href="<?php echo esc_url( $listing_checkout_url ); ?>" class="plan-card__direct">Already sure? Go straight to the map →</a>
              </div>
            </li>
          </ul>

          <p class="order-shell__trust"><strong>Included on every order:</strong> MLS-ready web files and high-res print files.</p>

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
                <h3 class="diy-card__title" id="diy-title">Rather Do It Yourself? <span>Get the DIY Kit Free.</span></h3>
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
         4. WHY BOUNDARY VISUALS SELL LAND FASTER
         ===================================================================== -->
    <section class="section why" id="why">
      <div class="container">
        <div class="story-band__card reveal">
          <h2 class="story-band__headline">Ground Photos Never Show Where the Property <em>Actually Ends</em></h2>
          <div class="story-band__right">
            <p>Whether you're listing a home on a half-acre lake lot or forty acres of timber, ground-level photos
              leave buyers guessing where the borders sit and what surrounds the parcel.</p>
            <p><strong>Clear boundary images answer location questions before buyers ever call.</strong></p>
          </div>
        </div>

        <div class="why-grid">
          <div class="why-card reveal">
            <span class="why-card__num">01</span>
            <h3>Stand Out on the MLS</h3>
            <p>Most listings go live with ground photos alone. Clean lot lines catch buyers scrolling on Zillow, Redfin,
              and Homes.com.</p>
          </div>
          <div class="why-card reveal">
            <span class="why-card__num">02</span>
            <h3>Live Today—Not Next Week</h3>
            <p>No waiting on pilot schedules, driving back to the site, or rescheduling around weather.</p>
          </div>
          <div class="why-card reveal">
            <span class="why-card__num">03</span>
            <h3>Walk Into Listing Appointments Ready</h3>
            <p>Show sellers a clear visual plan for how you'll present their property before the sign goes in the
              ground.</p>
          </div>
        </div>

        <p class="inline-switch">Not sure which pack fits? <a href="#packages">Compare Overview ($49) and Listing Pack ($99) ↑</a></p>
      </div>
    </section>

    <!-- =====================================================================
         5. COMMON QUESTIONS
         ===================================================================== -->
    <section class="section faq" id="faq">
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
            <summary>How do you create the images without a drone?</summary>
            <p>We combine the latest high-resolution satellite imagery, image processing, and official local county
              parcel records to draw your exact lot lines cleanly onto the property—no drone pilot, travel, or weather
              delays required.</p>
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
            <summary>Does this work anywhere in the United States?</summary>
            <p>Yes, for any property with official county parcel records in the US.</p>
          </details>
          <details class="faq-item">
            <summary>What's in the free DIY kit?</summary>
            <p>Your parcel's boundary as a KML file plus a step-by-step tutorial and tips for making your own boundary
              image with free tools. Most people finish in about an hour. Paid orders are done for you, enhanced, and
              delivered in about 30 minutes.</p>
          </details>
          <details class="faq-item">
            <summary>Are these meant to replace a legal land survey?</summary>
            <p>No. These are marketing images made to show location, lot lines, and surrounding context for listings
              and print materials.</p>
          </details>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         6. FINAL CTA BAR
         ===================================================================== -->
    <section class="final-cta">
      <div class="container">
        <div class="final-cta__bar reveal">
          <div>
            <h2 class="final-cta__title">Have a Listing Ready to Go?</h2>
            <p>Choose your pack, click your lot on the map in about two minutes, and get your images via email in around
              half an hour.</p>
          </div>
          <a href="#packages" class="btn btn--gold btn--lg">Choose Your Pack <span class="btn__arrow" aria-hidden="true">→</span></a>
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
        <a href="<?php echo esc_url( $basic_bundle_url ); ?>">Overview ($49)</a>
        <a href="<?php echo esc_url( $full_bundle_url ); ?>">Listing Pack ($99)</a>
        <a href="#faq">FAQ</a>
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
