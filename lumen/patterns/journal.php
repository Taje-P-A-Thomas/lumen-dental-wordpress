<?php
/**
 * Title: Latest journal posts
 * Slug: lumen/journal
 * Categories: lum-sections
 */
?>
<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Journal</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Tips from the chair</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:query {"queryId":3,"query":{"perPage":3,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","className":"lum-journal"} -->
<div class="wp-block-query alignwide lum-journal"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/3"} /-->
<!-- wp:post-terms {"term":"category","className":"eyebrow"} /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"lum-journal__title"} /-->
<!-- wp:post-excerpt {"excerptLength":20} /-->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
