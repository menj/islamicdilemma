/* Citations (inc/citepress.php): the style picker, the copy button and the exports.
   Everything the exports need sits in the data-isd-cite attribute; nothing is sent anywhere. */
( function () {
	'use strict';

	function clean( s ) {
		return String( s || '' ).replace( /\s+/g, ' ' ).trim();
	}
	function esc( s ) {
		return clean( s ).replace( /\\/g, '\\\\' ).replace( /"/g, '\\"' );
	}
	function build( format, c ) {
		var authors = c.authors && c.authors.length ? c.authors : [ c.site ];
		var key = ( c.site || 'site' ).replace( /[^A-Za-z0-9]/g, '' ) + c.year;
		var now = new Date();
		var out = { text: '', mime: 'text/plain;charset=utf-8', ext: 'txt' };
		if ( 'bibtex' === format ) {
			out.text = '@misc{' + key + ',\n  title={' + clean( c.title ) + '},\n  author={' + authors.map( clean ).join( ' and ' ) + '},\n  howpublished={' + clean( c.site ) + '},\n  year={' + c.year + '},\n  url={' + c.url + '}\n}';
			out.ext = 'bib';
		} else if ( 'ris' === format ) {
			out.text = 'TY  - ELEC\nTI  - ' + clean( c.title ) + '\n' + authors.map( function ( a ) { return 'AU  - ' + clean( a ); } ).join( '\n' ) + '\nT2  - ' + clean( c.site ) + '\nPY  - ' + c.year + '\nDA  - ' + c.date.replace( /-/g, '/' ) + '\nUR  - ' + c.url + '\nLA  - ' + c.lang + '\nER  - ';
			out.ext = 'ris';
		} else if ( 'endnote' === format ) {
			out.text = '%0 Web Page\n%T ' + clean( c.title ) + '\n' + authors.map( function ( a ) { return '%A ' + clean( a ); } ).join( '\n' ) + '\n%B ' + clean( c.site ) + '\n%D ' + c.year + '\n%U ' + c.url;
			out.ext = 'enw';
		} else if ( 'csl-json' === format ) {
			out.text = JSON.stringify( [ {
				type: 'webpage', id: key, title: clean( c.title ),
				author: authors.map( function ( a ) { return { literal: clean( a ) }; } ),
				'container-title': clean( c.site ), URL: c.url,
				issued: { 'date-parts': [ c.date.split( '-' ).map( Number ) ] },
				accessed: { 'date-parts': [ [ now.getFullYear(), now.getMonth() + 1, now.getDate() ] ] },
				language: c.lang
			} ], null, 2 );
			out.mime = 'application/json;charset=utf-8';
			out.ext = 'json';
		} else if ( 'cff' === format ) {
			out.text = 'cff-version: 1.2.0\nmessage: "If you use this work, please cite it as below."\ntitle: "' + esc( c.title ) + '"\nauthors:\n' + authors.map( function ( a ) { return '  - name: "' + esc( a ) + '"'; } ).join( '\n' ) + '\ndate-released: ' + c.date + '\nurl: "' + c.url + '"\ntype: article\njournal: "' + esc( c.site ) + '"\n';
			out.ext = 'cff';
		} else if ( 'dublin-core' === format ) {
			out.text = '<?xml version="1.0" encoding="UTF-8"?>\n<metadata xmlns:dc="http://purl.org/dc/elements/1.1/">\n  <dc:title>' + xml( c.title ) + '</dc:title>\n' + authors.map( function ( a ) { return '  <dc:creator>' + xml( a ) + '</dc:creator>'; } ).join( '\n' ) + '\n  <dc:publisher>' + xml( c.site ) + '</dc:publisher>\n  <dc:date>' + c.date + '</dc:date>\n  <dc:identifier>' + xml( c.url ) + '</dc:identifier>\n  <dc:language>' + c.lang + '</dc:language>\n  <dc:type>Text</dc:type>\n</metadata>';
			out.mime = 'application/xml;charset=utf-8';
			out.ext = 'xml';
		}
		return out;
	}
	function xml( s ) {
		return clean( s ).replace( /&/g, '&amp;' ).replace( /</g, '&lt;' ).replace( />/g, '&gt;' ).replace( /"/g, '&quot;' );
	}
	function download( file, name ) {
		var url = URL.createObjectURL( new Blob( [ file.text ], { type: file.mime } ) );
		var a = document.createElement( 'a' );
		a.href = url;
		a.download = name + '.' + file.ext;
		document.body.appendChild( a );
		a.click();
		document.body.removeChild( a );
		setTimeout( function () { URL.revokeObjectURL( url ); }, 1000 );
	}
	function copyText( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text );
		}
		return new Promise( function ( resolve, reject ) {
			var t = document.createElement( 'textarea' );
			t.value = text;
			t.setAttribute( 'readonly', '' );
			t.style.position = 'fixed';
			t.style.opacity = '0';
			document.body.appendChild( t );
			t.select();
			try { document.execCommand( 'copy' ) ? resolve() : reject(); } catch ( e ) { reject( e ); }
			document.body.removeChild( t );
		} );
	}

	document.querySelectorAll( '.isd-cite' ).forEach( function ( box ) {
		var data;
		try { data = JSON.parse( box.getAttribute( 'data-isd-cite' ) ); } catch ( e ) { return; }
		var select = box.querySelector( '.isd-cite__select' );
		var texts = box.querySelectorAll( '.isd-cite__text' );
		var status = box.querySelector( '.isd-cite__status' );
		box.querySelectorAll( '[hidden].isd-cite__btn, .isd-cite__select[hidden]' ).forEach( function ( el ) { el.hidden = false; } );
		function current() {
			var shown = box.querySelector( '.isd-cite__text:not([hidden])' );
			return shown ? shown.textContent.trim() : '';
		}
		if ( select ) {
			select.addEventListener( 'change', function () {
				texts.forEach( function ( p ) { p.hidden = p.getAttribute( 'data-style' ) !== select.value; } );
			} );
		}
		box.addEventListener( 'click', function ( e ) {
			var btn = e.target.closest( '.isd-cite__btn' );
			if ( ! btn ) { return; }
			if ( 'copy' === btn.getAttribute( 'data-act' ) ) {
				copyText( current() ).then( function () {
					var was = btn.textContent;
					btn.textContent = data.copied;
					if ( status ) { status.textContent = data.copied; }
					setTimeout( function () { btn.textContent = was; if ( status ) { status.textContent = ''; } }, 1800 );
				} ).catch( function () {} );
			} else {
				download( build( btn.getAttribute( 'data-format' ), data ), 'citation-' + data.year );
			}
		} );
	} );
}() );
