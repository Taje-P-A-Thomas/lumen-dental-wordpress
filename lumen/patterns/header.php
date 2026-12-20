<?php
/**
 * Title: Header
 * Slug: lumen/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:group {"align":"full","className":"site-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull site-header"><!-- wp:group {"align":"wide","className":"site-header__inner","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide site-header__inner"><!-- wp:site-title {"level":0,"className":"brand"} /-->

<!-- wp:navigation {"overlayMenu":"mobile","className":"site-nav","layout":{"type":"flex","justifyContent":"center"}} /-->

<!-- wp:group {"className":"site-header__tools","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group site-header__tools"><!-- wp:lum/business-info {"show":"open-now"} /-->

<!-- wp:buttons {"className":"header-cta"} -->
<div class="wp-block-buttons header-cta"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>">Book online</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
