<?php
/**
 * The clinic: treatments, the dental team, live online booking that checks each dentist's days,
 * the length of each treatment and the bookings already made, a before and after slider,
 * the price list, reviews, a diary on the dashboard and clinic details for search engines.
 *
 * The code lives in inc/clinic/, one file per part, loaded below in this order.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require CW_DIR . '/inc/clinic/treatments-and-team.php';
require CW_DIR . '/inc/clinic/booking-rules.php';
require CW_DIR . '/inc/clinic/booking-form.php';
require CW_DIR . '/inc/clinic/cards.php';
require CW_DIR . '/inc/clinic/dashboard-and-seo.php';
