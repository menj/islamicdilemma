/*
 * Note previews (inc/content/apparatus.php). A footnote number, or a link to a glossary entry, opens a
 * small slip with the note or the definition. Without this script the numbers stay ordinary links.
 *
 * Mouse: hover shows the slip and a click still goes to the note.
 * Touch: a tap shows the slip, which has its own "Go to note" link.
 * Keyboard: focus shows the slip, Tab reaches its link, Escape closes it.
 */
( function () {
	var refs = document.querySelectorAll( '.wp-block-post-content sup.n a, .wp-block-post-content sup.fn a, .wp-block-post-content a.id-gloss' );
	var text = window.idApparatus || {};
	if ( ! refs.length ) {
		return;
	}
	var slip = document.createElement( 'div' );
	slip.className = 'id-slip';
	slip.id = 'id-slip';
	slip.hidden = true;
	document.body.appendChild( slip );

	var owner = null;
	var timer;
	var quiet = false; // Set while focus goes back after Escape, so the slip stays shut.

	function hide() {
		clearTimeout( timer );
		slip.hidden = true;
		if ( owner ) {
			owner.removeAttribute( 'aria-expanded' );
		}
		owner = null;
	}
	function later() {
		clearTimeout( timer );
		timer = setTimeout( hide, 250 );
	}
	function element( tag, className, content ) {
		var el = document.createElement( tag );
		el.className = className;
		el.textContent = content;
		return el;
	}
	function fill( a ) {
		slip.textContent = '';
		if ( a.dataset.idDef ) {
			slip.appendChild( element( 'span', 'id-slip-head', text.glossary + ' · ' + a.dataset.idTerm ) );
			slip.appendChild( document.createTextNode( a.dataset.idDef ) );
			return true;
		}
		var target = document.getElementById( ( a.getAttribute( 'href' ) || '' ).slice( 1 ) );
		var item = target && target.closest( 'li' );
		if ( ! item ) {
			return false;
		}
		var copy = item.cloneNode( true );
		copy.querySelectorAll( 'a[href^="#r"], a[href$="-link"]' ).forEach( function ( back ) {
			back.remove();
		} );
		copy.querySelectorAll( '[id]' ).forEach( function ( el ) {
			el.removeAttribute( 'id' );
		} );
		slip.appendChild( element( 'span', 'id-slip-head', String( text.note ).replace( '%s', a.textContent.trim() ) ) );
		while ( copy.firstChild ) {
			slip.appendChild( copy.firstChild );
		}
		slip.appendChild( document.createElement( 'br' ) );
		var go = element( 'a', 'id-slip-go', text.go );
		go.href = a.getAttribute( 'href' );
		slip.appendChild( go );
		return true;
	}
	function show( a ) {
		clearTimeout( timer );
		if ( owner && owner !== a ) {
			owner.removeAttribute( 'aria-expanded' );
		}
		if ( ! fill( a ) ) {
			hide();
			return false;
		}
		owner = a;
		a.setAttribute( 'aria-expanded', 'true' );
		slip.hidden = false;
		var at = a.getBoundingClientRect();
		var width = slip.offsetWidth;
		var height = slip.offsetHeight;
		var room = document.documentElement.clientWidth;
		var left = Math.max( 12, Math.min( at.left + at.width / 2 - width / 2, room - width - 12 ) );
		var above = at.bottom + height + 14 > window.innerHeight && at.top - height - 10 > 60;
		slip.style.left = left + window.scrollX + 'px';
		slip.style.top = ( above ? at.top - height - 10 : at.bottom + 10 ) + window.scrollY + 'px';
		return true;
	}

	refs.forEach( function ( a ) {
		a.addEventListener( 'pointerenter', function ( e ) {
			if ( 'mouse' === e.pointerType ) {
				show( a );
			}
		} );
		a.addEventListener( 'pointerleave', function ( e ) {
			if ( 'mouse' === e.pointerType ) {
				later();
			}
		} );
		a.addEventListener( 'focus', function () {
			if ( ! quiet && a.matches( ':focus-visible' ) ) {
				show( a );
			}
		} );
		a.addEventListener( 'blur', function ( e ) {
			if ( ! slip.contains( e.relatedTarget ) ) {
				later();
			}
		} );
		a.addEventListener( 'click', function ( e ) {
			// A second tap on a glossary term follows the link; a footnote's slip closes instead.
			var open = owner === a && ! slip.hidden;
			if ( window.matchMedia( '(hover: none)' ).matches && ! ( open && a.dataset.idDef ) ) {
				if ( open ) {
					e.preventDefault();
					e.stopPropagation();
					hide();
				} else if ( show( a ) ) {
					e.preventDefault();
					e.stopPropagation(); // The read more gate opens on note links; a preview must not open it.
				}
				return;
			}
			hide();
		} );
	} );
	slip.addEventListener( 'pointerenter', function () {
		clearTimeout( timer );
	} );
	slip.addEventListener( 'pointerleave', later );
	slip.addEventListener( 'click', function ( e ) {
		if ( e.target.closest( '.id-slip-go' ) ) {
			setTimeout( hide, 0 );
		}
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( ! owner ) {
			return;
		}
		var go = slip.querySelector( '.id-slip-go' );
		if ( 'Escape' === e.key ) {
			var back = owner;
			var inside = slip.contains( document.activeElement );
			hide();
			if ( inside ) {
				quiet = true;
				back.focus( { preventScroll: true } );
				quiet = false;
			}
		} else if ( 'Tab' === e.key && go ) {
			if ( ! e.shiftKey && document.activeElement === owner ) {
				e.preventDefault();
				go.focus();
			} else if ( document.activeElement === go ) {
				// Back to the number, so the next Tab carries on through the text.
				var from = owner;
				quiet = true;
				from.focus();
				quiet = false;
				hide();
				if ( e.shiftKey ) {
					e.preventDefault();
				}
			}
		}
	} );
	document.addEventListener( 'pointerdown', function ( e ) {
		if ( owner && ! slip.contains( e.target ) && ! owner.contains( e.target ) ) {
			hide();
		}
	} );
}() );
