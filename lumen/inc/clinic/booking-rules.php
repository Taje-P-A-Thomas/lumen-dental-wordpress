<?php
/**
 * Online booking rules: opening hours, lunch breaks, each dentist's days, treatment
 * lengths and the bookings already made, used to find the free times.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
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
		$ids            = get_posts(
			array(
				'post_type'   => 'lum_appt',
				'numberposts' => -1,
				'fields'      => 'ids',
				'post_status' => 'any',
				'meta_query'  => array(
					array(
						'key'   => '_cw_date',
						'value' => $date,
					),
				),
			)
		);
		foreach ( $ids as $a ) {
			if ( in_array( cw_entry( $a, 'status' ), array( 'cancelled', 'noshow' ), true ) ) {
				continue;
			}
			$start = lum_min( cw_entry( $a, 'time' ) );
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
	$people = array_values(
		array_filter(
			$people,
			function ( $p ) use ( $day, $service ) {
				return $p && in_array( $day, lum_days_of( $p->ID ), true ) && lum_does( $p->ID, $service );
			}
		)
	);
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
	return count(
		array_filter(
			lum_times( $service, $dentist, $date ),
			function ( $t ) {
				return ! empty( $t[1] );
			}
		)
	);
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
