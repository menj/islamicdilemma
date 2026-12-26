/**
 * Running head on articles (inc/presentation/finish.php): the title and the current section, shown
 * once the page title has scrolled away and hidden again at the footer. Decorative (aria-hidden),
 * so without JavaScript there is none.
 */
( function () {
	'use strict';
	var run = document.querySelector( '.id-runhead' );
	var title = document.querySelector( '.pagehero h1' );
	if ( ! run || ! title ) {
		return;
	}
	var label = run.querySelector( 'span' );
	var headings = Array.prototype.slice.call( document.querySelectorAll( '.wp-block-post-content.prose > h2.wp-block-heading' ) );
	var footer = document.querySelector( 'footer.wp-block-template-part' );
	var queued = false;

	// The section number matches the one in the margin and the contents list: the notes have none.
	function section( line ) {
		var number = 0;
		var text = '';
		for ( var i = 0; i < headings.length && headings[ i ].getBoundingClientRect().top < line; i++ ) {
			var notes = headings[ i ].classList.contains( 'notes-title' );
			number += notes ? 0 : 1;
			text = ( notes ? '' : '§ ' + number + ' · ' ) + headings[ i ].textContent.trim();
		}
		return text;
	}

	function update() {
		queued = false;
		var on = title.getBoundingClientRect().bottom < 0 &&
			( ! footer || footer.getBoundingClientRect().top > window.innerHeight * 0.5 );
		var text = section( window.innerHeight * 0.35 );
		if ( label.textContent !== text ) {
			label.textContent = text;
		}
		run.classList.toggle( 'has-section', '' !== text );
		run.classList.toggle( 'is-on', on );
	}

	function queue() {
		if ( ! queued ) {
			queued = true;
			window.requestAnimationFrame( update );
		}
	}

	run.querySelector( 'a' ).addEventListener( 'click', function ( e ) {
		e.preventDefault();
		window.scrollTo( 0, 0 );
	} );
	run.hidden = false;
	update();
	window.addEventListener( 'scroll', queue, { passive: true } );
	window.addEventListener( 'resize', queue, { passive: true } );
	window.addEventListener( 'load', queue );
} )();
