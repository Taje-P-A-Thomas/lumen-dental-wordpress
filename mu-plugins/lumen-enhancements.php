<?php
/**
 * Plugin Name: Lumen Dental enhancements
 * Description: Readable studio-day chips and footer note, star ratings that screen readers announce, initials portraits for team members with no photo yet, and no footer social icons that lead nowhere. Built by Taje Thomas.
 * Version: 1.1.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Footer social icons: the demo links point at the bare Instagram and Facebook home pages, so hide them until real profiles are set.
add_filter(
	'option_lum_biz',
	function ( $biz ) {
		if ( ! is_array( $biz ) ) {
			return $biz;
		}
		foreach ( array( 'instagram', 'facebook', 'tiktok' ) as $net ) {
			if ( ! empty( $biz[ $net ] ) && preg_match( '#^https?://(www\.)?(instagram|facebook|tiktok)\.com/?$#i', $biz[ $net ] ) ) {
				$biz[ $net ] = '';
			}
		}
		return $biz;
	}
);

// Team cards and profiles with no photo: show the person's initials on a soft brand-coloured portrait instead of an empty block.
function lumen_initials( $name ) {
	$name  = trim( preg_replace( '/^(Dr\.?|Mr\.?|Mrs\.?|Ms\.?)\s+/i', '', wp_strip_all_tags( $name ) ) );
	$parts = preg_split( '/\s+/', $name );
	$first = $parts ? mb_substr( $parts[0], 0, 1 ) : '';
	$last  = count( $parts ) > 1 ? mb_substr( end( $parts ), 0, 1 ) : '';
	return mb_strtoupper( $first . $last );
}
function lumen_portrait( $name, $big = false ) {
	return '<span class="lum-portrait' . ( $big ? ' lum-portrait--big' : '' ) . '" role="img" aria-label="' . esc_attr( wp_strip_all_tags( $name ) ) . '"><span aria-hidden="true">' . esc_html( lumen_initials( $name ) ) . '</span></span>';
}
function lumen_fix_html( $html ) {
	if ( stripos( $html, '<html' ) === false ) {
		return $html;
	}
	// Review stars: give the star row an image role so its "5 out of 5" label is read out.
	$html = str_replace( '<div class="lum-review__stars" aria-label=', '<div class="lum-review__stars" role="img" aria-label=', $html );
	// Card: empty image link followed by the name heading.
	$html = preg_replace_callback(
		'#(<a class="lum-member__img"[^>]*>)<span class="cw-noimg"></span>(</a><div class="lum-member__body"><h3 class="lum-member__name"><a [^>]*>)([^<]+)#',
		function ( $m ) {
			return $m[1] . lumen_portrait( $m[3] ) . $m[2] . $m[3];
		},
		$html
	);
	// Profile page: empty image followed by the role and name.
	$html = preg_replace_callback(
		'#<div class="lum-profile__img"><span class="cw-noimg"></span></div>(<div class="lum-profile__body"><p class="eyebrow">[^<]*</p><h1 class="lum-profile__name">)([^<]+)#',
		function ( $m ) {
			return '<div class="lum-profile__img">' . lumen_portrait( $m[2], true ) . '</div>' . $m[1] . $m[2];
		},
		$html
	);
	return $html;
}
add_action(
	'template_redirect',
	function () {
		if ( is_admin() || wp_doing_ajax() || is_feed() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
			return;
		}
		ob_start( 'lumen_fix_html' );
	},
	1
);
add_action(
	'wp_head',
	function () {
		echo '<style id="lumen-enhancements">'
		. '.lum-portrait{display:grid;place-items:center;width:100%;aspect-ratio:4/4.3;background:linear-gradient(145deg,#eaf6f2 0%,#cfeae2 55%,#a9d9cc 100%);color:#0a5650;font-family:var(--wp--preset--font-family--display,inherit);font-weight:700;font-size:clamp(2.6rem,7vw,3.6rem);letter-spacing:.04em;transition:transform .6s}'
		. '.lum-member:hover .lum-portrait{transform:scale(1.04)}'
		. '.lum-portrait--big{aspect-ratio:4/4.6;border-radius:160px 160px var(--cw-radius-lg,22px) var(--cw-radius-lg,22px);font-size:clamp(3.4rem,9vw,5rem)}'
		. '.lum-days-chips li{color:#5c706d}.lum-days-chips li.is-in{color:var(--c-teal-dark,#0a5650)}.cw-concept{opacity:1}'
		. '@media (max-width:781px){.lum-portrait--big{aspect-ratio:4/3.4;border-radius:120px 120px var(--cw-radius-lg,22px) var(--cw-radius-lg,22px)}}'
		. '</style>';
	},
	30
);
