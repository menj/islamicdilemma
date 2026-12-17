/* The theme's three blocks in the editor: Abstract box, Citation box and End mark. Server-rendered, so
   the editor shows a labelled placeholder (the Abstract box shows its own text, editable). */
( function ( wp ) {
	'use strict';
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var be = wp.blockEditor;
	var c = wp.components;

	var styles = [ 'modern', 'academic', 'minimal', 'card', 'ruled', 'editorial', 'summary', 'bulletin' ];

	wp.blocks.registerBlockType( 'islamicdilemma/abstract', {
		edit: function ( props ) {
			var a = props.attributes;
			var set = props.setAttributes;
			return el( wp.element.Fragment, null,
				el( be.InspectorControls, null,
					el( c.PanelBody, { title: __( 'Abstract box', 'islamicdilemma' ) },
						el( c.TextControl, { label: __( 'Subtitle', 'islamicdilemma' ), value: a.subtitle, onChange: function ( v ) { set( { subtitle: v } ); } } ),
						el( c.SelectControl, { label: __( 'Look', 'islamicdilemma' ), value: a.boxStyle, options: [ { label: __( 'Theme Options default', 'islamicdilemma' ), value: '' } ].concat( styles.map( function ( s ) { return { label: s.charAt( 0 ).toUpperCase() + s.slice( 1 ), value: s }; } ) ), onChange: function ( v ) { set( { boxStyle: v } ); } } ),
						el( c.SelectControl, { label: __( 'Title element', 'islamicdilemma' ), value: a.titleTag, options: [ 'div', 'h2', 'h3', 'h4', 'h5', 'h6', 'p', 'span' ].map( function ( t ) { return { label: t, value: t }; } ), onChange: function ( v ) { set( { titleTag: v } ); } } )
					)
				),
				el( 'div', be.useBlockProps( { className: 'isd-abstract isd-abstract--' + ( a.boxStyle || 'modern' ) } ),
					el( be.RichText, { tagName: 'div', className: 'isd-abstract__title', value: a.title, placeholder: __( 'Abstract', 'islamicdilemma' ), allowedFormats: [], onChange: function ( v ) { set( { title: v } ); } } ),
					a.subtitle ? el( 'div', { className: 'isd-abstract__subtitle' }, a.subtitle ) : null,
					el( 'div', { className: 'isd-abstract__content' }, el( be.InnerBlocks, { allowedBlocks: [ 'core/paragraph', 'core/list' ], template: [ [ 'core/paragraph', { placeholder: __( 'Write the abstract…', 'islamicdilemma' ) } ] ] } ) )
				)
			);
		},
		save: function () {
			return el( be.InnerBlocks.Content );
		}
	} );

	function placeholder( label, text ) {
		return function () {
			return el( 'div', be.useBlockProps( { className: 'isd-cite' } ), el( 'strong', null, label ), el( 'p', { style: { margin: '.4rem 0 0' } }, text ) );
		};
	}
	wp.blocks.registerBlockType( 'islamicdilemma/cite', {
		edit: placeholder( __( 'Cite this page', 'islamicdilemma' ), __( 'The citation box appears here on the page, with the styles chosen in Theme Options > Academic.', 'islamicdilemma' ) ),
		save: function () { return null; }
	} );
	wp.blocks.registerBlockType( 'islamicdilemma/endmark', {
		edit: function () {
			return el( 'p', be.useBlockProps( { style: { textAlign: 'center' } } ), '✦ ', el( 'span', { style: { opacity: 0.6, fontSize: '.8em' } }, __( 'End mark', 'islamicdilemma' ) ) );
		},
		save: function () { return null; }
	} );
}( window.wp ) );
