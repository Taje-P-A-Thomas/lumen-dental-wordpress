<?php
/**
 * The diary on the dashboard and clinic details for search engines.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- The diary on the dashboard ---------- */

add_action(
	'wp_dashboard_setup',
	function () {
		wp_add_dashboard_widget(
			'lum_diary',
			'Studio diary',
			function () {
				$days = array( cw_today(), gmdate( 'Y-m-d', strtotime( cw_today() . ' +1 day' ) ) );
				foreach ( $days as $date ) {
					$ids = get_posts(
						array(
							'post_type'   => 'lum_appt',
							'numberposts' => -1,
							'fields'      => 'ids',
							'meta_key'    => '_cw_time',
							'orderby'     => 'meta_value',
							'order'       => 'ASC',
							'meta_query'  => array(
								array(
									'key'   => '_cw_date',
									'value' => $date,
								),
							),
						)
					); // phpcs:ignore WordPress.DB.SlowDBQuery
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
			}
		);
	}
);

/* ---------- Search engines ---------- */

add_filter(
	'cw_og_image',
	function () {
		return cw_img( 'hero', 'large' );
	}
);

add_filter(
	'cw_schema',
	function ( $graph ) {
		$biz                     = cw_schema_business( 'Dentist' );
		$biz['priceRange']       = 'J$$';
		$biz['medicalSpecialty'] = 'Dentistry';
		$graph[]                 = $biz;
		if ( is_singular( 'lum_service' ) ) {
			$id             = get_queried_object_id();
			$item           = array(
				'@type'       => 'Service',
				'name'        => get_the_title( $id ),
				'description' => get_the_excerpt( $id ),
				'serviceType' => get_the_title( $id ),
				'provider'    => array( '@id' => home_url( '/#business' ) ),
				'url'         => get_permalink( $id ),
			);
			$price          = (float) cw_meta( $id, 'price', 0 );
			$item['offers'] = array(
				'@type'         => 'Offer',
				'price'         => (string) $price,
				'priceCurrency' => cw_biz( 'currency_code' ),
			);
			$graph[]        = $item;
			$faqs           = lum_pairs( $id, 'faqs' );
			if ( $faqs ) {
				$graph[] = array(
					'@type'      => 'FAQPage',
					'mainEntity' => array_map(
						function ( $f ) {
							return array(
								'@type'          => 'Question',
								'name'           => $f[0],
								'acceptedAnswer' => array(
									'@type' => 'Answer',
									'text'  => $f[1],
								),
							);
						},
						$faqs
					),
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
	}
);

add_action(
	'init',
	function () {
		register_block_style(
			'core/button',
			array(
				'name'  => 'coral',
				'label' => 'Coral',
			)
		);
		register_block_style(
			'core/button',
			array(
				'name'  => 'outline-light',
				'label' => 'Outline on dark',
			)
		);
		register_block_pattern_category( 'lum-sections', array( 'label' => 'Lumen sections' ) );
		register_block_pattern_category( 'lum-pages', array( 'label' => 'Lumen pages' ) );
	}
);
