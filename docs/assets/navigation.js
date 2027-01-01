( function () {
	var nav = document.getElementById( 'site-navigation' );
	var button = document.querySelector( '.menu-toggle' );
	if ( ! nav || ! button ) {
		return;
	}
	button.addEventListener( 'click', function () {
		var open = nav.classList.toggle( 'toggled' );
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
	} );
	nav.addEventListener( 'click', function ( event ) {
		if ( event.target.tagName === 'A' ) {
			nav.classList.remove( 'toggled' );
			button.setAttribute( 'aria-expanded', 'false' );
		}
	} );
}() );
