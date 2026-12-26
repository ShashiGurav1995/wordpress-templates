/* Registers every Frontdesk block in the editor with a live server preview and simple settings. */
( function ( wp, list ) {
	const el = wp.element.createElement;
	const { InspectorControls, useBlockProps } = wp.blockEditor;
	const { PanelBody, TextControl, ToggleControl } = wp.components;
	const SSR = wp.serverSideRender.default || wp.serverSideRender;
	const nice = ( k ) => k.charAt( 0 ).toUpperCase() + k.slice( 1 );
	( list || [] ).forEach( ( b ) => {
		if ( wp.blocks.getBlockType( b.name ) ) return;
		wp.blocks.registerBlockType( b.name, {
			apiVersion: 3,
			title: b.title,
			category: 'widgets',
			icon: 'heart',
			attributes: Object.assign( { align: { type: 'string' } }, b.attributes ),
			supports: { align: [ 'wide', 'full' ], html: false },
			edit: ( { attributes, setAttributes } ) =>
				el( 'div', useBlockProps( { inert: undefined } ),
					Object.keys( b.attributes ).length ? el( InspectorControls, null, el( PanelBody, { title: 'Settings' },
						Object.entries( b.attributes ).map( ( [ k, d ] ) =>
							d.type === 'boolean'
								? el( ToggleControl, { key: k, label: nice( k ), checked: !! attributes[ k ], onChange: ( v ) => setAttributes( { [ k ]: v } ), __nextHasNoMarginBottom: true } )
								: el( TextControl, { key: k, label: nice( k ), type: d.type === 'number' ? 'number' : 'text', value: attributes[ k ], onChange: ( v ) => setAttributes( { [ k ]: d.type === 'number' ? Number( v ) : v } ), __nextHasNoMarginBottom: true, __next40pxDefaultSize: true } )
						)
					) ) : null,
					el( 'div', { style: { pointerEvents: 'none' } }, el( SSR, { block: b.name, attributes } ) )
				),
			save: () => null,
		} );
	} );
} )( window.wp, window.frontdeskBlocks );
