<?php
/**
 * Title: Team page
 * Slug: lumen/page-team
 * Categories: lum-pages
 */
?>
<!-- wp:group {"align":"full","className":"page-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull page-hero"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Our team</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"page-hero__title"} -->
<h1 class="wp-block-heading page-hero__title">The people behind your smile</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lede"} -->
<p class="page-hero__lede">Three dentists and a hygienist, each with their own days in the studio. Pick someone when you book, or let us find the first free time.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--flush","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--flush"><!-- wp:lum/team {"align":"wide"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--alt"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<?php
echo cw_image_block(
	'reception',
	'The Lumen reception with plants and a curved desk',
	array(
		'class' => 'rounded',
		'size'  => 'large',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"44%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:44%"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Visit us</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">On Fairfield Road, with parking at the door</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Five minutes from the Hip Strip, with free parking, step-free access and a quiet waiting room with a view of the garden.</p>
<!-- /wp:paragraph -->

<!-- wp:lum/business-info {"show":"open-now"} /-->

<!-- wp:lum/business-info {"show":"hours"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Get directions</a></div>
<!-- /wp:button --><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>">Book online</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
