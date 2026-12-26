/* Matfolk: pace slider. The style name stretches wide when the class is slow and tightens when it is strong. */
( () => {
	document.querySelectorAll( '[data-pace]' ).forEach( ( root ) => {
		const list = JSON.parse( root.dataset.pace ), input = root.querySelector( 'input' );
		const q = ( s ) => root.querySelector( s );
		const set = () => {
			const i = Number( input.value ), s = list[ i ];
			root.style.setProperty( '--t', i / ( list.length - 1 ) );
			q( '.paceit__name' ).textContent = s.name;
			q( '.paceit__feel' ).textContent = s.feel;
			q( '.paceit__text' ).textContent = s.text;
			q( '.paceit__go' ).href = s.url;
			input.setAttribute( 'aria-valuetext', s.name );
		};
		input.addEventListener( 'input', set );
		set();
	} );
} )();
