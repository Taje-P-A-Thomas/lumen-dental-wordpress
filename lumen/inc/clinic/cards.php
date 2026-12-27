<?php
/**
 * Cards and lists: the booking block, the next free time, treatments, the team,
 * before and after, prices and reviews.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Cards and lists ---------- */

function lum_service_card( $s, $tag = 'h3' ) {
	$html  = '<article class="lum-svc"><span class="lum-svc__icon">' . lum_icon_for( $s->ID, 26 ) . '</span>';
	$html .= '<' . $tag . ' class="lum-svc__title"><a href="' . esc_url( get_permalink( $s ) ) . '">' . esc_html( $s->post_title ) . '</a></' . $tag . '>';
	$html .= '<p class="lum-svc__text">' . esc_html( get_the_excerpt( $s ) ) . '</p>';
	$html .= '<p class="lum-svc__meta"><span>' . cw_icon( 'clock', 15 ) . esc_html( lum_length_label( lum_duration( $s->ID ) ) ) . '</span><span>' . esc_html( lum_price_label( $s->ID ) ) . '</span></p>';
	return $html . '<span class="lum-svc__go" aria-hidden="true">' . cw_icon( 'arrow', 18 ) . '</span></article>';
}

function lum_person_card( $p ) {
	$week  = lum_week();
	$days  = lum_days_of( $p->ID );
	$html  = '<article class="lum-member"><a class="lum-member__img" href="' . esc_url( get_permalink( $p ) ) . '" tabindex="-1" aria-hidden="true">' . cw_post_image( $p->ID, 'large', array( 'alt' => '' ) ) . '</a>';
	$html .= '<div class="lum-member__body"><h3 class="lum-member__name"><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( $p->post_title ) . '</a></h3>';
	$html .= '<p class="lum-member__role">' . esc_html( cw_meta( $p->ID, 'role' ) ) . '</p>';
	$html .= '<ul class="lum-days-chips" aria-label="Days in the studio">';
	foreach ( $week as $k => $l ) {
		$html .= '<li' . ( in_array( $k, $days, true ) ? ' class="is-in"' : '' ) . '>' . esc_html( substr( $l, 0, 2 ) ) . '</li>';
	}
	return $html . '</ul></div></article>';
}

cw_block(
	'booking',
	array(
		'title'       => 'Online booking',
		'description' => 'Four steps: treatment, who, day and time, details. Only free times are offered.',
		'icon'        => 'calendar',
		'align'       => array( 'wide' ),
		'render'      => function () {
			return lum_booking_html();
		},
	)
);

cw_block(
	'next-free',
	array(
		'title'       => 'Next free appointment',
		'description' => 'A live card with the next free time for a treatment.',
		'icon'        => 'clock',
		'controls'    => array(
			'treatment' => array(
				'type'    => 'text',
				'label'   => 'Treatment slug',
				'default' => 'check-up-and-clean',
			),
		),
		'render'      => function ( $a ) {
			$s = get_page_by_path( $a['treatment'] ? $a['treatment'] : 'check-up-and-clean', OBJECT, 'lum_service' );
			if ( ! $s ) {
				$all = lum_services( array( 'numberposts' => 1 ) );
				$s   = $all ? $all[0] : null;
			}
			if ( ! $s ) {
				return '';
			}
			$next = lum_next_free( $s->ID, 0 );
			$url  = add_query_arg( 'treatment', $s->post_name, home_url( '/book/' ) );
			return '<a class="lum-nextcard" href="' . esc_url( $url ) . '" data-lum-nextcard="' . (int) $s->ID . '"><span class="lum-nextcard__icon">' . cw_icon( 'calendar', 20 ) . '</span><span><small>Next free ' . esc_html( strtolower( $s->post_title ) ) . '</small><strong data-lum-nextcard-label>' . esc_html( $next ? lum_when_label( $next[0], $next[1] ) : 'Call us for a time' ) . '</strong></span>' . cw_icon( 'arrow', 18 ) . '</a>';
		},
	)
);

cw_block(
	'services',
	array(
		'title'    => 'Treatments',
		'icon'     => 'tooth',
		'align'    => array( 'wide' ),
		'controls' => array(
			'show'  => array(
				'type'    => 'select',
				'label'   => 'Show',
				'default' => 'all',
				'options' => array(
					'all'      => 'All, in groups with tabs',
					'featured' => 'Home page picks',
				),
			),
			'limit' => array(
				'type'    => 'number',
				'label'   => 'How many (picks)',
				'default' => 6,
			),
		),
		'render'   => function ( $a ) {
			if ( 'featured' === $a['show'] ) {
				$items = lum_services(
					array(
						'meta_key'    => '_cw_featured',
						'meta_value'  => '1',
						'numberposts' => max( 1, (int) $a['limit'] ),
					)
				);
				return '<div class="lum-svcs lum-svcs--picks" style="--n:' . count( $items ) . '">' . implode( '', array_map( 'lum_service_card', $items ) ) . '</div>';
			}
			$cats = get_terms(
				array(
					'taxonomy'   => 'lum_cat',
					'hide_empty' => true,
					'orderby'    => 'term_order',
				)
			);
			$want = isset( $_GET['group'] ) ? sanitize_title( wp_unslash( $_GET['group'] ) ) : 'all'; // phpcs:ignore WordPress.Security.NonceVerification
			$html = '<div class="lum-tabs" data-cw-tabs><div class="lum-tabs__list" role="tablist">';
			$tabs = array( 'all' => 'All treatments' );
			foreach ( is_array( $cats ) ? $cats : array() as $c ) {
				$tabs[ $c->slug ] = $c->name;
			}
			if ( ! isset( $tabs[ $want ] ) ) {
				$want = 'all';
			}
			foreach ( $tabs as $k => $l ) {
				$html .= '<button type="button" role="tab" data-tab="' . esc_attr( $k ) . '" class="' . ( $k === $want ? 'is-active' : '' ) . '" aria-selected="' . ( $k === $want ? 'true' : 'false' ) . '">' . esc_html( $l ) . '</button>';
			}
			$html .= '</div>';
			foreach ( $tabs as $k => $l ) {
				$items = 'all' === $k ? lum_services() : lum_services(
					array(
						'tax_query' => array(
							array(
								'taxonomy' => 'lum_cat',
								'field'    => 'slug',
								'terms'    => $k,
							),
						),
					)
				); // phpcs:ignore WordPress.DB.SlowDBQuery
				$html .= '<div class="lum-svcs" role="tabpanel" data-panel="' . esc_attr( $k ) . '"' . ( $k === $want ? '' : ' hidden' ) . '>' . implode( '', array_map( 'lum_service_card', $items ) ) . '</div>';
			}
			return $html . '</div>';
		},
	)
);

cw_block(
	'service',
	array(
		'title'   => 'Treatment page',
		'icon'    => 'tooth',
		'context' => true,
		'align'   => array( 'wide', 'full' ),
		'render'  => function ( $a, $c, $block ) {
			$id = cw_block_post_id( $block );
			if ( ! $id || 'lum_service' !== get_post_type( $id ) ) {
				return '<p>Open a treatment to see this block.</p>';
			}
			$book  = add_query_arg( 'treatment', get_post_field( 'post_name', $id ), home_url( '/book/' ) );
			$group = get_the_terms( $id, 'lum_cat' );
			$html  = '<div class="lum-tx">';
			$html .= '<header class="lum-tx__head"><div class="lum-tx__intro"><p class="eyebrow">' . ( $group && ! is_wp_error( $group ) ? '<a href="' . esc_url( get_term_link( $group[0] ) ) . '">' . esc_html( $group[0]->name ) . '</a>' : 'Treatment' ) . '</p>';
			$html .= '<h1 class="lum-tx__title">' . esc_html( get_the_title( $id ) ) . '</h1><p class="lum-tx__lede">' . esc_html( get_the_excerpt( $id ) ) . '</p>';
			$html .= '<ul class="lum-tx__facts"><li>' . cw_icon( 'clock', 18 ) . '<span><small>Appointment</small>' . esc_html( lum_length_label( lum_duration( $id ) ) ) . '</span></li><li>' . cw_icon( 'card', 18 ) . '<span><small>Price</small>' . esc_html( lum_price_label( $id ) ) . '</span></li>';
			if ( cw_meta( $id, 'same_day' ) ) {
				$html .= '<li>' . cw_icon( 'bolt', 18 ) . '<span><small>Urgent</small>Same-day times</span></li>';
			}
			$html .= '</ul><div class="lum-tx__cta"><a class="cw-btn" href="' . esc_url( $book ) . '">Book this treatment</a><a class="lum-link" href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', cw_biz( 'phone' ) ) ) . '">' . cw_icon( 'phone', 16 ) . esc_html( cw_biz( 'phone' ) ) . '</a></div></div>';
			$html .= '<div class="lum-tx__badge" aria-hidden="true"><span>' . lum_icon_for( $id, 92 ) . '</span></div></header>';
			$html .= '<div class="lum-tx__body"><div class="lum-tx__main"><div class="lum-prose">' . apply_filters( 'the_content', get_post_field( 'post_content', $id ) ) . '</div>'; // phpcs:ignore
			$steps = lum_pairs( $id, 'steps' );
			if ( $steps ) {
				$html .= '<h2 class="lum-h2">What happens</h2><ol class="lum-timeline">';
				foreach ( $steps as $i => $s ) {
					$html .= '<li><span class="lum-timeline__n">' . ( $i + 1 ) . '</span><div><h3>' . esc_html( $s[0] ) . '</h3><p>' . esc_html( $s[1] ) . '</p></div></li>';
				}
				$html .= '</ol>';
			}
			$faqs = lum_pairs( $id, 'faqs' );
			if ( $faqs ) {
				$html .= '<h2 class="lum-h2">Questions people ask</h2><div class="lum-faq">';
				foreach ( $faqs as $f ) {
					$html .= '<details><summary>' . esc_html( $f[0] ) . '</summary><p>' . esc_html( $f[1] ) . '</p></details>';
				}
				$html .= '</div>';
			}
			$html .= '</div><aside class="lum-tx__side">';
			$who = lum_dentists_for( $id );
			if ( $who ) {
				$html .= '<div class="lum-side-card"><h2>Who does it</h2><ul class="lum-who">';
				foreach ( $who as $p ) {
					$html .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . cw_post_image( $p->ID, 'thumbnail', array( 'alt' => '' ) ) . '<span><strong>' . esc_html( $p->post_title ) . '</strong><small>' . esc_html( cw_meta( $p->ID, 'role' ) ) . '</small></span></a></li>';
				}
				$html .= '</ul></div>';
			}
			$next   = lum_next_free( $id, 0 );
			$html  .= '<div class="lum-side-card lum-side-card--mint"><h2>Next free time</h2><p class="lum-side-next">' . esc_html( $next ? lum_when_label( $next[0], $next[1] ) : 'Call us and we\'ll find one' ) . '</p><a class="cw-btn" href="' . esc_url( $book ) . '">Choose a time</a></div>';
			return $html . '</aside></div></div>';
		},
	)
);

cw_block(
	'team',
	array(
		'title'  => 'The team',
		'icon'   => 'users',
		'align'  => array( 'wide' ),
		'render' => function () {
			return '<div class="lum-team">' . implode( '', array_map( 'lum_person_card', lum_team() ) ) . '</div>';
		},
	)
);

cw_block(
	'member',
	array(
		'title'   => 'Team member profile',
		'icon'    => 'users',
		'context' => true,
		'align'   => array( 'wide' ),
		'render'  => function ( $a, $c, $block ) {
			$id = cw_block_post_id( $block );
			if ( ! $id || 'lum_dentist' !== get_post_type( $id ) ) {
				return '<p>Open a team member to see this block.</p>';
			}
			$week  = lum_week();
			$days  = lum_days_of( $id );
			$html  = '<div class="lum-profile"><div class="lum-profile__img">' . cw_post_image( $id, 'large', array( 'alt' => get_the_title( $id ) ) ) . '</div><div class="lum-profile__body">';
			$html .= '<p class="eyebrow">' . esc_html( cw_meta( $id, 'role' ) ) . '</p><h1 class="lum-profile__name">' . esc_html( get_the_title( $id ) ) . '</h1>';
		$html .= '<p class="lum-profile__cred">' . esc_html( cw_meta( $id, 'credentials' ) ) . '</p><div class="lum-prose">' . apply_filters( 'the_content', get_post_field( 'post_content', $id ) ) . '</div>'; // phpcs:ignore
			$html .= '<dl class="lum-profile__facts"><div><dt>In the studio</dt><dd><ul class="lum-days-chips">';
			foreach ( $week as $k => $l ) {
				$html .= '<li' . ( in_array( $k, $days, true ) ? ' class="is-in"' : '' ) . '>' . esc_html( substr( $l, 0, 2 ) ) . '</li>';
			}
			$html .= '</ul></dd></div>';
			if ( cw_meta( $id, 'languages' ) ) {
				$html .= '<div><dt>Speaks</dt><dd>' . esc_html( cw_meta( $id, 'languages' ) ) . '</dd></div>';
			}
			if ( cw_meta( $id, 'since' ) ) {
				$html .= '<div><dt>With us since</dt><dd>' . esc_html( cw_meta( $id, 'since' ) ) . '</dd></div>';
			}
			$html .= '</dl>';
			$does = array_filter(
				lum_services(),
				function ( $s ) use ( $id ) {
					return lum_does( $id, $s->ID );
				}
			);
			if ( $does ) {
				$html .= '<h2 class="lum-h2">Book with ' . esc_html( lum_first_name( $id ) ) . '</h2><ul class="lum-pills">';
				foreach ( $does as $s ) {
					$html .= '<li><a href="' . esc_url(
						add_query_arg(
							array(
								'treatment' => $s->post_name,
								'with'      => get_post_field( 'post_name', $id ),
							),
							home_url( '/book/' )
						)
					) . '">' . lum_icon_for( $s->ID, 16 ) . esc_html( $s->post_title ) . '</a></li>';
				}
				$html .= '</ul>';
			}
			return $html . '</div></div>';
		},
	)
);

cw_block(
	'before-after',
	array(
		'title'       => 'Before and after slider',
		'description' => 'Drag to compare two pictures.',
		'icon'        => 'sparkle',
		'align'       => array( 'wide' ),
		'controls'    => array(
			'before'  => array(
				'type'    => 'text',
				'label'   => 'Before image key',
				'default' => 'smile-before',
			),
			'after'   => array(
				'type'    => 'text',
				'label'   => 'After image key',
				'default' => 'smile-after',
			),
			'caption' => array(
				'type'    => 'text',
				'label'   => 'Caption',
				'default' => 'Whitening and two bonded edges, over three visits.',
			),
		),
		'render'      => function ( $a ) {
			$b = cw_img_id( $a['before'] );
			$f = cw_img_id( $a['after'] );
			if ( ! $b || ! $f ) {
				return '';
			}
			$html  = '<figure class="lum-ba" data-lum-ba style="--pos:50%"><div class="lum-ba__stage">';
			$html .= wp_get_attachment_image(
				$f,
				'large',
				false,
				array(
					'class' => 'lum-ba__img',
					'alt'   => 'After treatment',
				)
			);
			$html .= '<div class="lum-ba__before">' . wp_get_attachment_image(
				$b,
				'large',
				false,
				array(
					'class' => 'lum-ba__img',
					'alt'   => 'Before treatment',
				)
			) . '</div>';
			$html .= '<span class="lum-ba__tag lum-ba__tag--b">Before</span><span class="lum-ba__tag lum-ba__tag--a">After</span><span class="lum-ba__handle" aria-hidden="true"><span>' . cw_icon( 'arrow', 16 ) . cw_icon( 'arrow', 16 ) . '</span></span>';
			$html .= '<input class="lum-ba__range" type="range" min="0" max="100" value="50" aria-label="Slide to compare before and after" data-lum-ba-range></div>';
			return $html . ( $a['caption'] ? '<figcaption>' . esc_html( $a['caption'] ) . '</figcaption>' : '' ) . '</figure>';
		},
	)
);

cw_block(
	'prices',
	array(
		'title'  => 'Price list',
		'icon'   => 'card',
		'align'  => array( 'wide' ),
		'render' => function () {
			$cats = get_terms(
				array(
					'taxonomy'   => 'lum_cat',
					'hide_empty' => true,
				)
			);
			$html = '<div class="lum-prices">';
			foreach ( is_array( $cats ) ? $cats : array() as $c ) {
				$html .= '<section class="lum-prices__group"><h3>' . esc_html( $c->name ) . '</h3><ul>';
				foreach ( lum_services(
					array(
						'tax_query' => array(
							array(
								'taxonomy' => 'lum_cat',
								'field'    => 'term_id',
								'terms'    => $c->term_id,
							),
						),
					)
				) as $s ) { // phpcs:ignore WordPress.DB.SlowDBQuery
					$html .= '<li><a href="' . esc_url( get_permalink( $s ) ) . '">' . esc_html( $s->post_title ) . '</a><span class="lum-prices__dots" aria-hidden="true"></span><span class="lum-prices__len">' . esc_html( lum_length_label( lum_duration( $s->ID ) ) ) . '</span><strong>' . esc_html( lum_price_label( $s->ID ) ) . '</strong></li>';
				}
				$html .= '</ul></section>';
			}
			return $html . '</div>';
		},
	)
);

/** Sample reviews for the concept site. */
function lum_reviews() {
	return array(
		array( 'I put off the dentist for six years. Nadine was so patient, explained every step, and I actually left smiling. Booking online took two minutes.', 'Kerry-Ann M.', 'Check-up and clean' ),
		array( 'Cracked a tooth on a Saturday morning and was seen the same day. Dr. Ramdial had me out of pain within the hour.', 'Devon T.', 'Urgent care' ),
		array( 'My aligners came out exactly like the preview Dr. Clarke showed me. The monthly check-ins never ran late.', 'Shanelle W.', 'Clear aligners' ),
		array( 'Both my children now ask when they can go back. The stickers help, but it\'s really the team.', 'Marsha G.', 'Children\'s dentistry' ),
	);
}
cw_block(
	'reviews',
	array(
		'title'  => 'Patient reviews',
		'icon'   => 'star',
		'align'  => array( 'wide' ),
		'render' => function () {
			$html = '<div class="lum-reviews">';
			foreach ( lum_reviews() as $r ) {
				$html .= '<figure class="lum-review"><div class="lum-review__stars" aria-label="5 out of 5">' . str_repeat( cw_icon( 'star', 16 ), 5 ) . '</div><blockquote><p>' . esc_html( $r[0] ) . '</p></blockquote><figcaption><strong>' . esc_html( $r[1] ) . '</strong><span>' . esc_html( $r[2] ) . '</span></figcaption></figure>';
			}
			return $html . '</div><p class="lum-reviews__note">Sample reviews written for this concept website.</p>';
		},
	)
);
