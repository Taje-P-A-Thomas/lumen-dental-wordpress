<?php
/**
 * The clinic: treatments, the dental team, live online booking that checks each dentist's days,
 * the length of each treatment and the bookings already made, a before and after slider,
 * the price list, reviews, a diary on the dashboard and clinic details for search engines.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Icons for treatments ---------- */

add_filter( 'cw_icon_paths', function ( $p ) {
	$p['implant'] = 'M8 3h8l-1 6H9zM9.5 9h5M10 12h4M10.5 15h3M11 18h2M12 18v3';
	$p['aligner'] = 'M3 10c0-3 4-5 9-5s9 2 9 5-2 7-4 7c-1.5 0-2-2-3-2h-4c-1 0-1.5 2-3 2-2 0-4-4-4-7zM7 9.5v3M12 9v3.5M17 9.5v3';
	$p['smile']   = 'M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18zM8 14s1.5 2.5 4 2.5 4-2.5 4-2.5M9 9h.01M15 9h.01';
	$p['bolt']    = 'M13 2 4 14h7l-1 8 9-12h-7z';
	$p['drop']    = 'M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z';
	$p['crown']   = 'M3 8l4 4 5-7 5 7 4-4-2 11H5zM5 19h14';
	$p['card']    = 'M3 5h18v14H3zM3 10h18M7 15h4';
	return $p;
} );

/* ---------- Treatments and the team ---------- */

add_action( 'init', function () {
	register_post_type( 'lum_service', array(
		'labels'        => array( 'name' => 'Treatments', 'singular_name' => 'Treatment', 'add_new_item' => 'Add a treatment', 'edit_item' => 'Edit treatment', 'all_items' => 'All treatments', 'menu_name' => 'Treatments', 'view_item' => 'View treatment' ),
		'public'        => true,
		'show_in_rest'  => true,
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'treatments', 'with_front' => false ),
		'menu_icon'     => 'dashicons-heart',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
	register_post_type( 'lum_dentist', array(
		'labels'        => array( 'name' => 'Team', 'singular_name' => 'Team member', 'add_new_item' => 'Add a team member', 'edit_item' => 'Edit team member', 'all_items' => 'The team', 'menu_name' => 'Team' ),
		'public'        => true,
		'show_in_rest'  => true,
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'team', 'with_front' => false ),
		'menu_icon'     => 'dashicons-groups',
		'menu_position' => 6,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
	register_taxonomy( 'lum_cat', 'lum_service', array(
		'labels'            => array( 'name' => 'Treatment groups', 'singular_name' => 'Treatment group', 'menu_name' => 'Groups' ),
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'treatment-group' ),
	) );
} );

/* Group links open the treatments page on that group. */
add_filter( 'term_link', function ( $url, $term ) {
	if ( 'lum_cat' === $term->taxonomy ) {
		return add_query_arg( 'group', $term->slug, home_url( '/treatments/' ) );
	}
	return $url;
}, 10, 2 );

function lum_icons() {
	return array( 'tooth' => 'Tooth', 'sparkle' => 'Sparkle', 'aligner' => 'Aligner', 'implant' => 'Implant', 'crown' => 'Crown', 'smile' => 'Smile', 'baby' => 'Child', 'bolt' => 'Urgent', 'drop' => 'Drop', 'shield' => 'Shield' );
}
function lum_week() {
	return array( 'mon' => 'Mon', 'tue' => 'Tue', 'wed' => 'Wed', 'thu' => 'Thu', 'fri' => 'Fri', 'sat' => 'Sat' );
}

cw_field_box( 'lum_service', 'Treatment details', array(
	'duration'   => array( 'label' => 'Appointment length (minutes)', 'type' => 'number', 'step' => 15, 'help' => 'Used for online booking. Times are offered every 30 minutes.' ),
	'price'      => array( 'label' => 'Price from', 'type' => 'number', 'step' => 1, 'help' => 'Leave empty to show "Free".' ),
	'price_note' => array( 'label' => 'Price note', 'type' => 'text', 'placeholder' => 'per tooth' ),
	'icon'       => array( 'label' => 'Icon', 'type' => 'select', 'options' => lum_icons() ),
	'featured'   => array( 'label' => 'Show on the home page', 'type' => 'toggle' ),
	'same_day'   => array( 'label' => 'Can be booked for today (urgent care)', 'type' => 'toggle' ),
	'steps'      => array( 'label' => 'What happens, one step per line: Title | text', 'type' => 'lines' ),
	'faqs'       => array( 'label' => 'Questions, one per line: Question | Answer', 'type' => 'lines' ),
) );

/* The team's box lists the treatments, so it is added once those exist. */
add_action( 'init', function () {
	$services = array();
	if ( is_admin() ) {
		foreach ( get_posts( array( 'post_type' => 'lum_service', 'numberposts' => 50, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $s ) {
			$services[ $s->post_name ] = $s->post_title;
		}
	}
	cw_field_box( 'lum_dentist', 'Team member details', array(
		'role'        => array( 'label' => 'Role', 'type' => 'text', 'placeholder' => 'Dentist' ),
		'credentials' => array( 'label' => 'Qualifications', 'type' => 'text', 'placeholder' => 'DDS, University of the West Indies' ),
		'languages'   => array( 'label' => 'Languages', 'type' => 'text', 'placeholder' => 'English, Spanish' ),
		'since'       => array( 'label' => 'At the studio since', 'type' => 'number' ),
		'days'        => array( 'label' => 'Days in the studio', 'type' => 'checkboxes', 'options' => lum_week() ),
		'services'    => array( 'label' => 'Treatments they offer (for online booking)', 'type' => 'checkboxes', 'options' => $services ),
	) );
}, 15 );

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
	return get_posts( array_merge( array( 'post_type' => 'lum_service', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ), $args ) );
}
function lum_team() {
	return get_posts( array( 'post_type' => 'lum_dentist', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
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
	return array_values( array_filter( lum_team(), function ( $d ) use ( $service ) {
		return lum_does( $d->ID, $service );
	} ) );
}
function lum_first_name( $dentist ) {
	$t = get_the_title( $dentist );
	return preg_match( '/^(Dr\.?\s+)?(\S+)/', $t, $m ) ? ( $m[1] ? 'Dr. ' . preg_replace( '/^\S+\s+/', '', $t ) : $m[2] ) : $t;
}

/* ---------- Online booking ---------- */

const LUM_STEP     = 30; // Minutes between start times.
const LUM_AHEAD    = 42; // Days ahead we take bookings.
const LUM_LEAD_MIN = 60; // Same-day bookings start at least this long from now.

function lum_min( $hhmm ) {
	list( $h, $m ) = array_map( 'intval', explode( ':', $hhmm ) );
	return $h * 60 + $m;
}
function lum_hhmm( $min ) {
	return sprintf( '%02d:%02d', intdiv( $min, 60 ), $min % 60 );
}
function lum_day_key( $date ) {
	return strtolower( gmdate( 'D', strtotime( $date . ' 12:00:00' ) ) );
}
function lum_now_min() {
	return (int) wp_date( 'G' ) * 60 + (int) wp_date( 'i' );
}
/** Lunch break on long days. */
function lum_lunch( $date ) {
	$h = cw_hours_for( lum_day_key( $date ) );
	return ( $h && lum_min( $h['close'] ) >= lum_min( '15:00' ) ) ? array( lum_min( '12:30' ), lum_min( '13:30' ) ) : null;
}

/** Why a date can't be booked for a treatment, or ''. */
function lum_date_problem( $date, $service ) {
	$today = cw_today();
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		return 'Please choose a day.';
	}
	$same_day = (bool) cw_meta( $service, 'same_day' );
	if ( $date < $today || ( $date === $today && ! $same_day ) ) {
		return $same_day ? 'Please choose today or a later day.' : 'Please choose a day from tomorrow onwards.';
	}
	if ( strtotime( $date . ' 12:00:00' ) > strtotime( $today . ' 12:00:00' ) + LUM_AHEAD * DAY_IN_SECONDS ) {
		return 'We take online bookings up to six weeks ahead. Call us for a later date.';
	}
	if ( ! cw_hours_for( lum_day_key( $date ) ) ) {
		return 'The studio is closed that day. Please choose another.';
	}
	return '';
}

/** Booked minutes per team member per day, for a range of days, read once per request. */
function lum_busy( $dentist, $date ) {
	static $cache = array();
	if ( ! isset( $cache[ $date ] ) ) {
		$cache[ $date ] = array();
		$ids            = get_posts( array(
			'post_type'   => 'lum_appt',
			'numberposts' => -1,
			'fields'      => 'ids',
			'post_status' => 'any',
			'meta_query'  => array( array( 'key' => '_cw_date', 'value' => $date ) ),
		) );
		foreach ( $ids as $a ) {
			if ( in_array( cw_entry( $a, 'status' ), array( 'cancelled', 'noshow' ), true ) ) {
				continue;
			}
			$start                              = lum_min( cw_entry( $a, 'time' ) );
			$cache[ $date ][ (int) cw_entry( $a, 'dentist' ) ][] = array( $start, $start + max( 15, (int) cw_entry( $a, 'length' ) ) );
		}
	}
	return isset( $cache[ $date ][ $dentist ] ) ? $cache[ $date ][ $dentist ] : array();
}
function lum_clear_busy_cache() {
	// Bookings made in this request are read fresh by the next one; nothing else to clear.
}

/**
 * Start times for a treatment on a day: time => array( label, free team member ids ).
 * $dentist 0 means anyone who offers the treatment and works that day.
 */
function lum_times( $service, $dentist, $date ) {
	$day   = lum_day_key( $date );
	$hours = cw_hours_for( $day );
	if ( ! $hours ) {
		return array();
	}
	$len    = lum_duration( $service );
	$people = $dentist ? array( get_post( $dentist ) ) : lum_dentists_for( $service );
	$people = array_values( array_filter( $people, function ( $p ) use ( $day, $service ) {
		return $p && in_array( $day, lum_days_of( $p->ID ), true ) && lum_does( $p->ID, $service );
	} ) );
	$open   = lum_min( $hours['open'] );
	$close  = lum_min( $hours['close'] );
	$lunch  = lum_lunch( $date );
	$after  = $date === cw_today() ? lum_now_min() + LUM_LEAD_MIN : -1;
	$out    = array();
	for ( $t = $open; $t + $len <= $close; $t += LUM_STEP ) {
		if ( $lunch && $t < $lunch[1] && $t + $len > $lunch[0] ) {
			continue;
		}
		if ( $t < $after ) {
			continue;
		}
		$free = array();
		foreach ( $people as $p ) {
			$clash = false;
			foreach ( lum_busy( $p->ID, $date ) as $b ) {
				if ( $t < $b[1] && $t + $len > $b[0] ) {
					$clash = true;
					break;
				}
			}
			if ( ! $clash ) {
				$free[] = $p->ID;
			}
		}
		if ( $people ) {
			$out[ lum_hhmm( $t ) ] = array( cw_time_label( lum_hhmm( $t ) ), $free );
		}
	}
	return $out;
}
function lum_free_count( $service, $dentist, $date ) {
	if ( lum_date_problem( $date, $service ) ) {
		return 0;
	}
	return count( array_filter( lum_times( $service, $dentist, $date ), function ( $t ) {
		return ! empty( $t[1] );
	} ) );
}
/** The first free time from a day onwards: array( date, time ) or null. */
function lum_next_free( $service, $dentist, $from = '' ) {
	$start = cw_meta( $service, 'same_day' ) ? cw_today() : gmdate( 'Y-m-d', strtotime( cw_today() . ' +1 day' ) );
	$from  = $from && $from > $start ? $from : $start;
	for ( $i = 0; $i <= LUM_AHEAD; $i++ ) {
		$date = gmdate( 'Y-m-d', strtotime( $from . ' +' . $i . ' day' ) );
		if ( lum_date_problem( $date, $service ) ) {
			continue;
		}
		foreach ( lum_times( $service, $dentist, $date ) as $time => $t ) {
			if ( $t[1] ) {
				return array( $date, $time );
			}
		}
	}
	return null;
}
function lum_when_label( $date, $time ) {
	$d     = strtotime( $date . ' 12:00:00' );
	$today = cw_today();
	if ( $date === $today ) {
		$day = 'Today';
	} elseif ( gmdate( 'Y-m-d', strtotime( $today . ' +1 day' ) ) === $date ) {
		$day = 'Tomorrow';
	} else {
		$day = wp_date( 'l j F', $d, new DateTimeZone( 'UTC' ) );
	}
	return $day . ( $time ? ', ' . cw_time_label( $time ) : '' );
}
function lum_valid_service( $id ) {
	$p = get_post( absint( $id ) );
	return $p && 'lum_service' === $p->post_type && 'publish' === $p->post_status ? $p : null;
}
function lum_valid_dentist( $id ) {
	$p = get_post( absint( $id ) );
	return $p && 'lum_dentist' === $p->post_type && 'publish' === $p->post_status ? $p : null;
}

add_action( 'rest_api_init', function () {
	$args = function ( WP_REST_Request $r ) {
		$service = lum_valid_service( $r->get_param( 'service' ) );
		$did     = (string) $r->get_param( 'dentist' );
		$dentist = $did && 'any' !== $did ? lum_valid_dentist( $did ) : null;
		if ( ! $service || ( $did && 'any' !== $did && ! $dentist ) ) {
			return new WP_Error( 'lum_bad', 'Choose a treatment first.', array( 'status' => 400 ) );
		}
		return array( $service->ID, $dentist ? $dentist->ID : 0 );
	};
	// Free and taken times on one day.
	register_rest_route( 'lum/v1', '/times', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) use ( $args ) {
			$a = $args( $r );
			if ( is_wp_error( $a ) ) {
				return $a;
			}
			list( $service, $dentist ) = $a;
			$date = (string) $r->get_param( 'date' );
			$note = lum_date_problem( $date, $service );
			$out  = array();
			if ( ! $note ) {
				foreach ( lum_times( $service, $dentist, $date ) as $time => $t ) {
					$out[] = array( 'time' => $time, 'label' => $t[0], 'free' => ! empty( $t[1] ), 'period' => lum_min( $time ) < 720 ? 'morning' : 'afternoon' );
				}
				if ( ! $out ) {
					$note = $dentist ? lum_first_name( $dentist ) . ' isn\'t in the studio that day.' : 'No one offers this treatment that day.';
				} elseif ( ! array_filter( wp_list_pluck( $out, 'free' ) ) ) {
					$note = 'That day is fully booked.';
				}
			}
			$next = $note ? lum_next_free( $service, $dentist, $date ) : null;
			return array(
				'date'  => $date,
				'label' => preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ? lum_when_label( $date, '' ) : '',
				'times' => $out,
				'note'  => $note,
				'next'  => $next ? array( 'date' => $next[0], 'time' => $next[1], 'label' => lum_when_label( $next[0], $next[1] ) ) : null,
			);
		},
	) );
	// How many free times each day has, for the day picker.
	register_rest_route( 'lum/v1', '/days', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) use ( $args ) {
			$a = $args( $r );
			if ( is_wp_error( $a ) ) {
				return $a;
			}
			list( $service, $dentist ) = $a;
			$first = cw_meta( $service, 'same_day' ) ? cw_today() : gmdate( 'Y-m-d', strtotime( cw_today() . ' +1 day' ) );
			$days  = array();
			for ( $i = 0; $i < 21; $i++ ) {
				$date   = gmdate( 'Y-m-d', strtotime( $first . ' +' . $i . ' day' ) );
				$t      = strtotime( $date . ' 12:00:00' );
				$days[] = array(
					'date'  => $date,
					'dow'   => gmdate( 'D', $t ),
					'day'   => gmdate( 'j', $t ),
					'month' => gmdate( 'M', $t ),
					'free'  => lum_free_count( $service, $dentist, $date ),
					'open'  => (bool) cw_hours_for( lum_day_key( $date ) ),
					'today' => cw_today() === $date,
				);
			}
			$next = lum_next_free( $service, $dentist );
			return array( 'days' => $days, 'next' => $next ? array( 'date' => $next[0], 'time' => $next[1], 'label' => lum_when_label( $next[0], $next[1] ) ) : null );
		},
	) );
	// The next free time, for the home page.
	register_rest_route( 'lum/v1', '/next', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) use ( $args ) {
			$a = $args( $r );
			if ( is_wp_error( $a ) ) {
				return $a;
			}
			$next = lum_next_free( $a[0], $a[1] );
			return array( 'next' => $next ? array( 'date' => $next[0], 'time' => $next[1], 'label' => lum_when_label( $next[0], $next[1] ) ) : null );
		},
	) );
} );

cw_register_form( 'appointment', array(
	'post_type' => 'lum_appt',
	'label'     => 'Appointments',
	'singular'  => 'Appointment',
	'icon'      => 'dashicons-calendar-alt',
	'statuses'  => array( 'new' => 'Booked', 'confirmed' => 'Confirmed', 'done' => 'Seen', 'noshow' => 'Did not come', 'cancelled' => 'Cancelled' ),
	'columns'   => array( 'treatment', 'with', 'date', 'time', 'phone' ),
	'fields'    => array(
		'service'   => array( 'label' => 'Treatment ID', 'type' => 'number', 'required' => true, 'error' => 'Please choose a treatment.' ),
		'treatment' => array( 'label' => 'Treatment', 'type' => 'computed' ),
		'dentist'   => array( 'label' => 'Team member ID', 'type' => 'text' ),
		'with'      => array( 'label' => 'With', 'type' => 'computed' ),
		'date'      => array( 'label' => 'Date', 'type' => 'date', 'required' => true, 'error' => 'Please choose a day.' ),
		'time'      => array( 'label' => 'Time', 'type' => 'text', 'required' => true, 'error' => 'Please choose a time.' ),
		'length'    => array( 'label' => 'Length (minutes)', 'type' => 'computed' ),
		'name'      => array( 'label' => 'Name', 'required' => true, 'error' => 'Please tell us your name.' ),
		'email'     => array( 'label' => 'Email', 'type' => 'email', 'required' => true, 'error' => 'We need an email to send your booking.' ),
		'phone'     => array( 'label' => 'Phone', 'required' => true, 'error' => 'Please add a phone number.' ),
		'patient'   => array( 'label' => 'Patient', 'type' => 'select', 'required' => true, 'options' => array( 'new' => 'New patient', 'returning' => 'Been before' ), 'error' => 'Have you been to the studio before?' ),
		'paying'    => array( 'label' => 'Paying with', 'type' => 'select', 'options' => array( '' => '', 'self' => 'Paying myself', 'work' => 'Health plan through work', 'own' => 'My own health plan', 'unsure' => 'Not sure yet' ) ),
		'reminder'  => array( 'label' => 'WhatsApp reminder', 'type' => 'checkbox' ),
		'notes'     => array( 'label' => 'Notes', 'type' => 'textarea' ),
	),
	'validate'  => function ( $d ) {
		$service = lum_valid_service( $d['service'] );
		if ( ! $service ) {
			return new WP_Error( 'lum_service', 'Please choose a treatment.', array( 'fields' => array( 'service' => 'Please choose a treatment.' ) ) );
		}
		$want = (string) $d['dentist'];
		$who  = $want && 'any' !== $want ? lum_valid_dentist( $want ) : null;
		if ( $want && 'any' !== $want && ( ! $who || ! lum_does( $who->ID, $service->ID ) ) ) {
			return new WP_Error( 'lum_dentist', 'Please choose someone who offers this treatment.', array( 'fields' => array( 'dentist' => 'Please choose someone who offers this treatment.' ) ) );
		}
		$problem = lum_date_problem( $d['date'], $service->ID );
		if ( $problem ) {
			return new WP_Error( 'lum_date', $problem, array( 'fields' => array( 'date' => $problem ) ) );
		}
		$times = lum_times( $service->ID, $who ? $who->ID : 0, $d['date'] );
		if ( ! isset( $times[ $d['time'] ] ) ) {
			return new WP_Error( 'lum_time', 'Please choose one of the times shown.', array( 'fields' => array( 'time' => 'Please choose one of the times shown.' ) ) );
		}
		if ( ! $times[ $d['time'] ][1] ) {
			return new WP_Error( 'lum_taken', 'Someone has just booked that time. Please choose another.', array( 'fields' => array( 'time' => 'Just booked by someone else. Please choose another time.' ) ) );
		}
		$dentist        = $who ? $who->ID : (int) $times[ $d['time'] ][1][0];
		$d['service']   = $service->ID;
		$d['treatment'] = $service->post_title;
		$d['dentist']   = $dentist;
		$d['with']      = get_the_title( $dentist );
		$d['length']    = lum_duration( $service->ID );
		$d['_when']     = wp_date( 'l j F', strtotime( $d['date'] . ' 12:00:00' ), new DateTimeZone( 'UTC' ) ) . ' at ' . cw_time_label( $d['time'] );
		$d['_summary']  = 'Treatment: ' . $d['treatment'] . ' (' . lum_length_label( $d['length'] ) . ")\nWith: " . $d['with'] . "\nWhen: " . $d['_when'];
		return $d;
	},
	'title'     => function ( $d ) {
		return $d['date'] . ' ' . $d['time'] . ' · ' . $d['treatment'] . ' · ' . $d['name'];
	},
	'confirm'   => function ( $d ) {
		$first = 'new' === $d['patient'] ? "\n\nAs it's your first visit, please arrive ten minutes early so we can take your details. Bring any recent X-rays and a list of medicines you take." : '';
		return "Hi {$d['name']},\n\nYou're booked in for {$d['treatment']} with {$d['with']} on {$d['_when']}. It takes about " . lum_length_label( $d['length'] ) . '.' . $first . "\n\nNeed to change it? Reply to this email or call us on " . cw_biz( 'phone' ) . ".\n\n" . cw_biz( 'name' ) . "\n" . cw_biz( 'address' ) . ', ' . cw_biz( 'city' );
	},
	'success'   => function ( $d ) {
		return 'You\'re booked in, ' . strtok( $d['name'], ' ' ) . '. ' . $d['treatment'] . ' with ' . $d['with'] . ' on ' . $d['_when'] . '. We\'ve emailed the details to ' . $d['email'] . '.';
	},
) );

/** The booking steps: treatment, who, when, your details. */
function lum_booking_html() {
	$services = lum_services();
	$team     = lum_team();
	if ( ! $services ) {
		return '';
	}
	$want_s = isset( $_GET['treatment'] ) ? sanitize_title( wp_unslash( $_GET['treatment'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$want_d = isset( $_GET['with'] ) ? sanitize_title( wp_unslash( $_GET['with'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	$groups = array();
	foreach ( $services as $s ) {
		$names            = cw_term_names( $s->ID, 'lum_cat' );
		$cat              = $names ? $names[0] : '';
		$groups[ $cat ][] = $s;
	}
	$html  = '<div class="lum-book" data-lum-book data-want-service="' . esc_attr( $want_s ) . '" data-want-dentist="' . esc_attr( $want_d ) . '" data-place="' . esc_attr( cw_biz( 'name' ) . ', ' . cw_biz( 'address' ) . ', ' . cw_biz( 'city' ) ) . '">';
	$html .= '<ol class="lum-book__steps" aria-label="Booking steps">';
	foreach ( array( 'Treatment', 'Who', 'Day and time', 'Your details' ) as $i => $label ) {
		$html .= '<li data-lum-stepper="' . ( $i + 1 ) . '"' . ( 0 === $i ? ' class="is-on" aria-current="step"' : '' ) . '><span>' . ( $i + 1 ) . '</span>' . esc_html( $label ) . '</li>';
	}
	$html .= '</ol><div class="lum-book__grid"><form class="cw-form lum-book__form" data-cw-form="appointment" novalidate>';

	// 1 Treatment.
	$html .= '<section class="lum-step is-on" data-lum-step="1" aria-labelledby="lum-s1"><h2 id="lum-s1" class="lum-step__title">What would you like to book?</h2>';
	$html .= '<div class="cw-f" data-field="service"><span class="cw-f__error" role="alert"></span>';
	foreach ( $groups as $cat => $items ) {
		$html .= '<fieldset class="lum-choices"><legend>' . esc_html( $cat ? $cat : 'Treatments' ) . '</legend>';
		foreach ( $items as $s ) {
			$html .= '<label class="lum-choice"><input type="radio" name="service" value="' . (int) $s->ID . '" data-slug="' . esc_attr( $s->post_name ) . '" data-title="' . esc_attr( $s->post_title ) . '" data-length="' . esc_attr( lum_length_label( lum_duration( $s->ID ) ) ) . '" data-minutes="' . (int) lum_duration( $s->ID ) . '" data-price="' . esc_attr( lum_price_label( $s->ID ) ) . '" data-same-day="' . ( cw_meta( $s->ID, 'same_day' ) ? '1' : '' ) . '">';
			$html .= '<span class="lum-choice__icon">' . lum_icon_for( $s->ID, 22 ) . '</span><span class="lum-choice__body"><strong>' . esc_html( $s->post_title ) . '</strong><small>' . esc_html( lum_length_label( lum_duration( $s->ID ) ) ) . ' · ' . esc_html( lum_price_label( $s->ID ) ) . ( cw_meta( $s->ID, 'same_day' ) ? ' · <em>Same day</em>' : '' ) . '</small></span><span class="lum-choice__tick" aria-hidden="true">' . cw_icon( 'check', 16 ) . '</span></label>';
		}
		$html .= '</fieldset>';
	}
	$html .= '</div><div class="lum-step__foot"><span></span><button type="button" class="cw-btn" data-lum-next>Continue' . cw_icon( 'arrow', 18 ) . '</button></div></section>';

	// 2 Who.
	$html .= '<section class="lum-step" data-lum-step="2" aria-labelledby="lum-s2" hidden><h2 id="lum-s2" class="lum-step__title">Who would you like to see?</h2>';
	$html .= '<div class="cw-f" data-field="dentist"><span class="cw-f__error" role="alert"></span><div class="lum-people">';
	$html .= '<label class="lum-person lum-person--any"><input type="radio" name="dentist" value="any" checked data-name="the first available"><span class="lum-person__img lum-person__img--any">' . cw_icon( 'users', 26 ) . '</span><span class="lum-person__body"><strong>First available</strong><small>The earliest time with anyone who offers it</small></span><span class="lum-choice__tick" aria-hidden="true">' . cw_icon( 'check', 16 ) . '</span></label>';
	$week = lum_week();
	foreach ( $team as $p ) {
		$does = array();
		foreach ( $services as $s ) {
			if ( lum_does( $p->ID, $s->ID ) ) {
				$does[] = $s->ID;
			}
		}
		$days  = array_map( function ( $d ) use ( $week ) {
			return isset( $week[ $d ] ) ? $week[ $d ] : '';
		}, lum_days_of( $p->ID ) );
		$html .= '<label class="lum-person" data-does="' . esc_attr( implode( ',', $does ) ) . '"><input type="radio" name="dentist" value="' . (int) $p->ID . '" data-slug="' . esc_attr( $p->post_name ) . '" data-name="' . esc_attr( $p->post_title ) . '">' . cw_post_image( $p->ID, 'thumbnail', array( 'class' => 'lum-person__img', 'alt' => '' ) ) . '<span class="lum-person__body"><strong>' . esc_html( $p->post_title ) . '</strong><small>' . esc_html( cw_meta( $p->ID, 'role' ) ) . ' · ' . esc_html( implode( ', ', array_filter( $days ) ) ) . '</small></span><span class="lum-choice__tick" aria-hidden="true">' . cw_icon( 'check', 16 ) . '</span></label>';
	}
	$html .= '</div></div><div class="lum-step__foot"><button type="button" class="lum-back" data-lum-prev>' . cw_icon( 'arrow', 16 ) . 'Back</button><button type="button" class="cw-btn" data-lum-next>See times' . cw_icon( 'arrow', 18 ) . '</button></div></section>';

	// 3 Day and time.
	$html .= '<section class="lum-step" data-lum-step="3" aria-labelledby="lum-s3" hidden><h2 id="lum-s3" class="lum-step__title">Pick a day and time</h2>';
	$html .= '<p class="lum-next-free" data-lum-next-free hidden></p>';
	$html .= '<div class="cw-f" data-field="date"><span class="cw-f__error" role="alert"></span><input type="hidden" name="date" data-lum-date><div class="lum-days" data-lum-days role="listbox" aria-label="Days"><div class="lum-days__loading">Finding free days…</div></div>';
	$html .= '<div class="lum-days__nav"><button type="button" data-lum-scroll="-1" aria-label="Earlier days">' . cw_icon( 'arrow', 16 ) . '</button><button type="button" data-lum-scroll="1" aria-label="Later days">' . cw_icon( 'arrow', 16 ) . '</button></div></div>';
	$html .= '<div class="cw-f" data-field="time"><span class="cw-f__error" role="alert"></span><div class="lum-times" data-lum-times aria-live="polite"></div></div>';
	$html .= '<div class="lum-step__foot"><button type="button" class="lum-back" data-lum-prev>' . cw_icon( 'arrow', 16 ) . 'Back</button><button type="button" class="cw-btn" data-lum-next>Continue' . cw_icon( 'arrow', 18 ) . '</button></div></section>';

	// 4 Details.
	$html .= '<section class="lum-step" data-lum-step="4" aria-labelledby="lum-s4" hidden><h2 id="lum-s4" class="lum-step__title">Your details</h2><div class="cw-form__grid">';
	$html .= cw_input( 'name', 'Full name', array( 'required' => true, 'autocomplete' => 'name', 'width' => 'full' ) );
	$html .= cw_input( 'email', 'Email', array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ) );
	$html .= cw_input( 'phone', 'Mobile', array( 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ) );
	$html .= '<div class="cw-f cw-f--full" data-field="patient"><span class="cw-f__label">Have you been to the studio before?</span><div class="lum-seg"><label><input type="radio" name="patient" value="new" checked><span>No, I\'m new</span></label><label><input type="radio" name="patient" value="returning"><span>Yes, I have</span></label></div><span class="cw-f__error" role="alert"></span></div>';
	$html .= cw_input( 'paying', 'How will you pay?', array( 'type' => 'select', 'width' => 'full', 'options' => array( '' => 'Choose one (optional)', 'self' => 'Paying myself', 'work' => 'Health plan through work', 'own' => 'My own health plan', 'unsure' => 'Not sure yet' ) ) );
	$html .= cw_input( 'notes', 'Anything we should know?', array( 'type' => 'textarea', 'width' => 'full', 'placeholder' => 'A tooth that hurts, nerves about the dentist, access needs…' ) );
	$html .= '<div class="cw-f cw-f--full"><label class="lum-check"><input type="checkbox" name="reminder" value="1" checked><span>Send me a WhatsApp reminder the day before</span></label></div>';
	$html .= '</div>' . cw_form_traps();
	$html .= '<p class="cw-form__status" role="status"></p><div class="lum-step__foot"><button type="button" class="lum-back" data-lum-prev>' . cw_icon( 'arrow', 16 ) . 'Back</button><button type="submit" class="cw-btn">Confirm booking</button></div></section>';
	$html .= '<noscript><p>Online booking needs JavaScript. Call us on ' . esc_html( cw_biz( 'phone' ) ) . ' and we\'ll book you in.</p></noscript></form>';

	// Summary.
	$html .= '<aside class="lum-summary" data-lum-summary aria-label="Your booking"><h3>Your booking</h3><dl>';
	$html .= '<div><dt>Treatment</dt><dd data-sum="service">Not chosen yet</dd></div><div><dt>With</dt><dd data-sum="dentist">First available</dd></div><div><dt>When</dt><dd data-sum="when">Not chosen yet</dd></div><div><dt>Length</dt><dd data-sum="length">–</dd></div><div><dt>Price</dt><dd data-sum="price">–</dd></div></dl>';
	$html .= '<p class="lum-summary__note">' . cw_icon( 'shield', 16 ) . 'Free to change or cancel up to 24 hours before.</p>';
	$html .= '<p class="lum-summary__call">Rather talk to us? <a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', cw_biz( 'phone' ) ) ) . '">' . esc_html( cw_biz( 'phone' ) ) . '</a></p></aside>';
	return $html . '</div></div>';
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

cw_block( 'booking', array(
	'title'       => 'Online booking',
	'description' => 'Four steps: treatment, who, day and time, details. Only free times are offered.',
	'icon'        => 'calendar',
	'align'       => array( 'wide' ),
	'render'      => function () {
		return lum_booking_html();
	},
) );

cw_block( 'next-free', array(
	'title'       => 'Next free appointment',
	'description' => 'A live card with the next free time for a treatment.',
	'icon'        => 'clock',
	'controls'    => array( 'treatment' => array( 'type' => 'text', 'label' => 'Treatment slug', 'default' => 'check-up-and-clean' ) ),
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
) );

cw_block( 'services', array(
	'title'    => 'Treatments',
	'icon'     => 'tooth',
	'align'    => array( 'wide' ),
	'controls' => array(
		'show'  => array( 'type' => 'select', 'label' => 'Show', 'default' => 'all', 'options' => array( 'all' => 'All, in groups with tabs', 'featured' => 'Home page picks' ) ),
		'limit' => array( 'type' => 'number', 'label' => 'How many (picks)', 'default' => 6 ),
	),
	'render'   => function ( $a ) {
		if ( 'featured' === $a['show'] ) {
			$items = lum_services( array( 'meta_key' => '_cw_featured', 'meta_value' => '1', 'numberposts' => max( 1, (int) $a['limit'] ) ) );
			return '<div class="lum-svcs lum-svcs--picks" style="--n:' . count( $items ) . '">' . implode( '', array_map( 'lum_service_card', $items ) ) . '</div>';
		}
		$cats = get_terms( array( 'taxonomy' => 'lum_cat', 'hide_empty' => true, 'orderby' => 'term_order' ) );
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
			$items = 'all' === $k ? lum_services() : lum_services( array( 'tax_query' => array( array( 'taxonomy' => 'lum_cat', 'field' => 'slug', 'terms' => $k ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			$html .= '<div class="lum-svcs" role="tabpanel" data-panel="' . esc_attr( $k ) . '"' . ( $k === $want ? '' : ' hidden' ) . '>' . implode( '', array_map( 'lum_service_card', $items ) ) . '</div>';
		}
		return $html . '</div>';
	},
) );

cw_block( 'service', array(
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
) );

cw_block( 'team', array(
	'title'  => 'The team',
	'icon'   => 'users',
	'align'  => array( 'wide' ),
	'render' => function () {
		return '<div class="lum-team">' . implode( '', array_map( 'lum_person_card', lum_team() ) ) . '</div>';
	},
) );

cw_block( 'member', array(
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
		$does = array_filter( lum_services(), function ( $s ) use ( $id ) {
			return lum_does( $id, $s->ID );
		} );
		if ( $does ) {
			$html .= '<h2 class="lum-h2">Book with ' . esc_html( lum_first_name( $id ) ) . '</h2><ul class="lum-pills">';
			foreach ( $does as $s ) {
				$html .= '<li><a href="' . esc_url( add_query_arg( array( 'treatment' => $s->post_name, 'with' => get_post_field( 'post_name', $id ) ), home_url( '/book/' ) ) ) . '">' . lum_icon_for( $s->ID, 16 ) . esc_html( $s->post_title ) . '</a></li>';
			}
			$html .= '</ul>';
		}
		return $html . '</div></div>';
	},
) );

cw_block( 'before-after', array(
	'title'       => 'Before and after slider',
	'description' => 'Drag to compare two pictures.',
	'icon'        => 'sparkle',
	'align'       => array( 'wide' ),
	'controls'    => array(
		'before'  => array( 'type' => 'text', 'label' => 'Before image key', 'default' => 'smile-before' ),
		'after'   => array( 'type' => 'text', 'label' => 'After image key', 'default' => 'smile-after' ),
		'caption' => array( 'type' => 'text', 'label' => 'Caption', 'default' => 'Whitening and two bonded edges, over three visits.' ),
	),
	'render'      => function ( $a ) {
		$b = cw_img_id( $a['before'] );
		$f = cw_img_id( $a['after'] );
		if ( ! $b || ! $f ) {
			return '';
		}
		$html  = '<figure class="lum-ba" data-lum-ba style="--pos:50%"><div class="lum-ba__stage">';
		$html .= wp_get_attachment_image( $f, 'large', false, array( 'class' => 'lum-ba__img', 'alt' => 'After treatment' ) );
		$html .= '<div class="lum-ba__before">' . wp_get_attachment_image( $b, 'large', false, array( 'class' => 'lum-ba__img', 'alt' => 'Before treatment' ) ) . '</div>';
		$html .= '<span class="lum-ba__tag lum-ba__tag--b">Before</span><span class="lum-ba__tag lum-ba__tag--a">After</span><span class="lum-ba__handle" aria-hidden="true"><span>' . cw_icon( 'arrow', 16 ) . cw_icon( 'arrow', 16 ) . '</span></span>';
		$html .= '<input class="lum-ba__range" type="range" min="0" max="100" value="50" aria-label="Slide to compare before and after" data-lum-ba-range></div>';
		return $html . ( $a['caption'] ? '<figcaption>' . esc_html( $a['caption'] ) . '</figcaption>' : '' ) . '</figure>';
	},
) );

cw_block( 'prices', array(
	'title'  => 'Price list',
	'icon'   => 'card',
	'align'  => array( 'wide' ),
	'render' => function () {
		$cats = get_terms( array( 'taxonomy' => 'lum_cat', 'hide_empty' => true ) );
		$html = '<div class="lum-prices">';
		foreach ( is_array( $cats ) ? $cats : array() as $c ) {
			$html .= '<section class="lum-prices__group"><h3>' . esc_html( $c->name ) . '</h3><ul>';
			foreach ( lum_services( array( 'tax_query' => array( array( 'taxonomy' => 'lum_cat', 'field' => 'term_id', 'terms' => $c->term_id ) ) ) ) as $s ) { // phpcs:ignore WordPress.DB.SlowDBQuery
				$html .= '<li><a href="' . esc_url( get_permalink( $s ) ) . '">' . esc_html( $s->post_title ) . '</a><span class="lum-prices__dots" aria-hidden="true"></span><span class="lum-prices__len">' . esc_html( lum_length_label( lum_duration( $s->ID ) ) ) . '</span><strong>' . esc_html( lum_price_label( $s->ID ) ) . '</strong></li>';
			}
			$html .= '</ul></section>';
		}
		return $html . '</div>';
	},
) );

/** Sample reviews for the concept site. */
function lum_reviews() {
	return array(
		array( 'I put off the dentist for six years. Nadine was so patient, explained every step, and I actually left smiling. Booking online took two minutes.', 'Kerry-Ann M.', 'Check-up and clean' ),
		array( 'Cracked a tooth on a Saturday morning and was seen the same day. Dr. Ramdial had me out of pain within the hour.', 'Devon T.', 'Urgent care' ),
		array( 'My aligners came out exactly like the preview Dr. Clarke showed me. The monthly check-ins never ran late.', 'Shanelle W.', 'Clear aligners' ),
		array( 'Both my children now ask when they can go back. The stickers help, but it\'s really the team.', 'Marsha G.', 'Children\'s dentistry' ),
	);
}
cw_block( 'reviews', array(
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
) );

/* ---------- The diary on the dashboard ---------- */

add_action( 'wp_dashboard_setup', function () {
	wp_add_dashboard_widget( 'lum_diary', 'Studio diary', function () {
		$days = array( cw_today(), gmdate( 'Y-m-d', strtotime( cw_today() . ' +1 day' ) ) );
		foreach ( $days as $date ) {
			$ids = get_posts( array( 'post_type' => 'lum_appt', 'numberposts' => -1, 'fields' => 'ids', 'meta_key' => '_cw_time', 'orderby' => 'meta_value', 'order' => 'ASC', 'meta_query' => array( array( 'key' => '_cw_date', 'value' => $date ) ) ) ); // phpcs:ignore WordPress.DB.SlowDBQuery
			echo '<h3 style="margin:1em 0 .4em">' . esc_html( lum_when_label( $date, '' ) ) . '</h3>';
			if ( ! $ids ) {
				echo '<p style="color:#666">No appointments.</p>';
				continue;
			}
			echo '<table class="widefat striped"><tbody>';
			foreach ( $ids as $a ) {
				$cancel = 'cancelled' === cw_entry( $a, 'status' );
				echo '<tr' . ( $cancel ? ' style="opacity:.5;text-decoration:line-through"' : '' ) . '><td><strong>' . esc_html( cw_time_label( cw_entry( $a, 'time' ) ) ) . '</strong></td><td><a href="' . esc_url( get_edit_post_link( $a ) ) . '">' . esc_html( cw_entry( $a, 'name' ) ) . '</a><br><small>' . esc_html( cw_entry( $a, 'treatment' ) ) . '</small></td><td>' . esc_html( cw_entry( $a, 'with' ) ) . '</td></tr>';
			}
			echo '</tbody></table>';
		}
	} );
} );

/* ---------- Search engines ---------- */

add_filter( 'cw_og_image', function () {
	return cw_img( 'hero', 'large' );
} );

add_filter( 'cw_schema', function ( $graph ) {
	$biz               = cw_schema_business( 'Dentist' );
	$biz['priceRange'] = 'J$$';
	$biz['medicalSpecialty'] = 'Dentistry';
	$graph[]           = $biz;
	if ( is_singular( 'lum_service' ) ) {
		$id      = get_queried_object_id();
		$item    = array(
			'@type'       => 'Service',
			'name'        => get_the_title( $id ),
			'description' => get_the_excerpt( $id ),
			'serviceType' => get_the_title( $id ),
			'provider'    => array( '@id' => home_url( '/#business' ) ),
			'url'         => get_permalink( $id ),
		);
		$price = (float) cw_meta( $id, 'price', 0 );
		$item['offers'] = array( '@type' => 'Offer', 'price' => (string) $price, 'priceCurrency' => cw_biz( 'currency_code' ) );
		$graph[]        = $item;
		$faqs = lum_pairs( $id, 'faqs' );
		if ( $faqs ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => array_map( function ( $f ) {
					return array( '@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $f[1] ) );
				}, $faqs ),
			);
		}
	}
	if ( is_singular( 'lum_dentist' ) ) {
		$id      = get_queried_object_id();
		$graph[] = array(
			'@type'    => 'Person',
			'name'     => get_the_title( $id ),
			'jobTitle' => cw_meta( $id, 'role' ),
			'worksFor' => array( '@id' => home_url( '/#business' ) ),
			'image'    => get_the_post_thumbnail_url( $id, 'large' ),
			'url'      => get_permalink( $id ),
		);
	}
	return $graph;
} );

add_action( 'init', function () {
	register_block_style( 'core/button', array( 'name' => 'coral', 'label' => 'Coral' ) );
	register_block_style( 'core/button', array( 'name' => 'outline-light', 'label' => 'Outline on dark' ) );
	register_block_pattern_category( 'lum-sections', array( 'label' => 'Lumen sections' ) );
	register_block_pattern_category( 'lum-pages', array( 'label' => 'Lumen pages' ) );
} );
