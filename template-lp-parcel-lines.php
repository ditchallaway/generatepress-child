<?php
/**
 * Template Name: Landing Page — Parcel Lines (Dark)
 * Description: Standalone dark survey-yellow landing page with sticky 6-view parcel walkthrough.
 *
 * @package GeneratePressChild
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( have_posts() ) {
    the_post();
}

$asset_base = trailingslashit( get_stylesheet_directory_uri() . '/assets/lp' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0d0d0b">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <script>document.documentElement.classList.add('js');</script>
  <?php wp_head(); ?>
</head>
<body <?php body_class( 'bt-lp bt-lp-parcel-lines' ); ?>>
<?php wp_body_open(); ?>

<!-- NAV -->
<header class="nav" id="top">
  <a class="brand" href="#top" aria-label="BrokerTricks">
    <svg class="brand__mark" viewBox="0 0 32 32" aria-hidden="true"><path d="M5 9 L22 4 L28 15 L20 27 L6 22 Z" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linejoin="round"/></svg>
    <span>BrokerTricks</span>
  </a>
  <a class="nav__cta" href="#free">Free Google Earth lines <span aria-hidden="true">↓</span></a>
</header>

<main>

<!-- ============ 1. HERO ============ -->
<section class="hero" aria-labelledby="hero-title">
  <div class="hero__grid-bg" aria-hidden="true"></div>

  <div class="hero__copy">
    <p class="kicker rise" style="--d:0"><span class="dot"></span> Parcel boundary imagery</p>
    <h1 id="hero-title" class="hero__title">
      <span class="rise" style="--d:1">Parcel Line Images.</span>
      <span class="rise hl" style="--d:2">No Drone Required.</span>
    </h1>
    <p class="hero__sub rise" style="--d:3">Get clear parcel line images for any property in the US. Sourced from official county records and MLS-ready for your listing in minutes.</p>
    <div class="hero__actions rise" style="--d:4">
      <a class="btn btn--yellow" href="#views">See what you get <span aria-hidden="true">↓</span></a>
      <a class="link-arrow" href="#free">or make them free</a>
    </div>
  </div>

  <div class="hero__visual rise" style="--d:2" aria-hidden="true">
    <div class="hv">
      <div class="hv__main frame">
        <img class="hv__img is-on" src="<?php echo esc_url( $asset_base . 'tx/close-up-overhead.webp' ); ?>" alt="" fetchpriority="high">
        <img class="hv__img" src="<?php echo esc_url( $asset_base . 'ca/close-up-overhead.webp' ); ?>" alt="" loading="lazy">
        <img class="hv__img" src="<?php echo esc_url( $asset_base . 'ks/close-up-overhead.webp' ); ?>" alt="" loading="lazy">
        <span class="tick tl"></span><span class="tick tr"></span><span class="tick bl"></span><span class="tick br"></span>
      </div>
      <div class="hv__inset frame">
        <img class="hv__img is-on" src="<?php echo esc_url( $asset_base . 'tx/north-view-sm.webp' ); ?>" alt="">
        <img class="hv__img" src="<?php echo esc_url( $asset_base . 'ca/north-view-sm.webp' ); ?>" alt="" loading="lazy">
        <img class="hv__img" src="<?php echo esc_url( $asset_base . 'ks/north-view-sm.webp' ); ?>" alt="" loading="lazy">
      </div>
      <div class="hv__chip">
        <span class="hv__chip-label" id="hv-label">Robertson County, TX</span>
        <span class="hv__chip-acres" id="hv-acres">41 acres</span>
        <span class="hv__bar"><i id="hv-bar"></i></span>
      </div>
    </div>
  </div>

  <a class="scroll-cue rise" style="--d:5" href="#views" aria-label="Scroll to examples"><span></span></a>
</section>

<!-- ticker -->
<div class="ticker" aria-hidden="true">
  <div class="ticker__track">
    <span>Any property in the US</span><span>Official county records</span><span>6 views per property</span><span>MLS-ready</span><span>Minutes, not days</span><span>No drone</span>
    <span>Any property in the US</span><span>Official county records</span><span>6 views per property</span><span>MLS-ready</span><span>Minutes, not days</span><span>No drone</span>
  </div>
</div>

<!-- ============ 2. THE SET (scroll-driven) ============ -->
<section class="shots" id="views" aria-labelledby="shots-title">
  <div class="wrap shots__head reveal">
    <p class="kicker kicker--dark"><span class="dot"></span> What you get</p>
    <h2 id="shots-title">Six views. <em>One address.</em></h2>
    <p class="lede">Every property comes back as a complete set: two overhead shots and four angled aerials. Scroll to walk around a real parcel.</p>
  </div>

  <div class="wrap shots__layout" id="shots-layout">

    <div class="stage">
      <div class="stage__frame frame" id="stage-frame">
        <img class="stage__img is-on" id="img-a" alt="" decoding="async">
        <img class="stage__img" id="img-b" alt="" decoding="async">
        <span class="tick tl"></span><span class="tick tr"></span><span class="tick bl"></span><span class="tick br"></span>

        <div class="stage__label">
          <span class="stage__count" id="stage-count">01 / 06</span>
          <span class="stage__view" id="stage-view">Close-Up Overhead</span>
        </div>

        <div class="compass" id="compass" aria-hidden="true">
          <svg viewBox="0 0 100 100">
            <circle cx="50" cy="50" r="44" class="compass__ring"/>
            <circle cx="50" cy="50" r="30" class="compass__ring compass__ring--in"/>
            <circle cx="50" cy="50" r="6" class="compass__core" id="compass-core"/>
            <g class="compass__dirs" font-family="JetBrains Mono, monospace" font-weight="700" font-size="11" text-anchor="middle">
              <text data-d="N" x="50" y="16">N</text>
              <text data-d="E" x="86" y="54">E</text>
              <text data-d="S" x="50" y="92">S</text>
              <text data-d="W" x="14" y="54">W</text>
            </g>
          </svg>
        </div>
      </div>

      <div class="stage__bar">
        <div class="tabs" role="tablist" aria-label="Choose an example property">
          <button class="tab is-active" role="tab" aria-selected="true" data-prop="tx"><b>41</b><span>acres · Robertson Co., TX</span></button>
          <button class="tab" role="tab" aria-selected="false" data-prop="ca"><b>1</b><span>acre · El Dorado Co., CA</span></button>
          <button class="tab" role="tab" aria-selected="false" data-prop="ks"><b>0.5</b><span>acre · Clay Co., KS</span></button>
        </div>
        <div class="dots" id="dots" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
      </div>
    </div>

    <ol class="steps" id="steps">
      <li class="step" data-view="0" data-dir="top" data-slug="close-up-overhead" data-name="Close-Up Overhead">
        <span class="step__n">01</span>
        <h3>The boundary, up close.</h3>
        <p>Straight down on the lot. Corners, structures and driveways sit inside one crisp yellow line.</p>
        <span class="step__tag">Overhead</span>
      </li>
      <li class="step" data-view="1" data-dir="top" data-slug="wide-angle-overhead" data-name="Wide-Angle Overhead">
        <span class="step__n">02</span>
        <h3>The neighborhood, in context.</h3>
        <p>Pull back to show roads, neighbors, water and land around the parcel, so buyers see where it sits.</p>
        <span class="step__tag">Overhead</span>
      </li>
      <li class="step" data-view="2" data-dir="N" data-slug="north-view" data-name="North View">
        <span class="step__n">03</span>
        <h3>Looking north.</h3>
        <p>An angled aerial across the parcel. The line follows the land, not just the map.</p>
        <span class="step__tag">Angled · N</span>
      </li>
      <li class="step" data-view="3" data-dir="S" data-slug="south-view" data-name="South View">
        <span class="step__n">04</span>
        <h3>Looking south.</h3>
        <p>Show buyers exactly where the property ends and the view begins.</p>
        <span class="step__tag">Angled · S</span>
      </li>
      <li class="step" data-view="4" data-dir="E" data-slug="east-view" data-name="East View">
        <span class="step__n">05</span>
        <h3>Looking east.</h3>
        <p>Frontage, access and what lies just beyond the boundary.</p>
        <span class="step__tag">Angled · E</span>
      </li>
      <li class="step" data-view="5" data-dir="W" data-slug="west-view" data-name="West View">
        <span class="step__n">06</span>
        <h3>Looking west.</h3>
        <p>The last angle completes the picture: every side of the property, clearly outlined.</p>
        <span class="step__tag">Angled · W</span>
      </li>
    </ol>
  </div>
</section>

<!-- ============ 3. HOW IT WORKS ============ -->
<section class="how" aria-labelledby="how-title">
  <div class="wrap">
    <div class="how__head reveal">
      <p class="kicker"><span class="dot"></span> How it works</p>
      <h2 id="how-title">From address to <em>listing-ready</em> in minutes.</h2>
    </div>

    <div class="flow" id="flow">
      <div class="flow__rail" aria-hidden="true"><i id="flow-fill"></i></div>
      <article class="flow__step reveal">
        <span class="flow__node">1</span>
        <h3>Enter the property</h3>
        <p>Give us the address. Anywhere in the US.</p>
      </article>
      <article class="flow__step reveal" style="--d:1">
        <span class="flow__node">2</span>
        <h3>We pull the line</h3>
        <p>The boundary comes from official county parcel records, not a guess and not a hand-drawn estimate.</p>
      </article>
      <article class="flow__step reveal" style="--d:2">
        <span class="flow__node">3</span>
        <h3>Upload to your MLS</h3>
        <p>Six clear, MLS-ready images, delivered in minutes.</p>
      </article>
    </div>

    <div class="versus reveal">
      <div class="versus__col versus__col--old">
        <h3>The drone way</h3>
        <ul>
          <li>Drive out to the property</li>
          <li>Wait for flyable weather</li>
          <li>Fly, edit, then draw the boundary by hand</li>
        </ul>
      </div>
      <div class="versus__col versus__col--new">
        <h3>The Parcel Lines way</h3>
        <ul>
          <li>Type the address</li>
          <li>Boundary from official county records</li>
          <li>Six MLS-ready images in minutes</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============ 4. FREE ============ -->
<section class="free" id="free" aria-labelledby="free-title">
  <svg class="free__shape" viewBox="0 0 600 500" aria-hidden="true" preserveAspectRatio="xMidYMid meet">
    <path id="free-path" d="M60 140 L330 40 L520 170 L470 400 L210 460 L90 330 Z" pathLength="1"/>
    <g class="free__pts"><circle cx="60" cy="140" r="9"/><circle cx="330" cy="40" r="9"/><circle cx="520" cy="170" r="9"/><circle cx="470" cy="400" r="9"/><circle cx="210" cy="460" r="9"/><circle cx="90" cy="330" r="9"/></g>
  </svg>

  <div class="wrap free__inner reveal">
    <p class="kicker kicker--dark"><span class="dot"></span> On the house</p>
    <h2 id="free-title">Want to make them <em>yourself</em> for free?</h2>
    <p class="free__copy">Download our FREE parcel boundary for Google Earth and we'll show you how to make your own at zero cost.</p>
    <!-- TODO: point href at the real download / opt-in URL -->
    <a class="btn btn--black btn--xl" href="#download" id="free-btn">Download FREE Parcel Lines for Google Earth <span aria-hidden="true">→</span></a>
  </div>
</section>

</main>

<footer class="foot">
  <div class="wrap foot__in">
    <a class="brand" href="#top"><svg class="brand__mark" viewBox="0 0 32 32" aria-hidden="true"><path d="M5 9 L22 4 L28 15 L20 27 L6 22 Z" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linejoin="round"/></svg><span>BrokerTricks</span></a>
    <p>© <span id="yr"><?php echo esc_html( gmdate( 'Y' ) ); ?></span> BrokerTricks. Example images shown for illustration.</p>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
