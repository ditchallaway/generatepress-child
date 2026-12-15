/**
 * Google Maps + Regrid ArcGIS Parcel Boundaries Layer
 * (Migrated from Advanced Scripts: "maptest")
 */
(function( $ ) {

var DEFAULT_CENTER = { lat: 39.5, lng: -98.39 };
var DEFAULT_ZOOM = 4;
var MIN_PARCEL_ZOOM = 15;
var MAX_NATIVE_ZOOM = 17;
var PARCEL_ZOOM = 18;
var MAX_MAP_ZOOM = 22;
var TILE_SIZE = 256;
var ARCGIS_TILE_URL = "https://tiles.arcgis.com/tiles/KzeiCaQsMoeCfoCq/arcgis/rest/services/Regrid_Nationwide_Parcel_Boundaries_v1/MapServer/tile/{z}/{y}/{x}";
var MOBILE_QUERY = "(max-width: 768px), (pointer: coarse)";

var SEARCH_ICON_SVG = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>';
var LOCATE_ICON_SVG = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="3"></circle><path d="M12 2v3M12 19v3M2 12h3M19 12h3"></path><circle cx="12" cy="12" r="7"></circle></svg>';
var PIN_ICON_SVG = '<svg viewBox="0 0 32 42" width="32" height="42" aria-hidden="true"><path d="M16 1C8.27 1 2 7.27 2 15c0 10.2 14 25 14 25s14-14.8 14-25C30 7.27 23.73 1 16 1z" fill="#facc15" stroke="#111827" stroke-width="2.5"></path><circle cx="16" cy="15" r="5" fill="#111827"></circle></svg>';

/**
 * Parse raw coordinate text or common map URLs into { lat, lng }.
 */
function parseCoordinates( raw ) {
    if ( !raw || typeof raw !== 'string' ) {
        return null;
    }

    var text = raw.trim();
    var patterns = [
        /@(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)/,
        /[?&](?:q|ll|query)=(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)/i,
        /!3d(-?\d+(?:\.\d+)?)!4d(-?\d+(?:\.\d+)?)/,
        /^\s*(-?\d+(?:\.\d+)?)\s*[,\s]\s*(-?\d+(?:\.\d+)?)\s*$/
    ];

    for ( var i = 0; i < patterns.length; i++ ) {
        var match = text.match( patterns[i] );
        if ( match ) {
            var lat = parseFloat( match[1] );
            var lng = parseFloat( match[2] );
            if ( isFinite( lat ) && isFinite( lng ) && Math.abs( lat ) <= 90 && Math.abs( lng ) <= 180 ) {
                return { lat: lat, lng: lng };
            }
        }
    }

    return null;
}

/**
 * Read existing coordinate values from Fluent Forms inputs (e.g. validation reload).
 */
function readInitialCoordinates() {
    var rawLat = $.trim( $("input[name='latInput']").val() || '' );
    var rawLng = $.trim( $("input[name='lngInput']").val() || '' );
    if ( !rawLat || !rawLng ) {
        return null;
    }

    var lat = parseFloat( rawLat );
    var lng = parseFloat( rawLng );
    if ( isFinite( lat ) && isFinite( lng ) && Math.abs( lat ) <= 90 && Math.abs( lng ) <= 180 ) {
        return { lat: lat, lng: lng };
    }

    return null;
}

/**
 * Write selected coordinates into the Fluent Forms inputs and notify listeners.
 */
function updateFields( lat, lng ) {
    $("input[name='latInput']").val( lat.toFixed(6) ).trigger( 'input' ).trigger( 'change' );
    $("input[name='lngInput']").val( lng.toFixed(6) ).trigger( 'input' ).trigger( 'change' );
}

/**
 * Add Regrid ArcGIS Parcel Boundaries as a custom overzooming tile layer
 * so lines stay crisp, yellow, and visible down to ground-level zoom.
 */
function addArcGISTileLayer( map ) {
    var arcGISMapType = {
        tileSize: new google.maps.Size( TILE_SIZE, TILE_SIZE ),
        minZoom: MIN_PARCEL_ZOOM,
        maxZoom: MAX_MAP_ZOOM,
        name: 'ArcGIS Parcel Boundaries',
        getTile: function( coord, zoom, ownerDocument ) {
            var div = ownerDocument.createElement( 'div' );
            div.className = 'parcel-tile';
            div.style.width = TILE_SIZE + 'px';
            div.style.height = TILE_SIZE + 'px';
            div.style.position = 'relative';
            div.style.overflow = 'hidden';

            if ( zoom < MIN_PARCEL_ZOOM ) {
                return div;
            }

            var numTiles = Math.pow( 2, zoom );
            var wrappedX = ( ( coord.x % numTiles ) + numTiles ) % numTiles;
            if ( coord.y < 0 || coord.y >= numTiles ) {
                return div;
            }

            var tileZ = zoom;
            var tileX = wrappedX;
            var tileY = coord.y;
            var scale = 1;
            var subX = 0;
            var subY = 0;

            if ( zoom > MAX_NATIVE_ZOOM ) {
                scale = Math.pow( 2, zoom - MAX_NATIVE_ZOOM );
                tileZ = MAX_NATIVE_ZOOM;
                tileX = Math.floor( wrappedX / scale );
                tileY = Math.floor( coord.y / scale );
                subX = wrappedX - tileX * scale;
                subY = coord.y - tileY * scale;

                if ( zoom >= 20 ) {
                    div.className += ' parcel-tile--deep';
                }
            }

            var img = ownerDocument.createElement( 'img' );
            img.className = 'parcel-tile-img';
            img.alt = '';
            img.decoding = 'async';
            img.draggable = false;
            img.style.width = ( TILE_SIZE * scale ) + 'px';
            img.style.height = ( TILE_SIZE * scale ) + 'px';
            img.style.left = ( -subX * TILE_SIZE ) + 'px';
            img.style.top = ( -subY * TILE_SIZE ) + 'px';
            img.onerror = function() {
                this.style.display = 'none';
            };
            img.src = ARCGIS_TILE_URL
                .replace( '{z}', tileZ )
                .replace( '{x}', tileX )
                .replace( '{y}', tileY );

            div.appendChild( img );
            return div;
        },
        releaseTile: function() {}
    };

    map.overlayMapTypes.push( arcGISMapType );
}

/**
 * Determine target zoom level from Google place/geocode types.
 */
function hasAnyType( types, targets ) {
    if ( !types || !types.length ) {
        return false;
    }
    for ( var i = 0; i < targets.length; i++ ) {
        if ( types.indexOf( targets[i] ) !== -1 ) {
            return true;
        }
    }
    return false;
}

/**
 * initMap
 * Renders a Google Map onto the selected jQuery element.
 */
function initMap( $el ) {
    var mediaQuery = window.matchMedia ? window.matchMedia( MOBILE_QUERY ) : null;
    var isMobile = mediaQuery ? mediaQuery.matches : window.innerWidth <= 768;
    var initialCoords = readInitialCoordinates();
    var hasSelected = Boolean( initialCoords );

    var mapArgs = {
        mapId             : "cffa992fe3594e46",
        center            : initialCoords || DEFAULT_CENTER,
        zoom              : initialCoords ? PARCEL_ZOOM : ( $el.data('zoom') || DEFAULT_ZOOM ),
        maxZoom           : MAX_MAP_ZOOM,
        mapTypeId         : google.maps.MapTypeId.HYBRID,
        gestureHandling   : 'greedy',
        clickableIcons    : false,
        panControl        : false,
        zoomControl       : true,
        zoomControlOptions: { position: google.maps.ControlPosition.RIGHT_CENTER },
        mapTypeControl    : false,
        scaleControl      : true,
        streetViewControl : false,
        overviewMapControl: false,
        rotateControl     : false,
        fullscreenControl : !isMobile
    };

    var map = new google.maps.Map( $el[0], mapArgs );
    var infoWindow = new google.maps.InfoWindow();
    var marker = null;
    var statusTimer = null;

    addArcGISTileLayer( map );

    // Build fixed center crosshair overlay for mobile mode
    var crosshair = document.createElement( 'div' );
    crosshair.className = 'parcel-crosshair';
    crosshair.setAttribute( 'aria-hidden', 'true' );
    crosshair.innerHTML =
        '<span class="parcel-crosshair__ring"></span>' +
        '<span class="parcel-crosshair__dot"></span>' +
        '<span class="parcel-crosshair__shadow"></span>' +
        '<span class="parcel-crosshair__pin">' + PIN_ICON_SVG + '</span>';
    $el[0].appendChild( crosshair );
    $el.toggleClass( 'is-mobile-crosshair', isMobile );

    // Build Top Search + GPS HUD
    var hud = document.createElement( 'div' );
    hud.className = 'parcel-map-hud';
    hud.innerHTML =
        '<div class="parcel-search-bar">' +
            '<input type="search" class="parcel-search-input" placeholder="Search town, road, ZIP, or lat, lng" autocomplete="off" aria-label="Search town, road, ZIP, or coordinates">' +
            '<button type="button" class="parcel-search-submit" aria-label="Search location" title="Search">' + SEARCH_ICON_SVG + '</button>' +
            '<button type="button" class="parcel-locate-btn" aria-label="Use my current location" title="Use my current location">' + LOCATE_ICON_SVG + '</button>' +
        '</div>' +
        '<div class="parcel-status-pill" role="status" aria-live="polite"></div>';

    var searchInput = hud.querySelector( '.parcel-search-input' );
    var searchBtn = hud.querySelector( '.parcel-search-submit' );
    var locateBtn = hud.querySelector( '.parcel-locate-btn' );
    var statusPill = hud.querySelector( '.parcel-status-pill' );

    map.controls[google.maps.ControlPosition.TOP_CENTER].push( hud );

    function refreshStatus() {
        var zoom = map.getZoom() || DEFAULT_ZOOM;
        var text;

        if ( !hasSelected && zoom < MIN_PARCEL_ZOOM ) {
            text = 'Search an area, tap GPS, or zoom to your parcel';
        } else if ( hasSelected && zoom < MIN_PARCEL_ZOOM ) {
            text = 'Zoom in closer to see yellow parcel lines';
        } else if ( isMobile && hasSelected ) {
            text = 'Parcel aimed \u2713 Pan map to fine-tune';
        } else if ( isMobile ) {
            text = 'Pan yellow parcel under pin';
        } else if ( hasSelected ) {
            text = 'Pin placed \u2713 Drag pin or click to move';
        } else {
            text = 'Click your parcel to drop a pin';
        }

        statusPill.textContent = text;
        statusPill.classList.remove( 'parcel-status-pill--error' );
        statusPill.classList.toggle( 'parcel-status-pill--ready', hasSelected && zoom >= MIN_PARCEL_ZOOM );
    }

    function showTemporaryStatus( message, isError ) {
        if ( statusTimer ) {
            clearTimeout( statusTimer );
            statusTimer = null;
        }
        statusPill.textContent = message;
        statusPill.classList.remove( 'parcel-status-pill--ready' );
        statusPill.classList.toggle( 'parcel-status-pill--error', Boolean( isError ) );

        statusTimer = setTimeout( function() {
            statusTimer = null;
            refreshStatus();
        }, 5000 );
    }

    function placeMarker( location ) {
        if ( marker === null ) {
            marker = new google.maps.Marker({
                position  : location,
                map       : isMobile ? null : map,
                infoWindow: infoWindow,
                draggable : true,
                animation : google.maps.Animation.DROP,
                title     : 'Drag me!'
            });

            function handleDrag( event ) {
                hasSelected = true;
                updateFields( event.latLng.lat(), event.latLng.lng() );
                refreshStatus();
            }

            marker.addListener( 'drag', handleDrag );
            marker.addListener( 'dragend', handleDrag );
        } else {
            marker.setPosition( location );
            marker.setMap( isMobile ? null : map );
        }
    }

    function selectLocation( latLng, targetZoom, forceSelect ) {
        map.setCenter( latLng );
        if ( typeof targetZoom === 'number' ) {
            map.setZoom( targetZoom );
        }

        var currentZoom = map.getZoom() || DEFAULT_ZOOM;
        if ( forceSelect || currentZoom >= MIN_PARCEL_ZOOM ) {
            var lat = typeof latLng.lat === 'function' ? latLng.lat() : latLng.lat;
            var lng = typeof latLng.lng === 'function' ? latLng.lng() : latLng.lng;
            hasSelected = true;
            updateFields( lat, lng );
            if ( !isMobile ) {
                placeMarker( latLng );
            }
        }
        refreshStatus();
    }

    function applyGeometryResult( location, viewport, types ) {
        if ( hasAnyType( types, [ 'street_address', 'premise', 'subpremise', 'point_of_interest', 'establishment', 'park' ] ) ) {
            selectLocation( location, PARCEL_ZOOM, true );
        } else if ( hasAnyType( types, [ 'route', 'intersection' ] ) ) {
            selectLocation( location, 17, true );
        } else if ( viewport ) {
            map.fitBounds( viewport );
            if ( ( map.getZoom() || DEFAULT_ZOOM ) < MIN_PARCEL_ZOOM ) {
                map.setZoom( MIN_PARCEL_ZOOM );
            }
            refreshStatus();
        } else {
            selectLocation( location, 16, false );
        }
    }

    function fallbackNominatimSearch( query ) {
        if ( typeof window.fetch !== 'function' ) {
            showTemporaryStatus( 'Area not found \u2014 try a nearby town, road, or ZIP', true );
            return;
        }

        fetch( 'https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=us&q=' + encodeURIComponent( query ) )
            .then( function( response ) {
                return response.ok ? response.json() : [];
            } )
            .then( function( results ) {
                if ( !results || !results.length ) {
                    showTemporaryStatus( 'Area not found \u2014 try a nearby town, road, or ZIP', true );
                    return;
                }
                var top = results[0];
                var lat = parseFloat( top.lat );
                var lng = parseFloat( top.lon );
                if ( !isFinite( lat ) || !isFinite( lng ) ) {
                    showTemporaryStatus( 'Area not found \u2014 try a nearby town, road, or ZIP', true );
                    return;
                }
                var pos = { lat: lat, lng: lng };
                if ( top.boundingbox && top.boundingbox.length === 4 ) {
                    var south = parseFloat( top.boundingbox[0] );
                    var north = parseFloat( top.boundingbox[1] );
                    var west = parseFloat( top.boundingbox[2] );
                    var east = parseFloat( top.boundingbox[3] );
                    var bounds = new google.maps.LatLngBounds(
                        { lat: south, lng: west },
                        { lat: north, lng: east }
                    );
                    map.fitBounds( bounds );
                    if ( ( map.getZoom() || DEFAULT_ZOOM ) < MIN_PARCEL_ZOOM ) {
                        map.setZoom( MIN_PARCEL_ZOOM );
                    }
                    refreshStatus();
                } else {
                    selectLocation( pos, 16, false );
                }
                searchInput.blur();
            } )
            .catch( function() {
                showTemporaryStatus( 'Area not found \u2014 try a nearby town, road, or ZIP', true );
            } );
    }

    function runSearch( rawQuery ) {
        var query = $.trim( rawQuery || '' );
        if ( !query ) {
            return;
        }

        var coords = parseCoordinates( query );
        if ( coords ) {
            selectLocation( coords, PARCEL_ZOOM, true );
            searchInput.blur();
            return;
        }

        if ( google.maps.Geocoder ) {
            var geocoder = new google.maps.Geocoder();
            geocoder.geocode(
                { address: query, componentRestrictions: { country: 'US' } },
                function( results, status ) {
                    if ( status === 'OK' && results && results.length && results[0].geometry ) {
                        var geom = results[0].geometry;
                        applyGeometryResult( geom.location, geom.viewport, results[0].types || [] );
                        searchInput.blur();
                    } else {
                        fallbackNominatimSearch( query );
                    }
                }
            );
            return;
        }

        fallbackNominatimSearch( query );
    }

    // Restore initial marker on desktop if coordinates already exist
    if ( initialCoords && !isMobile ) {
        placeMarker( initialCoords );
    }

    // Prevent Enter inside the search box from submitting the Fluent Form
    searchInput.addEventListener( 'keydown', function( event ) {
        if ( event.key === 'Enter' ) {
            event.preventDefault();
            event.stopPropagation();
            runSearch( searchInput.value );
        }
    } );

    searchBtn.addEventListener( 'click', function( event ) {
        event.preventDefault();
        runSearch( searchInput.value );
    } );

    // Google Places Autocomplete (US towns, roads, ZIPs, addresses)
    if ( google.maps.places && google.maps.places.Autocomplete ) {
        try {
            var autocomplete = new google.maps.places.Autocomplete( searchInput, {
                componentRestrictions: { country: 'us' },
                fields: [ 'geometry', 'name', 'formatted_address', 'types' ]
            } );
            autocomplete.addListener( 'place_changed', function() {
                var place = autocomplete.getPlace();
                if ( place && place.geometry && place.geometry.location ) {
                    applyGeometryResult( place.geometry.location, place.geometry.viewport, place.types || [] );
                    searchInput.blur();
                } else {
                    runSearch( searchInput.value );
                }
            } );
        } catch ( err ) {
            // Geocoder and Nominatim fallback remain active via runSearch
        }
    }

    // GPS Locate button
    locateBtn.addEventListener( 'click', function( event ) {
        event.preventDefault();
        if ( !navigator.geolocation ) {
            showTemporaryStatus( 'Location unavailable on this browser \u2014 search above', true );
            return;
        }

        locateBtn.classList.add( 'is-loading' );
        locateBtn.disabled = true;
        statusPill.textContent = 'Finding your location...';
        statusPill.classList.remove( 'parcel-status-pill--error', 'parcel-status-pill--ready' );

        navigator.geolocation.getCurrentPosition(
            function( position ) {
                locateBtn.classList.remove( 'is-loading' );
                locateBtn.disabled = false;
                var pos = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude
                };
                selectLocation( pos, PARCEL_ZOOM, true );
            },
            function( err ) {
                locateBtn.classList.remove( 'is-loading' );
                locateBtn.disabled = false;
                var msg = 'Could not get GPS location \u2014 search an area above';
                if ( err && err.code === 1 ) {
                    msg = 'Location permission denied \u2014 search an area above';
                } else if ( err && err.code === 3 ) {
                    msg = 'Location timed out \u2014 try again or search above';
                }
                showTemporaryStatus( msg, true );
            },
            { enableHighAccuracy: true, timeout: 10000, maximumAge: 30000 }
        );
    } );

    // Map interaction listeners
    map.addListener( 'dragstart', function() {
        crosshair.classList.add( 'is-dragging' );
    } );

    map.addListener( 'dragend', function() {
        if ( isMobile ) {
            hasSelected = true;
        }
    } );

    map.addListener( 'idle', function() {
        crosshair.classList.remove( 'is-dragging' );
        if ( isMobile && hasSelected ) {
            var center = map.getCenter();
            if ( center ) {
                updateFields( center.lat(), center.lng() );
            }
        }
        refreshStatus();
    } );

    map.addListener( 'zoom_changed', function() {
        if ( !statusTimer ) {
            refreshStatus();
        }
    } );

    map.addListener( 'click', function( event ) {
        if ( !event || !event.latLng ) {
            return;
        }
        if ( isMobile ) {
            hasSelected = true;
            map.panTo( event.latLng );
        } else {
            hasSelected = true;
            placeMarker( event.latLng );
            updateFields( event.latLng.lat(), event.latLng.lng() );
            refreshStatus();
        }
    } );

    // Responsive switch between mobile crosshair and desktop pin
    function handleModeChange( matches ) {
        isMobile = Boolean( matches );
        $el.toggleClass( 'is-mobile-crosshair', isMobile );
        map.setOptions( { fullscreenControl: !isMobile } );

        if ( isMobile ) {
            if ( marker ) {
                marker.setMap( null );
            }
            if ( hasSelected ) {
                var center = map.getCenter();
                if ( center ) {
                    updateFields( center.lat(), center.lng() );
                }
            }
        } else if ( hasSelected ) {
            var saved = readInitialCoordinates() || map.getCenter();
            if ( saved ) {
                placeMarker( saved );
            }
        }
        refreshStatus();
    }

    if ( mediaQuery ) {
        if ( typeof mediaQuery.addEventListener === 'function' ) {
            mediaQuery.addEventListener( 'change', function( e ) {
                handleModeChange( e.matches );
            } );
        } else if ( typeof mediaQuery.addListener === 'function' ) {
            mediaQuery.addListener( function( e ) {
                handleModeChange( e.matches );
            } );
        }
    }

    refreshStatus();
    return map;
}

/** Render maps on page load */
$(document).ready(function() {
    if ( typeof google === 'undefined' || typeof google.maps === 'undefined' ) {
        return;
    }
    $('.the-map').each(function() {
        // Avoid double-initialization if a Google Map (.gm-style) is already rendered inside
        if ( $(this).find('.gm-style').length > 0 ) {
            return;
        }
        initMap( $(this) );
    });
});

})(jQuery);
