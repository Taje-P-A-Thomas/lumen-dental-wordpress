<?php
/**
 * Online booking: the endpoints the booking steps call, the saved booking, and the
 * four-step booking form (treatment, who, when, your details).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'rest_api_init',
	function () {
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
		register_rest_route(
			'lum/v1',
			'/times',
			array(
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
							$out[] = array(
								'time'   => $time,
								'label'  => $t[0],
								'free'   => ! empty( $t[1] ),
								'period' => lum_min( $time ) < 720 ? 'morning' : 'afternoon',
							);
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
						'next'  => $next ? array(
							'date'  => $next[0],
							'time'  => $next[1],
							'label' => lum_when_label( $next[0], $next[1] ),
						) : null,
					);
				},
			)
		);
	// How many free times each day has, for the day picker.
		register_rest_route(
			'lum/v1',
			'/days',
			array(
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
					return array(
						'days' => $days,
						'next' => $next ? array(
							'date'  => $next[0],
							'time'  => $next[1],
							'label' => lum_when_label( $next[0], $next[1] ),
						) : null,
					);
				},
			)
		);
	// The next free time, for the home page.
		register_rest_route(
			'lum/v1',
			'/next',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => function ( WP_REST_Request $r ) use ( $args ) {
					$a = $args( $r );
					if ( is_wp_error( $a ) ) {
						return $a;
					}
					$next = lum_next_free( $a[0], $a[1] );
					return array(
						'next' => $next ? array(
							'date'  => $next[0],
							'time'  => $next[1],
							'label' => lum_when_label( $next[0], $next[1] ),
						) : null,
					);
				},
			)
		);
	}
);

cw_register_form(
	'appointment',
	array(
		'post_type' => 'lum_appt',
		'label'     => 'Appointments',
		'singular'  => 'Appointment',
		'icon'      => 'dashicons-calendar-alt',
		'tones'     => array( 'new' => 'success' ), // A new booking already holds its time.
		'statuses'  => array(
			'new'       => 'Booked',
			'confirmed' => 'Confirmed',
			'done'      => 'Seen',
			'noshow'    => 'Did not come',
			'cancelled' => 'Cancelled',
		),
		'columns'   => array( 'treatment', 'with', 'date', 'time', 'phone' ),
		'fields'    => array(
			'service'   => array(
				'label'    => 'Treatment ID',
				'type'     => 'number',
				'required' => true,
				'error'    => 'Please choose a treatment.',
			),
			'treatment' => array(
				'label' => 'Treatment',
				'type'  => 'computed',
			),
			'dentist'   => array(
				'label' => 'Team member ID',
				'type'  => 'text',
			),
			'with'      => array(
				'label' => 'With',
				'type'  => 'computed',
			),
			'date'      => array(
				'label'    => 'Date',
				'type'     => 'date',
				'required' => true,
				'error'    => 'Please choose a day.',
			),
			'time'      => array(
				'label'    => 'Time',
				'type'     => 'text',
				'required' => true,
				'error'    => 'Please choose a time.',
			),
			'length'    => array(
				'label' => 'Length (minutes)',
				'type'  => 'computed',
			),
			'name'      => array(
				'label'    => 'Name',
				'required' => true,
				'error'    => 'Please tell us your name.',
			),
			'email'     => array(
				'label'    => 'Email',
				'type'     => 'email',
				'required' => true,
				'error'    => 'We need an email to send your booking.',
			),
			'phone'     => array(
				'label'    => 'Phone',
				'required' => true,
				'error'    => 'Please add a phone number.',
			),
			'patient'   => array(
				'label'    => 'Patient',
				'type'     => 'select',
				'required' => true,
				'options'  => array(
					'new'       => 'New patient',
					'returning' => 'Been before',
				),
				'error'    => 'Have you been to the studio before?',
			),
			'paying'    => array(
				'label'   => 'Paying with',
				'type'    => 'select',
				'options' => array(
					''       => '',
					'self'   => 'Paying myself',
					'work'   => 'Health plan through work',
					'own'    => 'My own health plan',
					'unsure' => 'Not sure yet',
				),
			),
			'reminder'  => array(
				'label' => 'WhatsApp reminder',
				'type'  => 'checkbox',
			),
			'notes'     => array(
				'label' => 'Notes',
				'type'  => 'textarea',
			),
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
	)
);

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
	$week  = lum_week();
	foreach ( $team as $p ) {
		$does = array();
		foreach ( $services as $s ) {
			if ( lum_does( $p->ID, $s->ID ) ) {
				$does[] = $s->ID;
			}
		}
		$days  = array_map(
			function ( $d ) use ( $week ) {
				return isset( $week[ $d ] ) ? $week[ $d ] : '';
			},
			lum_days_of( $p->ID )
		);
		$html .= '<label class="lum-person" data-does="' . esc_attr( implode( ',', $does ) ) . '"><input type="radio" name="dentist" value="' . (int) $p->ID . '" data-slug="' . esc_attr( $p->post_name ) . '" data-name="' . esc_attr( $p->post_title ) . '">' . cw_post_image(
			$p->ID,
			'thumbnail',
			array(
				'class' => 'lum-person__img',
				'alt'   => '',
			)
		) . '<span class="lum-person__body"><strong>' . esc_html( $p->post_title ) . '</strong><small>' . esc_html( cw_meta( $p->ID, 'role' ) ) . ' · ' . esc_html( implode( ', ', array_filter( $days ) ) ) . '</small></span><span class="lum-choice__tick" aria-hidden="true">' . cw_icon( 'check', 16 ) . '</span></label>';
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
	$html .= cw_input(
		'name',
		'Full name',
		array(
			'required'     => true,
			'autocomplete' => 'name',
			'width'        => 'full',
		)
	);
	$html .= cw_input(
		'email',
		'Email',
		array(
			'type'         => 'email',
			'required'     => true,
			'autocomplete' => 'email',
		)
	);
	$html .= cw_input(
		'phone',
		'Mobile',
		array(
			'type'         => 'tel',
			'required'     => true,
			'autocomplete' => 'tel',
		)
	);
	$html .= '<div class="cw-f cw-f--full" data-field="patient"><span class="cw-f__label">Have you been to the studio before?</span><div class="lum-seg"><label><input type="radio" name="patient" value="new" checked><span>No, I\'m new</span></label><label><input type="radio" name="patient" value="returning"><span>Yes, I have</span></label></div><span class="cw-f__error" role="alert"></span></div>';
	$html .= cw_input(
		'paying',
		'How will you pay?',
		array(
			'type'    => 'select',
			'width'   => 'full',
			'options' => array(
				''       => 'Choose one (optional)',
				'self'   => 'Paying myself',
				'work'   => 'Health plan through work',
				'own'    => 'My own health plan',
				'unsure' => 'Not sure yet',
			),
		)
	);
	$html .= cw_input(
		'notes',
		'Anything we should know?',
		array(
			'type'        => 'textarea',
			'width'       => 'full',
			'placeholder' => 'A tooth that hurts, nerves about the dentist, access needs…',
		)
	);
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
