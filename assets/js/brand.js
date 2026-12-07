/**
 * Inerboard brand page — filter the screens by diagonal.
 *
 * Progressive enhancement: the filter bar is `hidden` in the markup and is
 * revealed here, so a browser without JavaScript simply shows the full range.
 */
(function () {
	'use strict';

	var pdfPending = document.querySelector('[data-ix-pdf-pending]');

	if (pdfPending) {
		pdfPending.addEventListener('click', function (event) {
			var note = document.getElementById('ix-brand-pdf-note');

			if (!note) {
				return;
			}

			event.preventDefault();
			note.hidden = false;
			pdfPending.setAttribute('aria-expanded', 'true');
			note.focus();
		});
	}

	var grid = document.querySelector('[data-brand-grid]');
	var bar = document.querySelector('[data-brand-filters]');
	var count = document.querySelector('[data-brand-count]');

	if (!grid) {
		return;
	}

	var cards = Array.prototype.slice.call(grid.querySelectorAll('[data-size]'));
	var chips = bar ? Array.prototype.slice.call(bar.querySelectorAll('[data-brand-size]')) : [];

	if (bar) {
		bar.hidden = false;
	}

	function label(total) {
		return total > 1 ? total + ' écrans' : total + ' écran';
	}

	function apply(size) {
		var shown = 0;

		cards.forEach(function (card) {
			var match = 'all' === size || card.getAttribute('data-size') === size;
			card.hidden = !match;
			if (match) {
				shown += 1;
			}
		});

		chips.forEach(function (chip) {
			var on = chip.getAttribute('data-brand-size') === size;
			chip.classList.toggle('is-active', on);
			chip.setAttribute('aria-pressed', on ? 'true' : 'false');
		});

		if (count) {
			count.textContent = label(shown);
		}
	}

	chips.forEach(function (chip) {
		chip.addEventListener('click', function () {
			apply(chip.getAttribute('data-brand-size'));
		});
	});

	apply('all');
})();
