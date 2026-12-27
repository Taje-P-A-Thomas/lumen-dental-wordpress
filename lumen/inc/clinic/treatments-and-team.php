<?php
/**
 * Treatment icons, and the treatments and dental team content types with their fields.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Icons for treatments ---------- */

add_filter(
	'cw_icon_paths',
	function ( $p ) {
		$p['implant'] = 'M8 3h8l-1 6H9zM9.5 9h5M10 12h4M10.5 15h3M11 18h2M12 18v3';
		$p['aligner'] = 'M3 10c0-3 4-5 9-5s9 2 9 5-2 7-4 7c-1.5 0-2-2-3-2h-4c-1 0-1.5 2-3 2-2 0-4-4-4-7zM7 9.5v3M12 9v3.5M17 9.5v3';
		$p['smile']   = 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM8 14s1.5 2.5 4 2.5 4-2.5 4-2.5M9 9h.01M15 9h.01';
		$p['bolt']    = 'M13 2 4 14h7l-1 8 9-12h-7z';
		$p['drop']    = 'M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z';
		$p['crown']   = 'M3 8l4 4 5-7 5 7 4-4-2 11H5zM5 19h14';
		$p['card']    = 'M3 5h18v14H3zM3 10h18M7 15h4';
		return $p;
	}
);

/* ---------- Treatments and the team ---------- */

add_action(
	'init',
	function () {
		register_post_type(
			'lum_service',
			array(
				'labels'        => array(
					'name'          => 'Treatments',
					'singular_name' => 'Treatment',
					'add_new_item'  => 'Add a treatment',
					'edit_item'     => 'Edit treatment',
					'all_items'     => 'All treatments',
					'menu_name'     => 'Treatments',
					'view_item'     => 'View treatment',
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => false,
				'rewrite'       => array(
					'slug'       => 'treatments',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-heart',
				'menu_position' => 5,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			)
		);
		register_post_type(
			'lum_dentist',
			array(
				'labels'        => array(
					'name'          => 'Team',
					'singular_name' => 'Team member',
					'add_new_item'  => 'Add a team member',
					'edit_item'     => 'Edit team member',
					'all_items'     => 'The team',
					'menu_name'     => 'Team',
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => false,
				'rewrite'       => array(
					'slug'       => 'team',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-groups',
				'menu_position' => 6,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			)
		);
		register_taxonomy(
			'lum_cat',
			'lum_service',
			array(
				'labels'            => array(
					'name'          => 'Treatment groups',
					'singular_name' => 'Treatment group',
					'menu_name'     => 'Groups',
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'treatment-group' ),
			)
		);
	}
);

/* Group links open the treatments page on that group. */
add_filter(
	'term_link',
	function ( $url, $term ) {
		if ( 'lum_cat' === $term->taxonomy ) {
			return add_query_arg( 'group', $term->slug, home_url( '/treatments/' ) );
		}
		return $url;
	},
	10,
	2
);

function lum_icons() {
	return array(
		'tooth'   => 'Tooth',
		'sparkle' => 'Sparkle',
		'aligner' => 'Aligner',
		'implant' => 'Implant',
		'crown'   => 'Crown',
		'smile'   => 'Smile',
		'baby'    => 'Child',
		'bolt'    => 'Urgent',
		'drop'    => 'Drop',
		'shield'  => 'Shield',
	);
}
function lum_week() {
	return array(
		'mon' => 'Mon',
		'tue' => 'Tue',
		'wed' => 'Wed',
		'thu' => 'Thu',
		'fri' => 'Fri',
		'sat' => 'Sat',
	);
}

cw_field_box(
	'lum_service',
	'Treatment details',
	array(
		'duration'   => array(
			'label' => 'Appointment length (minutes)',
			'type'  => 'number',
			'step'  => 15,
			'help'  => 'Used for online booking. Times are offered every 30 minutes.',
		),
		'price'      => array(
			'label' => 'Price from',
			'type'  => 'number',
			'step'  => 1,
			'help'  => 'Leave empty to show "Free".',
		),
		'price_note' => array(
			'label'       => 'Price note',
			'type'        => 'text',
			'placeholder' => 'per tooth',
		),
		'icon'       => array(
			'label'   => 'Icon',
			'type'    => 'select',
			'options' => lum_icons(),
		),
		'featured'   => array(
			'label' => 'Show on the home page',
			'type'  => 'toggle',
		),
		'same_day'   => array(
			'label' => 'Can be booked for today (urgent care)',
			'type'  => 'toggle',
		),
		'steps'      => array(
			'label' => 'What happens, one step per line: Title | text',
			'type'  => 'lines',
		),
		'faqs'       => array(
			'label' => 'Questions, one per line: Question | Answer',
			'type'  => 'lines',
		),
	)
);

/* The team's box lists the treatments, so it is added once those exist. */
add_action(
	'init',
	function () {
		$services = array();
		if ( is_admin() ) {
			foreach ( get_posts(
				array(
					'post_type'   => 'lum_service',
					'numberposts' => 50,
					'orderby'     => 'menu_order title',
					'order'       => 'ASC',
				)
			) as $s ) {
				$services[ $s->post_name ] = $s->post_title;
			}
		}
		cw_field_box(
			'lum_dentist',
			'Team member details',
			array(
				'role'        => array(
					'label'       => 'Role',
					'type'        => 'text',
					'placeholder' => 'Dentist',
				),
				'credentials' => array(
					'label'       => 'Qualifications',
					'type'        => 'text',
					'placeholder' => 'DDS, University of the West Indies',
				),
				'languages'   => array(
					'label'       => 'Languages',
					'type'        => 'text',
					'placeholder' => 'English, Spanish',
				),
				'since'       => array(
					'label' => 'At the studio since',
					'type'  => 'number',
				),
				'days'        => array(
					'label'   => 'Days in the studio',
					'type'    => 'checkboxes',
					'options' => lum_week(),
				),
				'services'    => array(
					'label'   => 'Treatments they offer (for online booking)',
					'type'    => 'checkboxes',
					'options' => $services,
				),
			)
		);
	},
	15
);

function lum_duration( $id ) {
	return max( 15, (int) cw_meta( $id, 'duration', 30 ) );
}
function lum_length_label( $min ) {
	$h = intdiv( $min, 60 );
	$m = $min % 60;
	return trim( ( $h ? $h . ' hr ' : '' ) . ( $m ? $m . ' min' : '' ) );
}
function lum_price_label( $id ) {
	$p = (float) cw_meta( $id, 'price', 0 );
	if ( ! $p ) {
		return 'Free';
	}
	$note = cw_meta( $id, 'price_note' );
	return 'From ' . cw_money( $p, 0 ) . ( $note ? ' ' . $note : '' );
}
function lum_icon_for( $id, $size = 26 ) {
	$i = cw_meta( $id, 'icon', 'tooth' );
	return cw_icon( $i ? $i : 'tooth', $size );
}
/** "Title | text" lines as pairs. */
function lum_pairs( $id, $key ) {
	$out = array();
	foreach ( cw_lines( cw_meta( $id, $key ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( count( $parts ) === 2 && $parts[0] ) {
			$out[] = $parts;
		}
	}
	return $out;
}
function lum_services( $args = array() ) {
	return get_posts(
		array_merge(
			array(
				'post_type'   => 'lum_service',
				'numberposts' => -1,
				'orderby'     => 'menu_order title',
				'order'       => 'ASC',
			),
			$args
		)
	);
}
function lum_team() {
	return get_posts(
		array(
			'post_type'   => 'lum_dentist',
			'numberposts' => -1,
			'orderby'     => 'menu_order title',
			'order'       => 'ASC',
		)
	);
}
function lum_days_of( $dentist ) {
	return array_filter( explode( ',', (string) cw_meta( $dentist, 'days' ) ) );
}
function lum_does( $dentist, $service ) {
	$slug = get_post_field( 'post_name', $service );
	return in_array( $slug, array_filter( explode( ',', (string) cw_meta( $dentist, 'services' ) ) ), true );
}
/** The team members who offer a treatment, in team order. */
function lum_dentists_for( $service ) {
	return array_values(
		array_filter(
			lum_team(),
			function ( $d ) use ( $service ) {
				return lum_does( $d->ID, $service );
			}
		)
	);
}
function lum_first_name( $dentist ) {
	$t = get_the_title( $dentist );
	return preg_match( '/^(Dr\.?\s+)?(\S+)/', $t, $m ) ? ( $m[1] ? 'Dr. ' . preg_replace( '/^\S+\s+/', '', $t ) : $m[2] ) : $t;
}
