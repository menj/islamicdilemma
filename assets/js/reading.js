/*
 * Marks the current section in the On this page list (inc/content/reading.php).
 * The current section is the last one whose heading has passed the upper third of the window.
 */
( function () {
	var links = Array.prototype.slice.call( document.querySelectorAll( '.toc a[href^="#"]' ) );
	var heads = links.map( function ( a ) {
		return document.getElementById( decodeURIComponent( a.hash.slice( 1 ) ) );
	} );
	if ( ! links.length ) {
		return;
	}
	var waiting = false;
	function mark() {
		var current = -1;
		waiting = false;
		heads.forEach( function ( h, i ) {
			if ( h && h.getBoundingClientRect().top < window.innerHeight * 0.35 ) {
				current = i;
			}
		} );
		links.forEach( function ( a, i ) {
			if ( i === current ) {
				a.setAttribute( 'aria-current', 'location' );
			} else {
				a.removeAttribute( 'aria-current' );
			}
		} );
	}
	window.addEventListener( 'scroll', function () {
		if ( ! waiting ) {
			waiting = true;
			window.requestAnimationFrame( mark );
		}
	}, { passive: true } );
	mark();
}() );
