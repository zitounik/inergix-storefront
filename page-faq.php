<?php
/**
 * Template Name: FAQ
 * FAQ page for the INERGIX child theme.
 *
 * @package Inergix
 */

get_header();

$faq_groups = array(
	array(
		'id'    => 'commandes-devis',
		'title' => 'Commandes & devis',
		'items' => array(
			array(
				'q' => 'Comment obtenir un devis ?',
				'a' => "Ajoutez les produits qui vous intéressent au panier ou décrivez votre besoin via le formulaire de contact. Nous revenons vers vous sous 24 à 48 heures ouvrées avec une proposition détaillée, valable 30 jours.",
			),
			array(
				'q' => 'Puis-je commander pour mon entreprise ?',
				'a' => "Oui. Nous accompagnons les entreprises, administrations et associations, avec facturation au nom de la structure, bon de commande et possibilité de devis préalable.",
			),
			array(
				'q' => 'Comment suivre ma commande ?',
				'a' => "Un e-mail de confirmation est envoyé dès la validation de la commande. Pour un suivi, contactez-nous au +212 522 992 910 en indiquant votre numéro de commande.",
			),
		),
	),
	array(
		'id'    => 'livraison',
		'title' => 'Livraison',
		'items' => array(
			array(
				'q' => 'Comment se passe la livraison ?',
				'a' => "La livraison est confirmée par téléphone après validation de votre commande. Nous convenons ensemble du mode, du délai et des modalités selon votre ville et le volume du matériel.",
			),
			array(
				'q' => 'Livrez-vous partout au Maroc ?',
				'a' => "Oui, nous livrons dans l'ensemble du Royaume. Les modalités sont précisées lors de la confirmation téléphonique.",
			),
			array(
				'q' => "Proposez-vous l'installation ?",
				'a' => "Oui. L'installation et la mise en service sont proposées à Casablanca et dans les principales villes du Maroc, sur devis selon le matériel et le site.",
			),
		),
	),
	array(
		'id'    => 'paiement-garantie',
		'title' => 'Paiement & garantie',
		'items' => array(
			array(
				'q' => 'Quels moyens de paiement acceptez-vous ?',
				'a' => "Virement bancaire, carte bancaire et espèces. Pour les entreprises, le paiement sur facture est possible après validation du dossier.",
			),
			array(
				'q' => 'Les produits sont-ils garantis ?',
				'a' => "Oui, tous nos produits bénéficient de la garantie constructeur, généralement de 12 à 24 mois selon la référence. Nous assurons le suivi des retours et des réparations.",
			),
			array(
				'q' => 'Puis-je retourner un produit ?',
				'a' => "Contactez-nous dans les 48 heures suivant la réception. Le produit doit être non utilisé, dans son emballage d'origine et accompagné de ses accessoires.",
			),
		),
	),
	array(
		'id'    => 'support-services',
		'title' => 'Support & services',
		'items' => array(
			array(
				'q' => 'Proposez-vous des contrats de maintenance ?',
				'a' => "Oui : maintenance informatique, gestion externalisée de l'impression (MPS), supervision du parc et interventions sur site. Nous établissons un contrat adapté à votre organisation.",
			),
			array(
				'q' => 'Comment joindre le support ?',
				'a' => "Par téléphone au +212 522 992 910 ou par e-mail à contact@inergix.ma, du lundi au vendredi. Précisez votre numéro de commande et décrivez le problème rencontré.",
			),
			array(
				'q' => 'Mes données sont-elles protégées ?',
				'a' => "Oui. Les informations transmises servent uniquement à traiter votre demande, conformément à notre politique de confidentialité.",
			),
		),
	),
);

$contact_url = ix_page_url( 'contact', home_url( '/contact/' ) );
?>
<main id="primary" class="ix-main ix-faq-main">
	<section class="ix-faq-hero">
		<div class="ix-container">
			<p class="ix-faq-eyebrow">FAQ</p>
			<h1 class="ix-faq-title">Questions fréquentes</h1>
			<p class="ix-faq-lead">Commandes, devis, paiement, garantie : retrouvez les réponses aux questions que nos clients nous posent le plus souvent.</p>
		</div>
	</section>

	<div class="ix-container ix-faq-body">
		<div class="ix-faq-grid">
			<aside class="ix-faq-aside">
				<nav class="ix-faq-nav" aria-label="Sommaire de la FAQ">
					<p class="ix-faq-nav-title">Sommaire</p>
					<?php foreach ( $faq_groups as $group ) : ?>
						<a href="#<?php echo esc_attr( $group['id'] ); ?>"><?php echo esc_html( $group['title'] ); ?></a>
					<?php endforeach; ?>
				</nav>

				<div class="ix-faq-help">
					<p class="ix-faq-help-title">Besoin d'un conseil ?</p>
					<p>Notre équipe vous répond du lundi au vendredi.</p>
					<a class="ix-btn ix-btn--primary" href="tel:+212522992910">+212 522 992 910</a>
					<a class="ix-faq-help-mail" href="mailto:contact@inergix.ma">contact@inergix.ma</a>
				</div>
			</aside>

			<div class="ix-faq-content">
				<?php foreach ( $faq_groups as $group ) : ?>
					<section class="ix-faq-group" id="<?php echo esc_attr( $group['id'] ); ?>">
						<h2><?php echo esc_html( $group['title'] ); ?></h2>
						<?php foreach ( $group['items'] as $item ) : ?>
							<details class="ix-faq-item">
								<summary>
									<span class="ix-faq-q"><?php echo esc_html( $item['q'] ); ?></span>
									<span class="ix-faq-toggle" aria-hidden="true"></span>
								</summary>
								<div class="ix-faq-a">
									<p><?php echo esc_html( $item['a'] ); ?></p>
								</div>
							</details>
						<?php endforeach; ?>
					</section>
				<?php endforeach; ?>
			</div>
		</div>

		<section class="ix-faq-cta">
			<h2>Vous ne trouvez pas votre réponse ?</h2>
			<p>Écrivez-nous ou appelez-nous : notre équipe revient vers vous sous 24 à 48 heures ouvrées.</p>
			<div class="ix-faq-cta-actions">
				<a class="ix-btn ix-btn--white" href="<?php echo esc_url( $contact_url ); ?>">Nous contacter</a>
				<a class="ix-btn ix-faq-cta-ghost" href="tel:+212522992910">Appeler le +212 522 992 910</a>
			</div>
		</section>
	</div>
</main>
<?php
$schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array(),
);
foreach ( $faq_groups as $group ) {
	foreach ( $group['items'] as $item ) {
		$schema['mainEntity'][] = array(
			'@type'          => 'Question',
			'name'           => $item['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $item['a'],
			),
		);
	}
}
?>
<script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ); ?></script>
<?php
get_footer();
