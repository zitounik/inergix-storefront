<?php
/**
 * Limited offers countdown band.
 *
 * @package Inergix
 */

$deadline = ix_deal_deadline();
?>
<section class="ix-countdown" aria-label="Offres limitées">
	<div class="ix-countdown-inner">
		<div class="ix-countdown-copy">
			<h2 class="ix-sec-title"><u>Offres</u> limitées&nbsp;!</h2>
			<p>Dépêchez-vous d’acheter ces produits à prix réduit.</p>
		</div>

		<div class="ix-countdown-timer" data-countdown data-deadline="<?php echo esc_attr( gmdate( 'Y-m-d\TH:i:s\Z', $deadline ) ); ?>" role="timer" aria-live="off">
			<span class="ix-timer-box">
				<span class="ix-timer-value" data-unit="days">49</span>
				<span class="ix-timer-label">Jours</span>
			</span>
			<span class="ix-timer-box">
				<span class="ix-timer-value" data-unit="hours">02</span>
				<span class="ix-timer-label">Heures</span>
			</span>
			<span class="ix-timer-box">
				<span class="ix-timer-value" data-unit="minutes">08</span>
				<span class="ix-timer-label">Min</span>
			</span>
			<span class="ix-timer-box">
				<span class="ix-timer-value" data-unit="seconds">51</span>
				<span class="ix-timer-label">Sec</span>
			</span>
		</div>
	</div>
</section>
