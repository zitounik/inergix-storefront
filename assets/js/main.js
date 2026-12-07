/* ==========================================================================
   INERGIX – homepage interactions
   ========================================================================== */

(function () {
	'use strict';

	/* Single product: lift the breadcrumb above the two-column layout. */
	var productBreadcrumb = document.querySelector('.single-product .summary > .woocommerce-breadcrumb');
	var productShell = document.querySelector('.single-product div.product');

	if (productBreadcrumb && productShell && productShell.parentNode) {
		productShell.parentNode.insertBefore(productBreadcrumb, productShell);
	}

	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* Scroll-to-top button ------------------------------------------------
	 * Astra renders it as a focusable div; expose it as a real button for
	 * assistive technologies (click/Enter handling is Astra's). */
	var scrollTopButton = document.getElementById('ast-scroll-top');

	if (scrollTopButton) {
		scrollTopButton.setAttribute('role', 'button');
		scrollTopButton.setAttribute('aria-label', 'Revenir en haut de la page');
	}

	/* Mega menu ---------------------------------------------------------- */
	var megaBtn = document.querySelector('.ix-catbtn');
	var mega = document.getElementById('ix-mega');

	if (megaBtn && mega) {
		var setMega = function (open) {
			megaBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
			mega.setAttribute('aria-hidden', open ? 'false' : 'true');
			mega.classList.toggle('is-open', open);
			document.body.classList.toggle('ix-mega-open', open);
		};

		megaBtn.addEventListener('click', function (event) {
			event.preventDefault();
			setMega(megaBtn.getAttribute('aria-expanded') !== 'true');
		});

		document.addEventListener('click', function (event) {
			if (!mega.classList.contains('is-open')) {
				return;
			}
			if (mega.contains(event.target) || megaBtn.contains(event.target)) {
				return;
			}
			setMega(false);
		});

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && mega.classList.contains('is-open')) {
				setMega(false);
				megaBtn.focus();
			}
		});
	}

	/* Footer accordions --------------------------------------------------- */
	document.querySelectorAll('[data-footer-toggle]').forEach(function (button) {
		button.addEventListener('click', function () {
			if (!window.matchMedia || !window.matchMedia('(max-width: 767px)').matches) {
				return;
			}

			var col = button.closest('.ix-footer-col');

			if (!col) {
				return;
			}

			var open = !col.classList.contains('is-open');

			col.classList.toggle('is-open', open);
			button.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	});

	/* Product tabs ------------------------------------------------------- */
	var tabLists = document.querySelectorAll('.ix-tabs');

	tabLists.forEach(function (list) {
		var buttons = list.querySelectorAll('[data-ix-tab]');

		buttons.forEach(function (button) {
			button.addEventListener('click', function () {
				var key = button.getAttribute('data-ix-tab');

				buttons.forEach(function (item) {
					var active = item === button;
					item.classList.toggle('is-active', active);
					item.setAttribute('aria-selected', active ? 'true' : 'false');
				});

				document.querySelectorAll('[data-ix-panel]').forEach(function (panel) {
					var show = panel.getAttribute('data-ix-panel') === key;
					panel.hidden = !show;
					panel.classList.toggle('is-active', show);
				});
			});
		});
	});

	/* Hero slider (Woodmart Electronics-3 Swiper setup) ------------------- */
	document.querySelectorAll('[data-hero-slider]').forEach(function (viewport) {
		if (typeof Swiper === 'undefined') {
			return;
		}

		var root = viewport.closest('.ix-slider');
		var prev = root.querySelector('.ix-slider-arrow--prev');
		var next = root.querySelector('.ix-slider-arrow--next');
		var pagin = root.querySelector('.ix-slider-pagin');
		var slides = Array.prototype.slice.call(viewport.querySelectorAll('.ix-slide'));
		var bullets = [];

		slides.forEach(function (slide, index) {
			var label = slide.getAttribute('data-pagination-text') || '';
			var ariaLabel = slide.getAttribute('data-pagination-aria') || label;
			var bullet = document.createElement('button');

			bullet.type = 'button';
			bullet.className = 'ix-slider-pagin-item' + (0 === index ? ' is-active' : '');
			bullet.setAttribute('role', 'tab');
			bullet.setAttribute('aria-selected', 0 === index ? 'true' : 'false');
			bullet.setAttribute('aria-label', ariaLabel);
			bullet.textContent = label;
			bullet.addEventListener('click', function () {
				swiper.slideToLoop(index);
			});
			pagin.appendChild(bullet);
			bullets.push(bullet);
		});

		var restart = function () {
			root.classList.remove('ix-slider-autoplay');
			void root.offsetWidth; // Restart the CSS progress animation.
			root.classList.add('ix-slider-autoplay');
		};

		var options = {
			loop: slides.length > 1,
			speed: 700,
			grabCursor: true,
			watchOverflow: true,
			a11y: {
				prevSlideMessage: 'Diapositive précédente',
				nextSlideMessage: 'Diapositive suivante',
				firstSlideMessage: 'Ceci est la première diapositive',
				lastSlideMessage: 'Ceci est la dernière diapositive',
				paginationBulletMessage: 'Aller à la diapositive {{index}}'
			},
			autoplay: slides.length > 1 && !reduced ? {
				delay: 5000,
				disableOnInteraction: false,
				pauseOnMouseEnter: true
			} : false,
			navigation: {
				prevEl: prev,
				nextEl: next,
				disabledClass: 'is-disabled'
			},
			wrapperClass: 'ix-slider-track',
			slideClass: 'ix-slide',
			slideActiveClass: 'is-active',
			slideVisibleClass: 'is-visible',
			slideNextClass: 'is-next',
			slidePrevClass: 'is-prev',
			slideFullyVisibleClass: 'is-full',
			containerModifierClass: 'ix-swiper-',
			on: {
				init: function () {
					root.classList.add('ix-slider-autoplay');
				},
				slideChange: function () {
					var index = this.realIndex;

					bullets.forEach(function (bullet, i) {
						var active = i === index;
						bullet.classList.toggle('is-active', active);
						bullet.setAttribute('aria-selected', active ? 'true' : 'false');
					});

					restart();
				}
			}
		};

		// The client Inerboard banner uses a cross-fade, not the sliding
		// homepage hero. Keep every other slider on the original transform.
		if (root.classList.contains('ix-brand-slider--client')) {
			options.effect = 'fade';
			options.fadeEffect = { crossFade: true };
			options.speed = 500;
		}

		var swiper = new Swiper(viewport, options);

		root.addEventListener('mouseenter', function () {
			root.classList.add('is-paused');
		});

		root.addEventListener('mouseleave', function () {
			root.classList.remove('is-paused');
		});

		/* Recalculate slide widths when the viewport is resized or rotated. */
		var lastWidth = window.innerWidth;

		window.addEventListener('resize', function () {
			if (window.innerWidth === lastWidth) {
				return;
			}

			lastWidth = window.innerWidth;
			swiper.update();
		});
	});

	/* Mobile drawer ------------------------------------------------------ */
	var mnav = document.getElementById('ix-mnav');
	var mnavOverlay = document.querySelector('.ix-mnav-overlay');
	var mnavToggles = document.querySelectorAll('.ix-mnav-toggle');

	if (mnav) {
		var setMnav = function (open) {
			mnav.classList.toggle('is-open', open);
			mnav.setAttribute('aria-hidden', open ? 'false' : 'true');

			if (mnavOverlay) {
				mnavOverlay.classList.toggle('is-open', open);
			}

			document.body.classList.toggle('ix-mnav-open', open);

			mnavToggles.forEach(function (toggle) {
				toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		};

		mnavToggles.forEach(function (toggle) {
			toggle.addEventListener('click', function (event) {
				event.preventDefault();
				setMnav(!mnav.classList.contains('is-open'));
			});
		});

		if (mnavOverlay) {
			mnavOverlay.addEventListener('click', function () {
				setMnav(false);
			});
		}

		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && mnav.classList.contains('is-open')) {
				setMnav(false);
			}
		});

		var mnavTabs = mnav.querySelectorAll('[data-ix-mtab]');

		mnavTabs.forEach(function (tab) {
			tab.addEventListener('click', function () {
				var key = tab.getAttribute('data-ix-mtab');

				mnavTabs.forEach(function (item) {
					var active = item === tab;
					item.classList.toggle('is-active', active);
					item.setAttribute('aria-selected', active ? 'true' : 'false');
				});

				mnav.querySelectorAll('[data-ix-mpanel]').forEach(function (panel) {
					panel.classList.toggle('is-active', panel.getAttribute('data-ix-mpanel') === key);
				});
			});
		});
	}

	/* Rotating hot-deal mini products ------------------------------------ */
	document.querySelectorAll('[data-rotate]').forEach(function (wrapper) {
		var items = Array.prototype.slice.call(wrapper.children);

		if (items.length < 2 || reduced) {
			return;
		}

		var index = 0;
		window.setInterval(function () {
			items[index].classList.remove('is-active');
			index = (index + 1) % items.length;
			items[index].classList.add('is-active');
		}, 4000);
	});

	/* Countdowns --------------------------------------------------------- */
	var pad = function (value) {
		return String(value).padStart(2, '0');
	};

	var tick = function (root) {
		var deadline = Date.parse(root.getAttribute('data-deadline'));
		if (isNaN(deadline)) {
			return;
		}

		var diff = Math.max(0, deadline - Date.now());
		var days = Math.floor(diff / 86400000);
		var hours = Math.floor((diff % 86400000) / 3600000);
		var minutes = Math.floor((diff % 3600000) / 60000);
		var seconds = Math.floor((diff % 60000) / 1000);
		var values = {
			days: pad(days),
			hours: pad(hours),
			minutes: pad(minutes),
			seconds: pad(seconds)
		};

		root.querySelectorAll('[data-unit]').forEach(function (node) {
			var key = node.getAttribute('data-unit');
			if (typeof values[key] !== 'undefined') {
				node.textContent = values[key];
			}
		});
	};

	var countdowns = Array.prototype.slice.call(document.querySelectorAll('[data-countdown]'));
	if (countdowns.length) {
		countdowns.forEach(tick);
		window.setInterval(function () {
			countdowns.forEach(tick);
		}, 1000);
	}

	/* Carousels ---------------------------------------------------------- */
	document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
		var track = carousel.querySelector('.ix-carousel-track');
		if (!track) {
			return;
		}

		var prev = document.createElement('button');
		var next = document.createElement('button');

		prev.type = 'button';
		next.type = 'button';
		prev.className = 'ix-carousel-arrow ix-carousel-arrow--prev';
		next.className = 'ix-carousel-arrow ix-carousel-arrow--next';
		prev.setAttribute('aria-label', 'Précédent');
		next.setAttribute('aria-label', 'Suivant');
		prev.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m11 18-6-6 6-6"/></svg>';
		next.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m13 6 6 6-6 6"/></svg>';

		carousel.appendChild(prev);
		carousel.appendChild(next);

		var step = function (direction) {
			var slide = track.querySelector('.ix-carousel-slide');
			var amount = slide ? slide.getBoundingClientRect().width + 20 : track.clientWidth;
			track.scrollBy({ left: direction * amount, behavior: reduced ? 'auto' : 'smooth' });
		};

		var sync = function () {
			var max = track.scrollWidth - track.clientWidth - 1;
			prev.hidden = track.scrollLeft <= 0;
			next.hidden = track.scrollLeft >= max;
			carousel.classList.toggle('is-static', track.scrollWidth <= track.clientWidth + 1);
		};

		prev.addEventListener('click', function () {
			step(-1);
		});
		next.addEventListener('click', function () {
			step(1);
		});
		track.addEventListener('scroll', sync, { passive: true });
		window.addEventListener('resize', sync);

		sync();
	});

	/* SEO collapsible text ----------------------------------------------- */
	document.querySelectorAll('[data-seo]').forEach(function (seo) {
		var toggle = seo.querySelector('[data-seo-toggle]');
		var label = seo.querySelector('[data-seo-label]');

		if (!toggle) {
			return;
		}

		toggle.addEventListener('click', function (event) {
			event.preventDefault();
			var open = !seo.classList.contains('is-open');

			seo.classList.toggle('is-open', open);
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');

			if (label) {
				label.textContent = open ? 'Lire moins' : 'Lire plus';
			}
		});
	});

	/* Brand carousel (same Swiper setup as the Electronics-3 demo) ------- */
	document.querySelectorAll('[data-brands-carousel]').forEach(function (viewport) {
		if (typeof Swiper === 'undefined') {
			return;
		}

		var wrap = viewport.parentElement;

		var brandSwiper = new Swiper(viewport, {
			slidesPerView: 7,
			slidesPerGroup: 7,
			spaceBetween: 0,
			speed: 600,
			grabCursor: true,
			watchSlidesProgress: true,
			watchOverflow: true,
			breakpoints: {
				0: { slidesPerView: 2, slidesPerGroup: 2 },
				769: { slidesPerView: 4, slidesPerGroup: 4 },
				1025: { slidesPerView: 7, slidesPerGroup: 7 }
			},
			navigation: {
				prevEl: wrap.querySelector('.ix-brands-arrow--prev'),
				nextEl: wrap.querySelector('.ix-brands-arrow--next'),
				disabledClass: 'is-disabled'
			},
			wrapperClass: 'ix-brands-track',
			slideClass: 'ix-brands-slide',
			slideActiveClass: 'is-active',
			slideVisibleClass: 'is-visible',
			slideNextClass: 'is-next',
			slidePrevClass: 'is-prev',
			slideFullyVisibleClass: 'is-full',
			containerModifierClass: 'ix-swiper-'
		});

		var brandLastWidth = window.innerWidth;

		window.addEventListener('resize', function () {
			if (window.innerWidth === brandLastWidth) {
				return;
			}

			brandLastWidth = window.innerWidth;
			brandSwiper.update();
		});
	});

	/* Cart badge ----------------------------------------------------------
	 * Full-page cache can serve a stale count, and the block cart updates the
	 * cart through the Store API without reloading. Keep the header badge in
	 * sync from the Store API instead of relying on the server-rendered value.
	 */
	var cartBadges = document.querySelectorAll('.ix-cart-count');

	if (cartBadges.length && window.fetch) {
		var cartTimer = null;

		var setCartCount = function (count) {
			cartBadges.forEach(function (badge) {
				badge.textContent = String(count);
			});
		};

		var syncCartCount = function () {
			var restUrl = window.ixData && window.ixData.cartRest;

			if (!restUrl) {
				return;
			}

			window.fetch(restUrl, { credentials: 'same-origin', headers: { Accept: 'application/json' } })
				.then(function (response) {
					return response.ok ? response.json() : null;
				})
				.then(function (cart) {
					if (!cart) {
						return;
					}

					var count = typeof cart.items_count === 'number'
						? cart.items_count
						: (cart.items || []).reduce(function (total, item) {
							return total + (item.quantity || 0);
						}, 0);

					setCartCount(count);
				})
				.catch(function () {});
		};

		var queueCartSync = function () {
			window.clearTimeout(cartTimer);
			cartTimer = window.setTimeout(syncCartCount, 250);
		};

		syncCartCount();

		window.addEventListener('pageshow', queueCartSync);

		['wc-blocks_added_to_cart', 'wc-blocks_removed_from_cart', 'wc-blocks_cart_updated', 'added_to_cart', 'removed_from_cart'].forEach(function (name) {
			document.body.addEventListener(name, queueCartSync);
		});

		if (window.jQuery) {
			window.jQuery(document.body).on('added_to_cart removed_from_cart wc_fragments_refreshed wc_fragments_loaded', queueCartSync);
		}
	}
})();

/* Shopping-cart drawer -------------------------------------------------- */
(function () {
	'use strict';

	var drawer = document.querySelector('[data-ix-cart-drawer]');

	if (!drawer) {
		return;
	}

	var overlay = document.querySelector('[data-ix-cart-overlay]');
	var closeBtn = drawer.querySelector('[data-ix-cart-close]');
	var openers = document.querySelectorAll('[data-ix-cart-open]');
	var lastFocus = null;
	var hideTimer = null;

	function openCart() {
		if (document.body.classList.contains('ix-cart-open')) {
			return;
		}

		window.clearTimeout(hideTimer);
		lastFocus = document.activeElement;

		if (overlay) {
			overlay.hidden = false;
		}

		drawer.setAttribute('aria-hidden', 'false');
		drawer.inert = false;
		document.body.classList.add('ix-cart-open');
		refreshCartFragments();

		window.requestAnimationFrame(function () {
			if (closeBtn) {
				closeBtn.focus();
			}
		});
	}

	function closeCart() {
		if (!document.body.classList.contains('ix-cart-open')) {
			return;
		}

		document.body.classList.remove('ix-cart-open');
		drawer.setAttribute('aria-hidden', 'true');
		drawer.inert = true;

		if (overlay) {
			hideTimer = window.setTimeout(function () {
				overlay.hidden = true;
			}, 320);
		}

		if (lastFocus && lastFocus.focus) {
			lastFocus.focus();
		}
	}

	drawer.inert = true;

	Array.prototype.forEach.call(openers, function (opener) {
		opener.addEventListener('click', function (event) {
			event.preventDefault();
			openCart();
		});
	});

	if (closeBtn) {
		closeBtn.addEventListener('click', closeCart);
	}

	if (overlay) {
		overlay.addEventListener('click', closeCart);
	}

	document.addEventListener('keydown', function (event) {
		if (!document.body.classList.contains('ix-cart-open')) {
			return;
		}

		if (event.key === 'Escape') {
			closeCart();
		}

		if (event.key !== 'Tab') {
			return;
		}

		var focusables = drawer.querySelectorAll('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])');

		if (!focusables.length) {
			return;
		}

		var first = focusables[0];
		var last = focusables[focusables.length - 1];

		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	});

	/* Woo fragments are the only reliable source after page caching. */
	function refreshCartFragments() {
		if (!window.jQuery) {
			return;
		}

		var refresh = function () {
			window.jQuery(document.body).trigger('wc_fragment_refresh');
		};

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', refresh, { once: true });
		} else {
			window.setTimeout(refresh, 0);
		}
	}

	/* Remember non-AJAX add-to-cart submissions across the POST redirect. */
	Array.prototype.forEach.call(document.querySelectorAll('form.cart .single_add_to_cart_button'), function (button) {
		button.addEventListener('click', function () {
			try {
				window.sessionStorage.setItem('ixOpenCart', '1');
			} catch (e) {}
		});
	});

	/* WooCommerce 11 no longer appends ?added-to-cart=ID after a POST. */
	function openAfterAdd() {
		var params = new URLSearchParams(window.location.search);
		var path = window.location.pathname;
		var onCartPages = /\/(panier|commande)\/?$/.test(path);
		var fromSession = false;

		try {
			fromSession = window.sessionStorage.getItem('ixOpenCart') === '1';
			window.sessionStorage.removeItem('ixOpenCart');
		} catch (e) {}

		var shouldOpen = !onCartPages && (fromSession || params.has('added-to-cart') || params.has('add-to-cart') || params.get('ix_cart') === 'open');

		if (!shouldOpen) {
			return;
		}

		openCart();
		params.delete('added-to-cart');
		params.delete('add-to-cart');
		params.delete('ix_cart');
		var query = params.toString();
		window.history.replaceState(null, '', path + (query ? '?' + query : '') + window.location.hash);
	}

	openAfterAdd();

	document.body.addEventListener('added_to_cart', openCart);

	if (window.jQuery) {
		window.jQuery(document.body).on('added_to_cart', openCart);
	}

	/* Inerboard promo video: inline playback first, Plein écran opens the
	   edge-to-edge viewer; Quitter returns to the same inline position. */
	(function setupInerboardPromoVideo() {
		var panel = document.querySelector('[data-ix-video-panel]');
		var lightbox = document.querySelector('[data-ix-video-lightbox]');
		if (!panel || !lightbox) {
			return;
		}

		var play = panel.querySelector('[data-ix-video-play]');
		var cover = panel.querySelector('[data-ix-video-cover]');
		var actions = panel.querySelector('[data-ix-video-actions]');
		var video = panel.querySelector('[data-ix-video]');
		var embed = panel.querySelector('[data-ix-video-embed]');
		var inlineClose = panel.querySelector('[data-ix-video-close]');
		var inlineFull = panel.querySelector('[data-ix-video-fullscreen]');
		var bigVideo = lightbox.querySelector('[data-ix-lightbox-video]');
		var bigEmbed = lightbox.querySelector('[data-ix-lightbox-embed]');
		var backButtons = lightbox.querySelectorAll('[data-ix-lightbox-back]');
		var bigClose = lightbox.querySelector('[data-ix-lightbox-close]');
		if (!play || !cover || !actions || !inlineClose || !inlineFull || !bigClose || (!video && !embed) || (!bigVideo && !bigEmbed)) {
			return;
		}

		function playInline() {
			if (video) {
				var started = video.play();
				if (started && started.catch) {
					started.catch(function () {});
				}
			} else if (embed) {
				embed.src = embed.getAttribute('data-src');
			}
		}

		function stopInline(reset) {
			if (video) {
				video.pause();
				if (reset) {
					try {
						video.currentTime = 0;
					} catch (e) {}
				}
			}
			if (embed) {
				embed.src = 'about:blank';
			}
		}

		function showInline() {
			panel.classList.add('is-playing');
			cover.hidden = true;
			actions.hidden = false;
			playInline();
			window.requestAnimationFrame(function () {
				inlineClose.focus();
			});
		}

		function showCover() {
			panel.classList.remove('is-playing');
			actions.hidden = true;
			cover.hidden = false;
			stopInline(true);
			play.focus();
		}

		function hideFullview(resumeInline) {
			if (lightbox.hidden) {
				return;
			}
			var position = bigVideo ? bigVideo.currentTime : 0;

			if (bigVideo) {
				bigVideo.pause();
			}
			if (bigEmbed) {
				bigEmbed.src = 'about:blank';
			}

			lightbox.hidden = true;
			document.body.classList.remove('ix-video-open');

			if (resumeInline) {
				if (video) {
					try {
						video.currentTime = position;
					} catch (e) {}
					playInline();
				} else if (embed) {
					playInline();
				}
				inlineFull.focus();
			}
		}

		function openFullview() {
			if (!lightbox.hidden) {
				return;
			}
			var position = video ? video.currentTime : 0;
			stopInline(false);

			lightbox.hidden = false;
			document.body.classList.add('ix-video-open');

			if (bigVideo) {
				function syncBigPosition() {
					try {
						bigVideo.currentTime = position;
					} catch (e) {}
				}
				if (bigVideo.readyState >= 1) {
					syncBigPosition();
				} else {
					bigVideo.addEventListener('loadedmetadata', syncBigPosition, { once: true });
				}

				/* preload="none": play() is what starts the media loading. */
				var startedBig = bigVideo.play();
				if (startedBig && startedBig.catch) {
					startedBig.catch(function () {});
				}
			} else if (bigEmbed) {
				bigEmbed.src = bigEmbed.getAttribute('data-src');
			}

			window.requestAnimationFrame(function () {
				if (backButtons.length) {
					backButtons[backButtons.length - 1].focus();
				}
			});
		}

		play.addEventListener('click', showInline);
		inlineClose.addEventListener('click', showCover);
		inlineFull.addEventListener('click', openFullview);

		Array.prototype.forEach.call(backButtons, function (button) {
			button.addEventListener('click', function () {
				hideFullview(true);
			});
		});

		bigClose.addEventListener('click', function () {
			hideFullview(false);
			showCover();
		});

		document.addEventListener('keydown', function (event) {
			if (event.key !== 'Escape') {
				return;
			}
			if (!lightbox.hidden) {
				hideFullview(true);
				return;
			}
			if (panel.classList.contains('is-playing')) {
				showCover();
			}
		});
	})();
})();

/**
 * Inerboard — homepage "Comparer" reveal.
 *
 * Each card is clipped until it enters the viewport. The observer watches
 * the card, not the clipped media (Chrome reports zero intersection for an
 * element clipped to nothing). Reduced motion or no IntersectionObserver
 * shows every card immediately; without JavaScript the cards are never
 * hidden (see home.css).
 */
(function () {
	'use strict';

	var sections = Array.prototype.slice.call(
		document.querySelectorAll('[data-ix-compare]')
	);

	if (!sections.length) {
		return;
	}

	var cards = [];

	sections.forEach(function (section) {
		cards = cards.concat(
			Array.prototype.slice.call(
				section.querySelectorAll('.ix-compare-card')
			)
		);
	});

	if (!cards.length) {
		return;
	}

	function showAll() {
		cards.forEach(function (card) {
			card.classList.add('is-visible');
		});
	}

	var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	if (reduce || !('IntersectionObserver' in window)) {
		showAll();
		return;
	}

	var observer = new IntersectionObserver(
		function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) {
					return;
				}

				entry.target.classList.add('is-visible');
				observer.unobserve(entry.target);
			});
		},
		{
			threshold: 0.12,
			rootMargin: '0px 0px -8% 0px'
		}
	);

	cards.forEach(function (card) {
		observer.observe(card);
	});
})();
