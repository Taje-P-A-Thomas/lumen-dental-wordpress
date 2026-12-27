<?php
/**
 * Title: Hero with live next time
 * Slug: lumen/hero
 * Categories: lum-sections
 */
?>
<!-- wp:group {"align":"full","className":"lum-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull lum-hero"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide"><!-- wp:column {"verticalAlignment":"center","className":"lum-hero__copy"} -->
<div class="wp-block-column is-vertically-aligned-center lum-hero__copy"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Dentistry in Montego Bay</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"lum-hero__title"} -->
<h1 class="wp-block-heading lum-hero__title">Calm, modern care for a <em>brighter</em> smile</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"lum-hero__lede"} -->
<p class="lum-hero__lede">Check-ups, whitening, aligners and implants with a team that explains everything and never rushes. Book online in under two minutes.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>">Book online</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/treatments/' ) ); ?>">See treatments</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->

<!-- wp:lum/next-free {"treatment":"check-up-and-clean"} /--></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"48%","className":"lum-hero__media"} -->
<div class="wp-block-column is-vertically-aligned-center lum-hero__media" style="flex-basis:48%">
<?php
echo cw_image_block(
	'hero',
	'A bright treatment room with a view of the sea',
	array(
		'class' => 'lum-hero__img',
		'size'  => 'large',
		'align' => '',
	)
);
?>

<!-- wp:paragraph {"className":"lum-hero__badge"} -->
<p class="lum-hero__badge"><strong>4.9</strong> from 380 patient reviews</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
