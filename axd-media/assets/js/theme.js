/**
 * AXD Media front-end enhancements (no dependencies).
 *
 * Our Work: filter the project grid by solution and industry. Buttons come
 * from the [axd_project_filters] shortcode; cards carry
 * "axd_project_type-{slug}" and "axd_industry-{slug}" classes.
 */
( function () {
	'use strict';

	document.querySelectorAll( '.axd-filterbar' ).forEach( function ( bar ) {
		var scope = bar.closest( '.axd-section' ) || document;
		var cards = scope.querySelectorAll( '.axd-projects .wp-block-post' );
		var count = bar.querySelector( '.axd-filtercount' );
		var state = {};

		function apply() {
			var shown = 0;
			cards.forEach( function ( card ) {
				var ok = Object.keys( state ).every( function ( g ) {
					return state[ g ] === 'all' || card.classList.contains( state[ g ] );
				} );
				card.hidden = ! ok;
				if ( ok ) {
					shown++;
				}
			} );
			if ( count ) {
				count.textContent = shown === cards.length ? '' : ( shown ? shown + ( shown === 1 ? ' project' : ' projects' ) + ' shown' : 'No projects match both filters yet.' );
			}
		}

		bar.querySelectorAll( '.axd-filters' ).forEach( function ( group ) {
			state[ group.getAttribute( 'data-group' ) ] = 'all';
			group.addEventListener( 'click', function ( event ) {
				var button = event.target.closest( '.axd-filter' );
				if ( ! button ) {
					return;
				}
				group.querySelectorAll( '.axd-filter' ).forEach( function ( b ) {
					var on = b === button;
					b.classList.toggle( 'is-active', on );
					b.setAttribute( 'aria-pressed', on ? 'true' : 'false' );
				} );
				state[ group.getAttribute( 'data-group' ) ] = button.getAttribute( 'data-filter' );
				apply();
			} );
		} );
	} );
}() );

/**
 * Homepage AI hub: pause the animation while it is off screen, and keep it
 * still for visitors who prefer reduced motion.
 */
( function () {
	'use strict';

	var hub = document.querySelector( '.hub' );
	if ( ! hub ) {
		return;
	}
	var svg = hub.querySelector( 'svg' );
	var rm = window.matchMedia ? window.matchMedia( '(prefers-reduced-motion: reduce)' ) : { matches: false };

	function set( on ) {
		hub.classList.toggle( 'paused', ! on );
		if ( svg && svg.pauseAnimations ) {
			if ( on ) {
				svg.unpauseAnimations();
			} else {
				svg.pauseAnimations();
			}
		}
	}

	if ( rm.matches ) {
		set( false );
		return;
	}
	if ( 'IntersectionObserver' in window ) {
		var io = new IntersectionObserver( function ( entries ) {
			set( entries[ 0 ].isIntersecting );
		} );
		io.observe( hub );
	}
}() );
