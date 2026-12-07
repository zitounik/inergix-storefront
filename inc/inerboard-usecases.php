<?php
/**
 * Shared Inerboard use-case content.
 *
 * Used by the Inerboard brand page (teaser cards) and by the three child
 * use-case pages so the wording stays in one place.
 *
 * @package Inergix
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return the three Inerboard use cases.
 *
 * @return array
 */
function ix_inerboard_uses() {
	static $uses = null;

	if ( null === $uses ) {
		$uses = array(
			array(
				'id'        => 'enseignement',
				'icon'      => 'graduation',
				'title'     => 'Enseignement',
				'text'      => 'Cours interactifs, manuels numériques, annotations collectives et évaluations.',
				'image_id'  => 7854,
				'image_alt' => 'Écran interactif Inerboard utilisé pour l’enseignement',
				'detail'    => array(
					'L’écran Inerboard remplace le tableau et le projecteur par une surface unique : le cours est projeté, annoté et enrichi en direct. Les manuels numériques, schémas et exercices restent au même endroit, avec une lecture confortable en 4K.',
					'Les annotations collectives permettent de construire une réponse à plusieurs, de revenir sur une notion ou de conserver la trace du cours. Les évaluations peuvent être lancées dans le même environnement, sans multiplier les supports.',
				),
				'points'    => array(
					'Cours interactifs et supports numériques au même endroit',
					'Annotations collectives et travail au tableau',
					'Évaluations en séance',
					'Android intégré, module OPS Windows en option',
				),
				'cta'       => 'Demander une démonstration enseignement',
			),
			array(
				'id'        => 'entreprise',
				'icon'      => 'building',
				'title'     => 'Entreprise',
				'text'      => 'Réunions, visioconférence, revues de projet et tableaux de bord.',
				'image_id'  => 7860,
				'image_alt' => 'Écran interactif Inerboard utilisé pour les réunions d’entreprise',
				'detail'    => array(
					'En réunion, l’écran Inerboard centralise la visioconférence, les documents et les tableaux de bord. Les participants annotent le support, comparent les versions et valident les prochaines étapes sans changer d’outil.',
					'Pour les revues de projet, l’équipe garde le même espace de travail : indicateurs, commentaires et actions restent affichés pendant l’échange. Le partage d’écran sans fil simplifie les interventions depuis un ordinateur ou une tablette.',
				),
				'points'    => array(
					'Réunions et visioconférence sur grand écran',
					'Revues de projet et annotations partagées',
					'Tableaux de bord et indicateurs visibles par tous',
					'Partage d’écran sans fil',
				),
				'cta'       => 'Demander une démonstration entreprise',
			),
			array(
				'id'        => 'formation',
				'icon'      => 'presentation',
				'title'     => 'Formation',
				'text'      => 'Présentations animées, démonstrations logicielles et ateliers collaboratifs.',
				'image_id'  => 7858,
				'image_alt' => 'Écran interactif Inerboard utilisé pour la formation',
				'detail'    => array(
					'Pour une présentation animée ou une démonstration logicielle, l’écran Inerboard affiche le support, l’application et les annotations dans le même cadre. Le formateur peut montrer une procédure, la commenter en direct et laisser les apprenants reproduire les étapes.',
					'Les ateliers collaboratifs profitent d’un espace partagé où chacun peut contribuer, poser une question ou revenir sur un point. Les supports restent lisibles et la session peut se conclure par une synthèse commune.',
				),
				'points'    => array(
					'Présentations animées et démonstrations logicielles',
					'Annotations en direct sur les supports',
					'Ateliers collaboratifs et synthèse commune',
					'Android intégré, module OPS Windows en option',
				),
				'cta'       => 'Demander une démonstration formation',
			),
		);
	}

	return $uses;
}

/**
 * Return one use case by its slug.
 *
 * @param string $slug Use-case slug.
 * @return array|null
 */
function ix_inerboard_use( $slug ) {
	foreach ( ix_inerboard_uses() as $use ) {
		if ( $use['id'] === $slug ) {
			return $use;
		}
	}

	return null;
}

/**
 * Permalink of a use-case child page, with a safe fallback before creation.
 *
 * @param string $slug Use-case slug.
 * @return string
 */
function ix_inerboard_use_url( $slug ) {
	$page = get_page_by_path( 'inerboard/' . $slug, OBJECT, 'page' );

	if ( $page instanceof WP_Post ) {
		return get_permalink( $page );
	}

	return home_url( '/inerboard/' . $slug . '/' );
}
