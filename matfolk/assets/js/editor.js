/* Registers this theme's special blocks in the editor with a live server preview. */
( function ( wp, list ) {
	const el = wp.element.createElement;
	const SSR = wp.serverSideRender.default || wp.serverSideRender;
	( list || [] ).forEach( ( b ) => {
		if ( wp.blocks.getBlockType( b.name ) ) return;
		wp.blocks.registerBlockType( b.name, {
			apiVersion: 3, title: b.title, category: 'theme', icon: 'art',
			attributes: { align: { type: 'string' } },
			supports: { html: false, align: [ 'wide', 'full' ] },
			edit: () => el( 'div', wp.blockEditor.useBlockProps(), el( 'div', { style: { pointerEvents: 'none' } }, el( SSR, { block: b.name } ) ) ),
			save: () => null,
		} );
	} );
} )( window.wp, window.themeBlocks );
