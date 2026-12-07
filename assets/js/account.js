/* INERGIX – Mon compte: tabs + Contact Form 7 order follow-up. */
( function () {
	'use strict';

	var tabs = Array.prototype.slice.call( document.querySelectorAll( '.ix-ac-tab' ) );
	var panels = Array.prototype.slice.call( document.querySelectorAll( '.ix-ac-panel' ) );

	function activate( name ) {
		tabs.forEach( function ( tab ) {
			var on = tab.getAttribute( 'data-tab' ) === name;
			tab.classList.toggle( 'is-active', on );
			tab.setAttribute( 'aria-selected', on ? 'true' : 'false' );
		} );
		panels.forEach( function ( panel ) {
			panel.classList.toggle( 'is-active', panel.getAttribute( 'data-panel' ) === name );
		} );
	}

	tabs.forEach( function ( tab ) {
		tab.addEventListener( 'click', function () {
			activate( tab.getAttribute( 'data-tab' ) );
		} );
	} );

	Array.prototype.forEach.call( document.querySelectorAll( '[data-goto]' ), function ( button ) {
		button.addEventListener( 'click', function () {
			var target = button.getAttribute( 'data-goto' );
			activate( target );
			var tab = document.querySelector( '.ix-ac-tab[data-tab="' + target + '"]' );
			if ( tab ) {
				tab.focus();
			}
		} );
	} );

	var data = window.ixAccountData || {};
	var result = document.getElementById( 'ix-ac-result' );

	function node( tag, className, text ) {
		var el = document.createElement( tag );
		if ( className ) {
			el.className = className;
		}
		if ( text !== undefined && text !== null ) {
			el.textContent = String( text );
		}
		return el;
	}

	function renderMessage( message, className ) {
		if ( ! result ) {
			return;
		}
		result.hidden = false;
		result.innerHTML = '';
		result.appendChild( node( 'p', className || 'ix-ac-result-error', message ) );
	}

	function renderError( message ) {
		renderMessage( message, 'ix-ac-result-error' );
	}

	function renderOrder( order ) {
		if ( ! result ) {
			return;
		}

		result.hidden = false;
		result.innerHTML = '';

		var head = node( 'div', 'ix-ac-result-head' );
		var titles = node( 'div', 'ix-ac-result-titles' );
		titles.appendChild( node( 'p', 'ix-ac-result-title', 'Commande #' + order.id ) );
		titles.appendChild( node( 'p', 'ix-ac-result-meta', ( order.date ? order.date + ' · ' : '' ) + order.items + ' article(s)' ) );
		head.appendChild( titles );
		head.appendChild( node( 'span', 'ix-ac-order-status', order.label ) );
		result.appendChild( head );

		result.appendChild( node( 'p', 'ix-ac-result-note', order.note ) );

		if ( Array.isArray( order.timeline ) && order.timeline.length ) {
			var steps = node( 'ol', 'ix-ac-steps' );
			order.timeline.forEach( function ( step ) {
				var li = node( 'li', 'ix-ac-step ix-ac-step--' + step.state );
				li.appendChild( node( 'span', 'ix-ac-step-dot', '' ) );
				li.appendChild( node( 'span', '', step.label ) );
				steps.appendChild( li );
			} );
			result.appendChild( steps );
		}

		result.scrollIntoView( { behavior: 'smooth', block: 'nearest' } );
	}

	function lookup( orderId, email ) {
		if ( ! result || ! data.ajaxUrl ) {
			return;
		}

		renderMessage( 'Recherche en cours…', 'ix-ac-result-loading' );

		var body = new URLSearchParams();
		body.append( 'action', 'ix_track_order' );
		body.append( 'nonce', data.nonce || '' );
		body.append( 'order_id', orderId );
		body.append( 'email', email );

		fetch( data.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
			body: body.toString()
		} )
			.then( function ( response ) {
				return response.json();
			} )
			.then( function ( json ) {
				if ( json && json.success && json.data ) {
					renderOrder( json.data );
				} else {
					renderError( ( json && json.data && json.data.message ) || 'Impossible de retrouver cette commande pour le moment.' );
				}
			} )
			.catch( function () {
				renderError( 'Le suivi est momentanément indisponible. Réessayez ou appelez le +212 522 992 910.' );
			} );
	}

	document.addEventListener( 'wpcf7mailsent', function ( event ) {
		var form = event.target;
		if ( ! form || ! form.querySelector ) {
			return;
		}

		var orderField = form.querySelector( '[name="ix-order-id"]' );
		var emailField = form.querySelector( '[name="ix-email"]' );
		if ( ! orderField || ! emailField ) {
			return;
		}

		var orderId = String( orderField.value || '' ).trim();
		var email = String( emailField.value || '' ).trim();

		if ( ! orderId || ! email ) {
			return;
		}

		activate( 'track' );
		lookup( orderId, email );
	}, true );

	var loginForm = document.getElementById( 'ix-ac-login-form' );
	var loginResult = document.getElementById( 'ix-ac-login-result' );

	if ( loginForm ) {
		loginForm.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			if ( ! loginResult || ! data.ajaxUrl ) {
				return;
			}

			var button = loginForm.querySelector( '[type="submit"]' );
			var log = loginForm.querySelector( '[name="log"]' );
			var pwd = loginForm.querySelector( '[name="pwd"]' );
			var remember = loginForm.querySelector( '[name="rememberme"]' );

			if ( ! log.value.trim() || ! pwd.value ) {
				showLoginMessage( 'Indiquez votre identifiant et votre mot de passe.', true );
				return;
			}

			if ( button ) {
				button.disabled = true;
			}
			showLoginMessage( 'Connexion en cours…', false );

			var body = new URLSearchParams();
			body.append( 'action', 'ix_account_login' );
			body.append( 'nonce', data.nonce || '' );
			body.append( 'log', log.value.trim() );
			body.append( 'pwd', pwd.value );
			if ( remember && remember.checked ) {
				body.append( 'rememberme', 'forever' );
			}

			fetch( data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString()
			} )
				.then( function ( response ) { return response.json(); } )
				.then( function ( json ) {
					if ( json && json.success ) {
						showLoginMessage( 'Connexion réussie, redirection…', false );
						window.location.href = ( json.data && json.data.redirect ) || window.location.href;
					} else {
						showLoginMessage( ( json && json.data && json.data.message ) || 'Connexion impossible pour le moment.', true );
						if ( button ) { button.disabled = false; }
					}
				} )
				.catch( function () {
					showLoginMessage( 'La connexion est momentanément indisponible. Réessayez.', true );
					if ( button ) { button.disabled = false; }
				} );
		} );
	}

	var resetForm = document.getElementById( 'ix-ac-reset-form' );
	var forgot = document.getElementById( 'ix-ac-forgot' );
	var resetBack = document.getElementById( 'ix-ac-reset-back' );

	function showReset( visible ) {
		if ( ! resetForm || ! loginForm ) { return; }
		resetForm.hidden = ! visible;
		loginForm.hidden = visible;
		if ( loginResult ) { loginResult.hidden = true; }
		if ( visible ) {
			resetForm.querySelector( '[name="email"]' ).focus();
		} else {
			loginForm.querySelector( '[name="log"]' ).focus();
		}
	}

	if ( forgot ) { forgot.addEventListener( 'click', function () { showReset( true ); } ); }
	if ( resetBack ) { resetBack.addEventListener( 'click', function () { showReset( false ); } ); }

	if ( resetForm ) {
		resetForm.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			if ( ! loginResult || ! data.ajaxUrl ) { return; }

			var button = resetForm.querySelector( '[type="submit"]' );
			var email = resetForm.querySelector( '[name="email"]' );

			if ( ! email.value.trim() ) {
				showLoginMessage( 'Indiquez votre adresse e-mail.', true );
				return;
			}

			button.disabled = true;
			showLoginMessage( 'Envoi en cours…', false );

			var body = new URLSearchParams();
			body.append( 'action', 'ix_account_lost_password' );
			body.append( 'nonce', data.nonce || '' );
			body.append( 'email', email.value.trim() );

			fetch( data.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString()
			} )
				.then( function ( response ) { return response.json(); } )
				.then( function ( json ) {
					if ( json && json.success ) {
						showLoginMessage( ( json.data && json.data.message ) || 'Si cette adresse est associée à un compte, un lien de réinitialisation vient d’être envoyé.', false );
					} else {
						showLoginMessage( ( json && json.data && json.data.message ) || 'Impossible d’envoyer le lien pour le moment.', true );
					}
					button.disabled = false;
				} )
				.catch( function () {
					showLoginMessage( 'L’envoi est momentanément indisponible. Réessayez.', true );
					button.disabled = false;
				} );
		} );
	}

	function showLoginMessage( message, isError ) {
		if ( ! loginResult ) { return; }
		loginResult.hidden = false;
		loginResult.textContent = message;
		loginResult.classList.toggle( 'is-error', !! isError );
	}
}() );
