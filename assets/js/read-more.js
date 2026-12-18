/**
 * Read more gate: front-end behaviour.
 *
 * Opens the fold when the reader presses the button, when keyboard focus
 * moves into the folded part, or when a link targets an anchor inside it
 * (footnotes, headings). Configuration comes from window.isdGate, which
 * the inline flag script in <head> sets.
 *
 * @package islamicdilemma
 * @version 1.7.0
 */
( function () {
	'use strict';

	var root = document.documentElement;
	var config = window.isdGate || { devices: 'all', breakpoint: 782, height: 600, fadeHeight: 160, auto: true };
	var reduceMotion = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : null;
	var containers = [];
	var counter = 0;

	// Without :has() support the CSS cannot fold anything, so stand down.
	if ( ! window.CSS || ! CSS.supports || ! CSS.supports( 'selector(:has(*))' ) ) {
		root.classList.remove( 'isd-on' );
		return;
	}

	function isActive() {
		return root.classList.contains( 'isd-on' );
	}

	function isOpen( container ) {
		return container.classList.contains( 'isd-open' );
	}

	// Full height of the container, measured without the fold.
	function fullHeight( container ) {
		var previous = container.style.maxHeight;
		container.style.maxHeight = 'none';
		var height = container.offsetHeight;
		container.style.maxHeight = previous;
		return height;
	}

	function open( container, options ) {
		options = options || {};

		if ( isOpen( container ) ) {
			return;
		}

		var button = container.isdButton;
		if ( button ) {
			button.setAttribute( 'aria-expanded', 'true' );
		}

		var animate = isActive() && ! options.instant && ! ( reduceMotion && reduceMotion.matches );

		if ( ! animate ) {
			container.classList.add( 'isd-open' );
		} else {
			var start = container.getBoundingClientRect().height;
			var end = fullHeight( container );
			var finished = false;

			var finish = function () {
				if ( finished ) {
					return;
				}
				finished = true;
				container.classList.remove( 'isd-animating' );
				container.style.removeProperty( 'max-height' );
				container.style.removeProperty( 'transition' );
			};

			container.style.maxHeight = start + 'px';
			container.classList.add( 'isd-open', 'isd-animating' );
			void container.offsetHeight; // Commit the start height before animating.
			container.style.transition = 'max-height 0.45s ease';
			container.style.maxHeight = end + 'px';

			container.addEventListener( 'transitionend', function handler( event ) {
				if ( event.target === container && 'max-height' === event.propertyName ) {
					container.removeEventListener( 'transitionend', handler );
					finish();
				}
			} );
			window.setTimeout( finish, 700 );
		}

		// The button disappears, so keep keyboard users in the article.
		if ( options.focus ) {
			if ( ! container.hasAttribute( 'tabindex' ) ) {
				container.setAttribute( 'tabindex', '-1' );
				container.setAttribute( 'data-isd-focus', '' );
			}
			container.focus( { preventScroll: true } );
		}
	}

	function reveal( hash ) {
		var id;

		if ( ! hash || hash.length < 2 ) {
			return;
		}
		try {
			id = decodeURIComponent( hash.slice( 1 ) );
		} catch ( error ) {
			id = hash.slice( 1 );
		}

		var target = document.getElementById( id );
		if ( ! target ) {
			return;
		}

		containers.forEach( function ( container ) {
			if ( ! isOpen( container ) && container.contains( target ) ) {
				open( container, { instant: true } );
			}
		} );
	}

	// True when a computed colour has zero alpha.
	function isTransparent( colour ) {
		if ( ! colour || 'transparent' === colour ) {
			return true;
		}
		var slash = colour.match( /\/\s*([\d.]+)(%?)\s*\)$/ );
		var comma = colour.match( /^rgba\((?:[^,]+,){3}\s*([\d.]+)\s*\)$/ );
		var alpha = slash ? slash[ 1 ] : ( comma ? comma[ 1 ] : null );
		return null !== alpha && 0 === parseFloat( alpha );
	}

	// First painted background at or above the element.
	function backgroundOf( element ) {
		while ( element && 1 === element.nodeType ) {
			var colour = window.getComputedStyle( element ).backgroundColor;
			if ( ! isTransparent( colour ) ) {
				return colour;
			}
			element = element.parentElement;
		}
		return '#ffffff';
	}

	// Automatic scheme: match the fade and button to the real page colours.
	function applyAutoColours( container ) {
		if ( ! config.auto ) {
			return;
		}

		var background = backgroundOf( container );
		var text = window.getComputedStyle( container ).color;
		var style = container.style;

		style.setProperty( '--isd-fade', background );
		style.setProperty( '--isd-button-bg', background );
		style.setProperty( '--isd-button-text', text );
		style.setProperty( '--isd-button-border', text );
		style.setProperty( '--isd-button-hover-bg', text );
		style.setProperty( '--isd-button-hover-text', background );
	}

	function setup( gate ) {
		var container = gate.parentElement;
		var button = gate.querySelector( '.isd-gate__button' );

		if ( ! container || ! button ) {
			return;
		}

		if ( ! container.id ) {
			counter += 1;
			container.id = 'isd-article-' + counter;
		}
		button.setAttribute( 'aria-controls', container.id );
		container.isdButton = button;
		containers.push( container );
		applyAutoColours( container );

		button.addEventListener( 'click', function () {
			open( container, { focus: true } );
		} );

		// Tabbing into a link below the fold opens the article.
		container.addEventListener( 'focusin', function ( event ) {
			if ( isActive() && ! isOpen( container ) && ! gate.contains( event.target ) ) {
				open( container, { instant: true } );
			}
		} );

		// An article that barely passes the fold opens at once.
		if ( isActive() && fullHeight( container ) <= config.height + config.fadeHeight ) {
			open( container, { instant: true } );
		}
	}

	function init() {
		Array.prototype.forEach.call( document.querySelectorAll( '.isd-gate' ), setup );

		if ( ! containers.length ) {
			return;
		}

		reveal( window.location.hash );
		window.addEventListener( 'hashchange', function () {
			reveal( window.location.hash );
		} );

		// Same-page anchor links: open before the browser scrolls.
		document.addEventListener( 'click', function ( event ) {
			var link = event.target.closest ? event.target.closest( 'a[href*="#"]' ) : null;
			if ( link && link.hash && link.pathname === window.location.pathname && link.host === window.location.host ) {
				reveal( link.hash );
			}
		} );

		// Mobile-only mode follows the viewport as it changes.
		if ( 'mobile' === config.devices && window.matchMedia ) {
			var query = window.matchMedia( '(max-width: ' + config.breakpoint + 'px)' );
			var sync = function () {
				root.classList.toggle( 'isd-on', query.matches );
			};
			if ( query.addEventListener ) {
				query.addEventListener( 'change', sync );
			} else if ( query.addListener ) {
				query.addListener( sync );
			}
		}
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
