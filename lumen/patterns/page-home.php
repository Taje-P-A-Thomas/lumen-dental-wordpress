<?php
/**
 * Title: Home page
 * Slug: lumen/page-home
 * Categories: lum-pages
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

<!-- wp:group {"align":"full","className":"perks-wrap","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull perks-wrap"><!-- wp:group {"align":"wide","className":"perks","layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide perks"><!-- wp:paragraph {"className":"perk perk--bolt"} -->
<p class="perk perk--bolt"><strong>Same-day</strong> urgent care times</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"perk perk--clock"} -->
<p class="perk perk--clock"><strong>Open Saturdays</strong> 9 AM to 1 PM</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"perk perk--card"} -->
<p class="perk perk--card"><strong>Clear prices</strong> before any treatment</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"perk perk--shield"} -->
<p class="perk perk--shield"><strong>Health plans</strong> from work and private</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Treatments</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Everything your smile needs, in one place</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:lum/services {"show":"featured","limit":6,"align":"wide"} /-->

<!-- wp:paragraph {"className":"link-arrow section-more"} -->
<p class="link-arrow section-more"><a href="<?php echo esc_url( home_url( '/treatments/' ) ); ?>">See all treatments and prices</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--mint","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--mint"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide"><!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Real results</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">See the difference</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Drag the slider to compare. This patient had professional whitening and two small bonded edges over three short visits.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"ticks"} -->
<ul class="ticks"><!-- wp:list-item -->
<li>A digital preview before we start</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Treatment planned around your face</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Aftercare to keep it bright</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/?treatment=whitening' ) ); ?>">Book a cosmetic consultation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:lum/before-after /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"className":"section-head","layout":{"type":"constrained"}} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Online booking</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Book in four quick steps</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section-head__lede"} -->
<p class="section-head__lede">Only free times are shown, so the time you pick is yours. You get an email straight away and a reminder the day before.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:columns {"align":"wide","className":"steps"} -->
<div class="wp-block-columns alignwide steps"><!-- wp:column {"className":"step"} -->
<div class="wp-block-column step"><!-- wp:paragraph {"className":"step__n"} -->
<p class="step__n">1</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Choose a treatment</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Lengths and prices are shown up front.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"step"} -->
<div class="wp-block-column step"><!-- wp:paragraph {"className":"step__n"} -->
<p class="step__n">2</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Pick who you see</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Any of the team, or the first free.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"step"} -->
<div class="wp-block-column step"><!-- wp:paragraph {"className":"step__n"} -->
<p class="step__n">3</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Choose a time</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Live times for the next three weeks.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"className":"step"} -->
<div class="wp-block-column step"><!-- wp:paragraph {"className":"step__n"} -->
<p class="step__n">4</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Add your details</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Done. We'll email you the details.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/book/' ) ); ?>">Start booking</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--sand","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--sand"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Our team</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Friendly faces, years of experience</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:lum/team {"align":"wide"} /-->

<!-- wp:paragraph {"className":"link-arrow section-more"} -->
<p class="link-arrow section-more"><a href="<?php echo esc_url( home_url( '/team/' ) ); ?>">Meet the team</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"className":"section-head","layout":{"type":"constrained"}} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Patient stories</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">What our patients say</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:lum/reviews {"align":"wide"} /--></div>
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
