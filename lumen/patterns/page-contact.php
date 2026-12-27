<?php
/**
 * Title: Contact page
 * Slug: lumen/page-contact
 * Categories: lum-pages
 */
?>
<!-- wp:group {"align":"full","className":"page-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull page-hero"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Contact</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"page-hero__title"} -->
<h1 class="wp-block-heading page-hero__title">Come and see us</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"page-hero__lede"} -->
<p class="page-hero__lede">Call, message or drop in. For toothache or a broken tooth, call and we'll find you a time today.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--flush","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--flush"><!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"width":"40%"} -->
<div class="wp-block-column" style="flex-basis:40%"><!-- wp:heading {"level":3,"className":"footer-h"} -->
<h3 class="wp-block-heading footer-h">The studio</h3>
<!-- /wp:heading -->

<!-- wp:lum/business-info {"show":"contact"} /-->

<!-- wp:lum/business-info {"show":"whatsapp"} /-->

<!-- wp:heading {"level":3,"className":"footer-h"} -->
<h3 class="wp-block-heading footer-h">Opening hours</h3>
<!-- /wp:heading -->

<!-- wp:lum/business-info {"show":"open-now"} /-->

<!-- wp:lum/business-info {"show":"hours"} /-->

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

<!-- wp:column {"className":"panel"} -->
<div class="wp-block-column panel"><!-- wp:heading {"className":"panel__title"} -->
<h2 class="wp-block-heading panel__title">Send us a message</h2>
<!-- /wp:heading -->

<!-- wp:lum/contact-form {"topics":"A question about treatment, Prices and payment, Changing an appointment, Something else","button":"Send message"} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
