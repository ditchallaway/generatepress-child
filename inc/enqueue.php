<?php
/**
 * Script and Style Enqueues — Brokertricks
 *
 * @package GeneratePressChild
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * ReadyPlat page template filenames.
 *
 * @return string[]
 */
function brokertricks_readyplat_templates() {
    return array(
        'readyplat-home.php',
        'basic-bundle.php',
        'full-bundle.php',
        'pricing.php',
    );
}

/**
 * Standalone landing page template filenames.
 *
 * @return string[]
 */
function brokertricks_landing_page_templates() {
    return array_merge(
        array(
            'template-lp-parcel-lines.php',
            'template-lp-parcel-lines-alt.php',
            'template-lp-order.php',
        ),
        brokertricks_readyplat_templates()
    );
}

/**
 * Enqueue child theme styles with automatic filemtime cache-busting
 */
function brokertricks_enqueue_assets() {
    if ( is_page_template( brokertricks_landing_page_templates() ) ) {
        return;
    }

    $theme_dir = get_stylesheet_directory();
    $theme_uri = get_stylesheet_directory_uri();

    // 1. Enqueue jQuery (WordPress built-in)
    wp_enqueue_script( 'jquery' );

    // 2. Modern Design Tokens / Variables (sitewide)
    if ( file_exists( $theme_dir . '/css/variables.css' ) ) {
        wp_enqueue_style(
            'brokertricks-variables',
            $theme_uri . '/css/variables.css',
            array(),
            filemtime( $theme_dir . '/css/variables.css' )
        );
    }

    // 3. Modern Base Responsive Styles (sitewide)
    if ( file_exists( $theme_dir . '/css/modern-base.css' ) ) {
        wp_enqueue_style(
            'brokertricks-modern-base',
            $theme_uri . '/css/modern-base.css',
            array( 'brokertricks-variables' ),
            filemtime( $theme_dir . '/css/modern-base.css' )
        );
    }

    // 4. Custom tweaks / SureCart overrides
    if ( file_exists( $theme_dir . '/css/custom.css' ) ) {
        wp_enqueue_style(
            'brokertricks-custom',
            $theme_uri . '/css/custom.css',
            array( 'brokertricks-modern-base' ),
            filemtime( $theme_dir . '/css/custom.css' )
        );
    }

    // 5. Fulfillment Dashboard & Portal Styles (only on dashboard pages or full-width app template)
    if ( is_page( array( 'dash', 'dashboard' ) ) || is_page_template( 'template-full-width.php' ) ) {
        if ( file_exists( $theme_dir . '/css/fulfillment-dashboard.css' ) ) {
            wp_enqueue_style(
                'brokertricks-fulfillment-dashboard',
                $theme_uri . '/css/fulfillment-dashboard.css',
                array( 'brokertricks-modern-base' ),
                filemtime( $theme_dir . '/css/fulfillment-dashboard.css' )
            );
        }
    }

    // 6. Custom JS if present
    if ( file_exists( $theme_dir . '/js/custom.js' ) && filesize( $theme_dir . '/js/custom.js' ) > 0 ) {
        wp_enqueue_script(
            'brokertricks-custom-js',
            $theme_uri . '/js/custom.js',
            array( 'jquery' ),
            filemtime( $theme_dir . '/js/custom.js' ),
            true
        );
    }

    // 7. Google Maps API & Parcel Map JS
    if ( file_exists( $theme_dir . '/js/parcel-map.js' ) ) {
        wp_enqueue_script(
            'brokertricks-google-maps',
            'https://maps.googleapis.com/maps/api/js?key=AIzaSyB6OMFnuVXWUSgiKnVi2VpFOv7XdGppvSk&libraries=places',
            array(),
            null,
            true
        );

        wp_enqueue_script(
            'brokertricks-parcel-map',
            $theme_uri . '/js/parcel-map.js',
            array( 'jquery', 'brokertricks-google-maps' ),
            filemtime( $theme_dir . '/js/parcel-map.js' ),
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'brokertricks_enqueue_assets' );

/**
 * Enqueue standalone assets for landing page templates and dequeue conflicting theme/block styles.
 */
function brokertricks_enqueue_landing_page_assets() {
    if ( ! is_page_template( brokertricks_landing_page_templates() ) ) {
        return;
    }

    $styles_to_remove = array(
        'generate-style',
        'generate-child',
        'generate-mobile-style',
        'generate-style-grid',
        'generate-font-icons',
        'generate-fonts',
        'generate-navigation-branding',
        'wp-block-library',
        'wp-block-library-theme',
        'global-styles',
        'classic-theme-styles',
    );

    foreach ( $styles_to_remove as $handle ) {
        wp_dequeue_style( $handle );
        wp_deregister_style( $handle );
    }

    $theme_dir  = get_stylesheet_directory();
    $theme_uri  = get_stylesheet_directory_uri();
    $asset_base = trailingslashit( $theme_uri . '/assets/lp' );

    if ( is_page_template( brokertricks_readyplat_templates() ) ) {
        wp_enqueue_style(
            'bt-readyplat-fonts',
            'https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600&family=Instrument+Serif:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap',
            array(),
            null
        );

        if ( file_exists( $theme_dir . '/css/readyplat.css' ) ) {
            wp_enqueue_style(
                'bt-readyplat',
                $theme_uri . '/css/readyplat.css',
                array( 'bt-readyplat-fonts' ),
                filemtime( $theme_dir . '/css/readyplat.css' )
            );
        }

        if ( file_exists( $theme_dir . '/js/readyplat.js' ) ) {
            wp_enqueue_script(
                'bt-readyplat',
                $theme_uri . '/js/readyplat.js',
                array(),
                filemtime( $theme_dir . '/js/readyplat.js' ),
                true
            );
            wp_localize_script(
                'bt-readyplat',
                'READYPLAT_CONFIG',
                array(
                    'assetBase' => trailingslashit( $theme_uri . '/assets/readyplat' ),
                )
            );
        }
    } elseif ( is_page_template( 'template-lp-parcel-lines.php' ) ) {
        wp_enqueue_style(
            'bt-lp-fonts',
            'https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,300..900&family=JetBrains+Mono:wght@400;500;700&display=swap',
            array(),
            null
        );

        if ( file_exists( $theme_dir . '/css/lp-parcel-lines.css' ) ) {
            wp_enqueue_style(
                'bt-lp-parcel-lines',
                $theme_uri . '/css/lp-parcel-lines.css',
                array( 'bt-lp-fonts' ),
                filemtime( $theme_dir . '/css/lp-parcel-lines.css' )
            );
        }

        if ( file_exists( $theme_dir . '/js/lp-parcel-lines.js' ) ) {
            wp_enqueue_script(
                'bt-lp-parcel-lines',
                $theme_uri . '/js/lp-parcel-lines.js',
                array(),
                filemtime( $theme_dir . '/js/lp-parcel-lines.js' ),
                true
            );
            wp_localize_script(
                'bt-lp-parcel-lines',
                'BT_LP_CONFIG',
                array(
                    'assetBase' => $asset_base,
                )
            );
        }
    } elseif ( is_page_template( 'template-lp-parcel-lines-alt.php' ) ) {
        if ( file_exists( $theme_dir . '/css/lp-parcel-lines-alt.css' ) ) {
            wp_enqueue_style(
                'bt-lp-parcel-lines-alt',
                $theme_uri . '/css/lp-parcel-lines-alt.css',
                array(),
                filemtime( $theme_dir . '/css/lp-parcel-lines-alt.css' )
            );
        }

        if ( file_exists( $theme_dir . '/js/lp-parcel-lines-alt.js' ) ) {
            wp_enqueue_script(
                'bt-lp-parcel-lines-alt',
                $theme_uri . '/js/lp-parcel-lines-alt.js',
                array(),
                filemtime( $theme_dir . '/js/lp-parcel-lines-alt.js' ),
                true
            );
            wp_localize_script(
                'bt-lp-parcel-lines-alt',
                'BT_LP_ALT_CONFIG',
                array(
                    'assetBase' => $asset_base,
                )
            );
        }
    } elseif ( is_page_template( 'template-lp-order.php' ) ) {
        if ( file_exists( $theme_dir . '/css/lp-order.css' ) ) {
            wp_enqueue_style(
                'bt-lp-order',
                $theme_uri . '/css/lp-order.css',
                array(),
                filemtime( $theme_dir . '/css/lp-order.css' )
            );
        }
    }
}
add_action( 'wp_enqueue_scripts', 'brokertricks_enqueue_landing_page_assets', 100 );
