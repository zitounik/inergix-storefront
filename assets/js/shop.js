/* ==========================================================================
   INERGIX – storefront interactions
   Quantity stepper, filter drawer, section scroll-spy, related carousel,
   gallery thumbnails and native sharing.
   ========================================================================== */
(function () {
	'use strict';

	/* Quantity stepper ---------------------------------------------------- */
	document.querySelectorAll('.ix-qty').forEach(function (qty) {
		var input = qty.querySelector('input.qty');
		if (!input) {
			return;
		}

		qty.querySelectorAll('.ix-qty-btn').forEach(function (btn) {
			btn.addEventListener('click', function () {
				var value = parseInt(input.value, 10);
				if (isNaN(value)) {
					value = 1;
				}

				var min = parseInt(input.getAttribute('min'), 10);
				var max = parseInt(input.getAttribute('max'), 10);

				if (isNaN(min)) {
					min = 1;
				}

				value += btn.classList.contains('ix-qty-plus') ? 1 : -1;

				if (value < min) {
					value = min;
				}

				if (!isNaN(max) && max > 0 && value > max) {
					value = max;
				}

				input.value = value;
				input.dispatchEvent(new Event('change', { bubbles: true }));
			});
		});
	});

	/* Filter drawer ------------------------------------------------------- */
	var drawer = document.getElementById('ix-shop-filters');
	var openBtn = document.querySelector('[data-ix-filters]');
	var overlay = document.querySelector('.ix-shop-overlay');
	var closeBtns = document.querySelectorAll('[data-ix-filters-close]');

	function openDrawer() {
		if (!drawer) {
			return;
		}
		drawer.classList.add('is-open');
		if (overlay) {
			overlay.hidden = false;
			overlay.classList.add('is-visible');
		}
		document.body.classList.add('ix-filters-open');
		if (openBtn) {
			openBtn.setAttribute('aria-expanded', 'true');
		}
	}

	function closeDrawer() {
		if (!drawer) {
			return;
		}
		drawer.classList.remove('is-open');
		if (overlay) {
			overlay.classList.remove('is-visible');
			overlay.hidden = true;
		}
		document.body.classList.remove('ix-filters-open');
		if (openBtn) {
			openBtn.setAttribute('aria-expanded', 'false');
		}
	}

	if (openBtn) {
		openBtn.addEventListener('click', function () {
			drawer && drawer.classList.contains('is-open') ? closeDrawer() : openDrawer();
		});
	}

	closeBtns.forEach(function (btn) {
		btn.addEventListener('click', closeDrawer);
	});

	document.addEventListener('keydown', function (event) {
		if (event.key === 'Escape') {
			closeDrawer();
		}
	});

	window.addEventListener('resize', function () {
		if (window.innerWidth > 1024) {
			closeDrawer();
		}
	});

	/* Product section navigation ------------------------------------------ */
	var pillLinks = Array.prototype.slice.call(document.querySelectorAll('.ix-pill-link'));
	if (pillLinks.length) {
		var targets = pillLinks
			.map(function (link) {
				var id = link.getAttribute('href');
				return id && id.charAt(0) === '#' ? document.getElementById(id.slice(1)) : null;
			})
			.filter(Boolean);

		var activeLink = function () {
			var current = targets[0] || null;

			targets.forEach(function (section) {
				if (section.getBoundingClientRect().top <= 170) {
					current = section;
				}
			});

			pillLinks.forEach(function (link) {
				var id = link.getAttribute('href');
				link.classList.toggle('is-active', !!current && id === '#' + current.id);
			});
		};

		var ticking = false;
		window.addEventListener('scroll', function () {
			if (ticking) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame(function () {
				activeLink();
				ticking = false;
			});
		}, { passive: true });

		activeLink();
	}

	/* Related products carousel ------------------------------------------- */
	var track = document.querySelector('[data-ix-related-track]');
	if (track) {
		var prev = document.querySelector('[data-ix-related="prev"]');
		var next = document.querySelector('[data-ix-related="next"]');
		var firstCard = track.querySelector('.ix-related-card');

		var step = function () {
			if (!firstCard) {
				return 245;
			}
			var style = window.getComputedStyle(track);
			var gap = parseFloat(style.columnGap || style.gap) || 20;
			return firstCard.getBoundingClientRect().width + gap;
		};

		var syncArrows = function () {
			var max = track.scrollWidth - track.clientWidth - 2;
			if (prev) {
				prev.disabled = track.scrollLeft <= 2;
			}
			if (next) {
				next.disabled = track.scrollLeft >= max;
			}
		};

		if (prev) {
			prev.addEventListener('click', function () {
				track.scrollBy({ left: -step() * 2, behavior: 'smooth' });
			});
		}

		if (next) {
			next.addEventListener('click', function () {
				track.scrollBy({ left: step() * 2, behavior: 'smooth' });
			});
		}

		track.addEventListener('scroll', syncArrows, { passive: true });
		window.addEventListener('resize', syncArrows);
		syncArrows();
	}

	/* Gallery: thumbnails + lightbox --------------------------------------- */
	var galleryMain = document.querySelector('.ix-gallery-main');
	if (galleryMain) {
		var mainImage = galleryMain.querySelector('.ix-gallery-img');
		var mainLink = galleryMain.querySelector('.ix-gallery-link');
		var strip = document.querySelector('.ix-gallery-thumbs');
		var thumbs = Array.prototype.slice.call(document.querySelectorAll('[data-ix-thumb]'));
		var activeIndex = 0;
		var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

		var setActive = function (index) {
			activeIndex = index;

			thumbs.forEach(function (item, i) {
				item.classList.toggle('is-active', i === index);
				if (i === index) {
					item.setAttribute('aria-current', 'true');
				} else {
					item.removeAttribute('aria-current');
				}
			});

			if (strip && thumbs[index] && strip.scrollTo) {
				var thumbRect = thumbs[index].getBoundingClientRect();
				var stripRect = strip.getBoundingClientRect();
				var left = strip.scrollLeft + (thumbRect.left - stripRect.left) - (stripRect.width - thumbRect.width) / 2;
				strip.scrollTo({
					left: Math.max(0, left),
					behavior: reduceMotion ? 'auto' : 'smooth'
				});
			}
		};

		thumbs.forEach(function (thumb, index) {
			thumb.addEventListener('click', function () {
				if (!mainImage) {
					return;
				}

				var large = thumb.getAttribute('data-large');
				var full = thumb.getAttribute('data-full');

				if (large) {
					// Keep the strict lazy loader from restoring the first photo:
					// the swap wins whether or not the observer already fired.
					mainImage.removeAttribute('srcset');
					mainImage.removeAttribute('sizes');
					mainImage.removeAttribute('data-ix-src');
					mainImage.removeAttribute('data-ix-srcset');
					mainImage.removeAttribute('data-ix-sizes');
					mainImage.setAttribute('src', large);
					mainImage.classList.add('ix-lazy-done');
				}

				if (full && mainLink) {
					mainLink.setAttribute('href', full);
				}

				setActive(index);
			});
		});

		/* Lightbox: built once, only when there is something to show. */
		var items = thumbs.map(function (thumb) {
			return {
				full: thumb.getAttribute('data-full'),
				alt: (mainImage && mainImage.getAttribute('alt')) || document.title
			};
		});

		if (!items.length && mainLink) {
			items = [{
				full: mainLink.getAttribute('href'),
				alt: (mainImage && mainImage.getAttribute('alt')) || document.title
			}];
		}

		items = items.filter(function (item) {
			return !!item.full;
		});

		if (items.length) {
			var svg = function (path) {
				return '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' + path + '</svg>';
			};

			var lightbox = document.createElement('div');
			lightbox.className = 'ix-lightbox';
			lightbox.setAttribute('role', 'dialog');
			lightbox.setAttribute('aria-modal', 'true');
			lightbox.setAttribute('aria-label', 'Galerie photos du produit');
			lightbox.innerHTML =
				'<button type="button" class="ix-lightbox-btn ix-lightbox-close" data-ix-lb-close aria-label="Fermer la galerie">' + svg('<path d="M6 6l12 12M18 6 6 18"/>') + '</button>' +
				'<button type="button" class="ix-lightbox-btn ix-lightbox-prev" data-ix-lb-prev aria-label="Photo précédente">' + svg('<path d="M19 12H5"/><path d="m11 18-6-6 6-6"/>') + '</button>' +
				'<figure class="ix-lightbox-figure"><img class="ix-lightbox-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" alt="" decoding="async" loading="lazy"></figure>' +
				'<button type="button" class="ix-lightbox-btn ix-lightbox-next" data-ix-lb-next aria-label="Photo suivante">' + svg('<path d="M5 12h14"/><path d="m13 6 6 6-6 6"/>') + '</button>' +
				'<p class="ix-lightbox-counter" aria-live="polite"></p>';
			document.body.appendChild(lightbox);

			var lbImage = lightbox.querySelector('.ix-lightbox-img');
			var lbCounter = lightbox.querySelector('.ix-lightbox-counter');
			var lbClose = lightbox.querySelector('[data-ix-lb-close]');
			var lbPrev = lightbox.querySelector('[data-ix-lb-prev]');
			var lbNext = lightbox.querySelector('[data-ix-lb-next]');
			var opener = null;
			var current = 0;
			var preloaded = {};

			var preload = function (index) {
				var item = items[(index + items.length) % items.length];
				if (!item || preloaded[item.full]) {
					return;
				}
				preloaded[item.full] = true;
				var img = new Image();
				img.src = item.full;
			};

			var render = function () {
				var item = items[current];
				lbImage.setAttribute('src', item.full);
				lbImage.setAttribute('alt', item.alt);
				lbCounter.textContent = (current + 1) + ' / ' + items.length;

				var single = items.length < 2;
				lightbox.classList.toggle('is-single', single);
				lbPrev.hidden = single;
				lbNext.hidden = single;

				if (!single) {
					preload(current + 1);
					preload(current - 1);
				}
			};

			var openLightbox = function (index, trigger) {
				current = index;
				opener = trigger || document.activeElement;
				render();
				lightbox.classList.add('is-open');
				document.body.classList.add('ix-lightbox-open');
				lbClose.focus();
			};

			var closeLightbox = function () {
				lightbox.classList.remove('is-open');
				document.body.classList.remove('ix-lightbox-open');
				if (opener && opener.focus) {
					opener.focus();
				}
			};

			var step = function (direction) {
				if (items.length < 2) {
					return;
				}
				current = (current + direction + items.length) % items.length;
				render();
			};

			if (mainLink) {
				mainLink.addEventListener('click', function (event) {
					if (event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
						return;
					}
					event.preventDefault();
					openLightbox(activeIndex, mainLink);
				});
			}

			lbClose.addEventListener('click', closeLightbox);
			lbPrev.addEventListener('click', function () { step(-1); });
			lbNext.addEventListener('click', function () { step(1); });

			lightbox.addEventListener('click', function (event) {
				if (event.target === lightbox || event.target.classList.contains('ix-lightbox-figure')) {
					closeLightbox();
				}
			});

			lightbox.addEventListener('keydown', function (event) {
				if (event.key === 'Escape') {
					event.preventDefault();
					closeLightbox();
					return;
				}
				if (event.key === 'ArrowLeft') {
					event.preventDefault();
					step(-1);
					return;
				}
				if (event.key === 'ArrowRight') {
					event.preventDefault();
					step(1);
					return;
				}
				if (event.key !== 'Tab') {
					return;
				}

				var focusable = lightbox.querySelectorAll('button:not([disabled]):not([hidden])');
				if (!focusable.length) {
					return;
				}
				var first = focusable[0];
				var last = focusable[focusable.length - 1];
				if (event.shiftKey && document.activeElement === first) {
					event.preventDefault();
					last.focus();
				} else if (!event.shiftKey && document.activeElement === last) {
					event.preventDefault();
					first.focus();
				}
			});

			var touchStartX = null;
			lightbox.addEventListener('touchstart', function (event) {
				if (event.touches.length === 1) {
					touchStartX = event.touches[0].clientX;
				}
			}, { passive: true });
			lightbox.addEventListener('touchend', function (event) {
				if (touchStartX === null || !event.changedTouches.length) {
					return;
				}
				var delta = event.changedTouches[0].clientX - touchStartX;
				touchStartX = null;
				if (Math.abs(delta) > 45) {
					step(delta < 0 ? 1 : -1);
				}
			}, { passive: true });
		}
	}

	/* Share --------------------------------------------------------------- */
	document.querySelectorAll('[data-ix-share]').forEach(function (button) {
		button.addEventListener('click', function () {
			var url = window.location.href;
			var title = button.getAttribute('data-title') || document.title;

			if (navigator.share) {
				navigator.share({ title: title, url: url }).catch(function () {});
				return;
			}

			if (navigator.clipboard && navigator.clipboard.writeText) {
				navigator.clipboard.writeText(url).then(function () {
					var label = button.lastChild;
					var previous = label && label.nodeType === 3 ? label.nodeValue : '';
					if (label && label.nodeType === 3) {
						label.nodeValue = ' Lien copié';
					}
					window.setTimeout(function () {
						if (label && label.nodeType === 3) {
							label.nodeValue = previous;
						}
					}, 2000);
				});
			}
		});
	});
})();
