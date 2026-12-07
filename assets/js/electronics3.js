/* ==========================================================================
   INERGIX - Electronics 3 style layer (product navigation)
   ========================================================================== */

(function () {
	'use strict';

	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Product page: sticky anchor navigation ------------------------------- */
	var nav = document.querySelector('.ix-pnav');

	if (nav) {
		var links = Array.prototype.slice.call(nav.querySelectorAll('a[href^="#"]'));
		var targets = links.map(function (link) {
			return document.getElementById(link.getAttribute('href').slice(1));
		});

		links.forEach(function (link, index) {
			link.addEventListener('click', function (event) {
				var target = targets[index];

				if (!target) {
					return;
				}

				event.preventDefault();
				target.scrollIntoView({ behavior: reduced ? 'auto' : 'smooth', block: 'start' });

				if (window.history && window.history.replaceState) {
					window.history.replaceState(null, '', link.getAttribute('href'));
				}
			});
		});

		if ('IntersectionObserver' in window) {
			var observer = new IntersectionObserver(function (entries) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) {
						return;
					}

					links.forEach(function (link) {
						link.classList.toggle('is-active', link.getAttribute('href') === '#' + entry.target.id);
					});
				});
			}, { rootMargin: '-25% 0px -65% 0px' });

			targets.forEach(function (target) {
				if (target) {
					observer.observe(target);
				}
			});
		}

		if (links[0]) {
			links[0].classList.add('is-active');
		}
	}
	/* Checkout: the address step is just an address, not a delivery step ---- */
	var fixCheckoutLabels = function () {
		var nodes = document.querySelectorAll(
			'.wc-block-components-checkout-step__title, .wc-block-checkout__shipping-fields .screen-reader-text'
		);

		for (var i = 0; i < nodes.length; i++) {
			if (nodes[i].textContent.trim() === 'Adresse de livraison') {
				nodes[i].textContent = 'Adresse';
			}
		}
	};

	if (document.body && document.body.classList.contains('woocommerce-checkout')) {
		fixCheckoutLabels();

		if (window.MutationObserver) {
			new MutationObserver(fixCheckoutLabels).observe(document.body, { childList: true, subtree: true });
		}
	}

})();
