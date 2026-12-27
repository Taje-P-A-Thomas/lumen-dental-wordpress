<?php
/**
 * Everything the theme builds on first activation: the studio's details, treatments, the team,
 * journal posts, pages and the header menu. Edit any of it afterwards in the dashboard.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function lum_p( $paras ) {
	$out = '';
	foreach ( (array) $paras as $p ) {
		if ( 0 === strpos( $p, '## ' ) ) {
			$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( substr( $p, 3 ) ) . "</h2>\n<!-- /wp:heading -->\n\n";
		} elseif ( 0 === strpos( $p, '- ' ) ) {
			$items = array_map(
				function ( $l ) {
					return '<li>' . esc_html( ltrim( $l, '- ' ) ) . '</li>';
				},
				explode( "\n", $p )
			);
			$out  .= "<!-- wp:list -->\n<ul>" . implode( '', $items ) . "</ul>\n<!-- /wp:list -->\n\n";
		} else {
			$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( $p ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return trim( $out );
}

/** slug => title, group, minutes, price, price note, icon, featured, same day, excerpt, body, steps, faqs */
function lum_demo_services() {
	return array(
		'check-up-and-clean' => array(
			'Check-up and clean',
			'everyday',
			45,
			9500,
			'',
			'tooth',
			1,
			0,
			'A full check of your teeth and gums, a scale and polish with our hygienist, and X-rays when you need them.',
			array( 'Most people need a check-up and clean every six months. It is the best way to catch small problems while they are still small, cheap and painless to fix.', 'Your visit is with one of our hygienists or dentists. We look at every tooth, your gums, your bite and the soft tissue of your mouth, and talk you through anything we find.' ),
			"Welcome and history | We go over your health, any medicines you take and anything that's bothering you.\nCheck | A careful look at every tooth, your gums and your bite, with X-rays if you're due them.\nScale and polish | We remove tartar and stains so your teeth feel smooth and clean.\nYour plan | You leave knowing what's healthy, what to watch, and when to come back.",
			"Does it hurt? | Most people feel nothing more than a little pressure. Tell us if anything is sensitive and we'll go gently or numb the area.\nHow often should I come? | Every six months for most adults. If you have gum problems we may suggest every three or four.\nDo I need X-rays every time? | No. We take them about once a year, or when we need to look at something closely.",
		),
		'fillings'           => array(
			'Tooth-coloured fillings',
			'everyday',
			60,
			8500,
			'per tooth',
			'shield',
			0,
			0,
			'Small cavities repaired with a filling that matches your tooth, usually in one visit.',
			array( 'We use tooth-coloured composite fillings that bond to the tooth and blend in, so no one will see them when you smile.', 'Small fillings take under an hour. We numb the tooth first, so you will feel pressure but no pain.' ),
			"Numbing | A gentle numbing gel first, then a small injection you'll barely notice.\nCleaning out | We remove the decay and shape the tooth.\nFilling | The composite goes in in thin layers, each set with a blue light.\nBite check | We polish and check your bite so it feels natural.",
			"How long does the numbness last? | Two to three hours. Avoid hot drinks until it wears off.\nCan I eat straight after? | Yes, once the numbness has gone. The filling is fully set before you leave.",
		),
		'whitening'          => array(
			'Professional whitening',
			'cosmetic',
			90,
			45000,
			'',
			'sparkle',
			1,
			0,
			'A brighter smile in one visit, with custom trays to keep it up at home.',
			array( 'Our in-studio whitening lifts years of coffee, tea and everyday stains in a single ninety-minute visit. You also take home custom-made trays and gel to top up your smile whenever you like.', 'We check your teeth and gums first, because whitening works best on healthy teeth and does not change the colour of fillings or crowns.' ),
			"Shade check | We record your starting shade and protect your gums.\nWhitening | Three short rounds of professional gel, with breaks in between.\nTrays | We scan your teeth for custom take-home trays.\nAftercare | A white diet for 48 hours keeps the result bright.",
			"Will my teeth be sensitive? | Some people feel mild sensitivity for a day or two. We use a desensitising gel to help.\nHow long does it last? | Usually one to three years, longer if you top up with your trays.",
		),
		'veneers'            => array(
			'Porcelain veneers',
			'cosmetic',
			60,
			75000,
			'per tooth',
			'smile',
			0,
			0,
			'Thin porcelain shells that change the shape, size and colour of your front teeth.',
			array( 'Veneers are a lasting way to close gaps, straighten the look of crooked teeth and give you an even, natural colour. Each one is made by hand in a lab to match your face and your smile.', 'Your first visit is a design consultation, where we photograph your smile and show you a preview before anything is done.' ),
			"Design visit | Photos, a scan and a digital preview of your new smile.\nTrial smile | A temporary mock-up so you can see and feel the shape.\nPreparation | We gently shape the teeth and take a final scan.\nFitting | Your veneers are bonded in place, usually two weeks later.",
			"Do veneers look fake? | Not when they're designed well. We match shape and colour to your face, not a catalogue.\nHow long do they last? | Ten to fifteen years with good care.",
		),
		'clear-aligners'     => array(
			'Clear aligners',
			'straightening',
			30,
			380000,
			'full course',
			'aligner',
			1,
			0,
			'Straighter teeth with almost invisible aligners, planned and checked by our orthodontist.',
			array( 'Clear aligners move your teeth a little at a time with a series of thin, removable trays. Most people wear them for six to eighteen months, and hardly anyone notices them.', 'Your first appointment is a thirty-minute consultation with Dr. Clarke, where we scan your teeth and show you a 3D preview of how they will move.' ),
			"Consultation | A scan and a 3D preview of your result, with a clear price.\nYour aligners | We fit the first set and show you how to wear them.\nCheck-ins | Short visits every six to eight weeks to keep things on track.\nRetainers | Once you're done, retainers keep your new smile in place.",
			"How many hours a day? | About 22. Take them out to eat and brush.\nCan I pay monthly? | Yes. Most people spread the cost over twelve months with no interest.\nAm I too old for aligners? | No. Our oldest aligner patient was 67.",
		),
		'childrens-visit'    => array(
			'Children\'s check-up',
			'children',
			30,
			6500,
			'',
			'baby',
			1,
			0,
			'A friendly first visit and regular check-ups for children from their first tooth.',
			array( 'We like to see children from their first birthday, so the studio becomes a familiar, happy place long before they need any treatment.', 'Visits are short and playful. We count teeth, show them how to brush, and seal back teeth to protect them from decay when they come through.' ),
			"Ride in the chair | Children get to try the chair and meet the team first.\nCounting teeth | A gentle look at teeth and gums, with a parent close by.\nBrushing lesson | Tips for you both, and a new toothbrush to take home.\nSticker | Every visit ends with a sticker. It's the rule.",
			"When should my child first come? | Around their first birthday, or when their first teeth arrive.\nCan I come in with them? | Of course. Parents stay with children for every visit.",
		),
		'implants'           => array(
			'Dental implants',
			'everyday',
			60,
			260000,
			'per implant',
			'implant',
			0,
			0,
			'A permanent replacement for a missing tooth that looks, feels and works like your own.',
			array( 'An implant is a small titanium post placed in the jaw, topped with a porcelain crown. It replaces a missing tooth without touching the healthy teeth either side.', 'Your first visit with Dr. Ramdial includes a 3D scan, so we can check the bone and plan the exact position of the implant.' ),
			"Planning | A 3D scan and a full plan with costs.\nPlacing | The implant goes in under local anaesthetic. Most people say it is easier than a filling.\nHealing | Three months for the bone to bond to the implant.\nCrown | Your new tooth is fitted and matched to your smile.",
			"Does it hurt? | You're numb throughout. Afterwards it feels like a bruise for a few days.\nHow long do implants last? | With good care, often for life.",
		),
		'root-canal'         => array(
			'Root canal treatment',
			'everyday',
			90,
			38000,
			'',
			'drop',
			0,
			0,
			'Saves a badly infected or damaged tooth and takes away the pain.',
			array( 'When the nerve inside a tooth is infected, a root canal treatment cleans it out and seals it, so you keep your tooth and the pain goes.', 'With modern techniques, most root canals take one visit and feel much like a long filling.' ),
			"Numbing | We make sure the tooth is completely numb.\nCleaning | The infected nerve is removed and the canals cleaned.\nSealing | The canals are filled and sealed.\nCrown | Back teeth usually need a crown afterwards to protect them.",
			"Will I need a crown? | Usually for back teeth. We'll tell you before we start.\nCan I go to work afterwards? | Most people do.",
		),
		'urgent-care'        => array(
			'Urgent dental care',
			'urgent',
			30,
			7500,
			'',
			'bolt',
			1,
			1,
			'Toothache, a broken tooth or a lost filling? We keep times free every day for urgent visits.',
			array( 'We hold times every day for people in pain. Book online for today if a time is free, or call us and we will fit you in.', 'At your visit we find the cause, take away the pain and make a plan for any treatment you need.' ),
			"Call or book | Choose a time today, or call us if none are left.\nFind the cause | A check and an X-ray to see what's wrong.\nPain relief | We treat the problem or make it comfortable until your next visit.\nYour plan | A clear plan and price for anything else you need.",
			"What counts as urgent? | Toothache, swelling, a broken or knocked-out tooth, or a lost filling or crown.\nWhat if it's after hours? | Call our number and follow the message for the on-call dentist.",
		),
	);
}

/** slug => name, role, image, credentials, languages, since, days, treatments, excerpt, bio */
function lum_demo_team() {
	return array(
		'dr-alicia-brown'  => array(
			'Dr. Alicia Brown',
			'Principal dentist',
			'team-1',
			'DDS, University of the West Indies',
			'English',
			2014,
			'mon,tue,wed,thu,fri',
			'check-up-and-clean,fillings,whitening,veneers,childrens-visit,urgent-care',
			'Alicia founded Lumen to be the kind of dental studio she would want for her own family: calm, honest and unhurried.',
			array( 'Alicia trained at the University of the West Indies and worked in Kingston and London before coming home to Montego Bay to open Lumen.', 'She looks after general and cosmetic care, and patients who are nervous about the dentist often ask for her by name.' ),
		),
		'dr-marcus-clarke' => array(
			'Dr. Marcus Clarke',
			'Orthodontist',
			'team-2',
			'DDS, MSc Orthodontics',
			'English, Spanish',
			2018,
			'tue,thu,sat',
			'clear-aligners,check-up-and-clean,childrens-visit',
			'Marcus straightens smiles for teenagers and adults, and plans every aligner case himself.',
			array( 'Marcus completed his orthodontic training in Miami and has planned more than a thousand aligner cases.', 'He sees patients on Tuesdays, Thursdays and Saturday mornings, so teenagers can come without missing school.' ),
		),
		'dr-priya-ramdial' => array(
			'Dr. Priya Ramdial',
			'Implants and root canals',
			'team-3',
			'BDS, Postgraduate Diploma in Implant Dentistry',
			'English, Hindi',
			2020,
			'mon,wed,fri,sat',
			'implants,root-canal,fillings,urgent-care,check-up-and-clean',
			'Priya places our implants and looks after root canal treatment and urgent care.',
			array( 'Priya trained in Trinidad and the UK, with further study in implant dentistry. Her steady hands and calm manner make complex treatment feel straightforward.', 'She leads our urgent care, including Saturday mornings.' ),
		),
		'nadine-gordon'    => array(
			'Nadine Gordon',
			'Dental hygienist',
			'team-4',
			'RDH',
			'English',
			2016,
			'mon,tue,wed,thu,fri',
			'check-up-and-clean,childrens-visit',
			'Nadine keeps gums healthy and teeth spotless, and makes every check-up feel easy.',
			array( 'Nadine has been with the studio almost from the start. She looks after check-ups and cleans, gum care and our youngest patients.', 'Ask her about the best brush for your teeth. She has opinions.' ),
		),
	);
}

function lum_demo_posts() {
	return array(
		'brushing-mistakes' => array(
			'Five brushing habits worth changing',
			'tips',
			'post-brush',
			'2026-12-04',
			'Small changes to how you brush that make a real difference to your teeth and gums.',
			array( 'This is an illustrative article for a concept website.', '## 1. Brushing too hard', 'Scrubbing wears away enamel and pushes gums back. Hold the brush like a pencil and let the bristles do the work.', '## 2. Rinsing straight after', 'Spit, don\'t rinse. Leaving a little toothpaste on your teeth lets the fluoride keep working.', '## 3. Rushing', 'Two full minutes, twice a day. Most of us manage about forty-five seconds.', '## 4. Forgetting the gum line', 'Angle the brush towards your gums, where plaque collects first.', '## 5. Keeping the same brush', 'Change it every three months, or sooner if the bristles splay.' ),
		),
		'first-visit-kids'  => array(
			'Your child\'s first dental visit: what to expect',
			'family',
			'post-kids',
			'2026-11-18',
			'How to prepare, what we do, and why we like to see children early.',
			array( 'This is an illustrative article for a concept website.', '## When to come', 'Around their first birthday, or when their first teeth come through.', '## How to prepare', 'Keep it light. Read a book about the dentist together and let them play at checking your teeth.', '## What we do', 'A ride in the chair, a gentle count of their teeth and a brushing lesson. Visits take about twenty minutes, and you stay with them throughout.' ),
		),
		'whitening-myths'   => array(
			'Whitening: what works and what doesn\'t',
			'cosmetic',
			'post-white',
			'2026-10-30',
			'Charcoal, strips, lemon juice or professional gel? What we tell patients who ask.',
			array( 'This is an illustrative article for a concept website.', '## Charcoal toothpaste', 'It can scrub away surface stains, but it is abrasive and can wear enamel over time.', '## Shop strips', 'They can help a little, but the gel is weak and doesn\'t fit everyone\'s teeth.', '## Professional whitening', 'Stronger gel, applied safely, with trays made for your teeth. It is the most reliable way to a brighter smile.' ),
		),
	);
}

function cw_site_data() {
	$hours  = array(
		'mon' => array(
			'open'   => '08:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'tue' => array(
			'open'   => '08:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'wed' => array(
			'open'   => '08:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'thu' => array(
			'open'   => '08:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'fri' => array(
			'open'   => '08:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'sat' => array(
			'open'   => '09:00',
			'close'  => '13:00',
			'closed' => false,
		),
		'sun' => array(
			'open'   => '09:00',
			'close'  => '13:00',
			'closed' => true,
		),
	);
	$images = array(
		'hero'         => 'A bright treatment room with a view of the sea',
		'reception'    => 'The Lumen reception with plants and a curved desk',
		'smile-before' => 'Teeth before whitening',
		'smile-after'  => 'Teeth after whitening',
		'post-brush'   => 'A toothbrush and toothpaste',
		'post-kids'    => 'A child\'s toothbrush and a sticker',
		'post-white'   => 'A bright smile',
	);
	$items  = array();
	foreach ( lum_demo_services() as $slug => $s ) {
		list( $title, $group, $min, $price, $note, $icon, $featured, $same, $excerpt, $body, $steps, $faqs ) = $s;
		$items[] = array(
			'type'    => 'lum_service',
			'title'   => $title,
			'slug'    => $slug,
			'excerpt' => $excerpt,
			'content' => lum_p( $body ),
			'order'   => count( $items ),
			'terms'   => array( 'lum_cat' => $group ),
			'meta'    => array(
				'duration'   => $min,
				'price'      => $price,
				'price_note' => $note,
				'icon'       => $icon,
				'featured'   => $featured ? '1' : '',
				'same_day'   => $same ? '1' : '',
				'steps'      => $steps,
				'faqs'       => $faqs,
			),
		);
	}
	$n = 0;
	foreach ( lum_demo_team() as $slug => $t ) {
		list( $name, $role, $img, $cred, $langs, $since, $days, $does, $excerpt, $bio ) = $t;
		$images[ $img ] = 'Portrait of ' . $name;
		$items[]        = array(
			'type'    => 'lum_dentist',
			'title'   => $name,
			'slug'    => $slug,
			'excerpt' => $excerpt,
			'content' => lum_p( $bio ),
			'image'   => $img,
			'order'   => $n++,
			'meta'    => array(
				'role'        => $role,
				'credentials' => $cred,
				'languages'   => $langs,
				'since'       => $since,
				'days'        => $days,
				'services'    => $does,
			),
		);
	}
	foreach ( lum_demo_posts() as $slug => $p ) {
		list( $title, $cat, $img, $date, $excerpt, $body ) = $p;
		$items[] = array(
			'type'    => 'post',
			'title'   => $title,
			'slug'    => $slug,
			'excerpt' => $excerpt,
			'content' => lum_p( $body ),
			'image'   => $img,
			'date'    => $date . ' 09:00:00',
			'terms'   => array( 'category' => $cat ),
		);
	}
	return array(
		'name'     => 'Lumen Dental Studio',
		'tagline'  => 'Calm, modern dentistry in Montego Bay',
		'timezone' => 'America/Jamaica',
		'biz'      => array(
			'name'            => 'Lumen Dental Studio',
			'phone'           => '(876) 555-0182',
			'whatsapp'        => '18765550182',
			'email'           => 'smile@lumen.example',
			'address'         => '3 Fairfield Road',
			'city'            => 'Montego Bay',
			'country'         => 'Jamaica',
			'currency_symbol' => 'J$',
			'currency_code'   => 'JMD',
			'instagram'       => 'https://instagram.com/',
			'facebook'        => 'https://facebook.com/',
			'hours'           => $hours,
			'hours_note'      => 'Urgent care times every day we\'re open.',
		),
		'images'   => $images,
		'terms'    => array(
			'lum_cat'  => array(
				'everyday'      => 'Everyday care',
				'cosmetic'      => 'Cosmetic',
				'straightening' => 'Straightening',
				'children'      => 'Children',
				'urgent'        => 'Urgent care',
			),
			'category' => array(
				'tips'     => 'Everyday tips',
				'family'   => 'Family',
				'cosmetic' => 'Cosmetic',
			),
		),
		'items'    => $items,
		'pages'    => array(
			'home'       => array(
				'title'    => 'Home',
				'pattern'  => 'page-home',
				'template' => 'page-full',
				'excerpt'  => 'Calm, modern dentistry in Montego Bay, with online booking and same-day urgent care.',
			),
			'treatments' => array(
				'title'    => 'Treatments',
				'pattern'  => 'page-treatments',
				'template' => 'page-full',
				'excerpt'  => 'Check-ups, whitening, aligners, implants and children\'s dentistry, with lengths and prices.',
			),
			'team'       => array(
				'title'    => 'Our team',
				'pattern'  => 'page-team',
				'template' => 'page-full',
				'excerpt'  => 'Meet the dentists and hygienist at Lumen Dental Studio.',
			),
			'prices'     => array(
				'title'    => 'Prices',
				'pattern'  => 'page-prices',
				'template' => 'page-full',
				'excerpt'  => 'Clear prices for every treatment, and the ways you can pay.',
			),
			'book'       => array(
				'title'    => 'Book online',
				'pattern'  => 'page-book',
				'template' => 'page-full',
				'excerpt'  => 'Choose a treatment, a dentist and a free time in under two minutes.',
			),
			'contact'    => array(
				'title'    => 'Contact',
				'pattern'  => 'page-contact',
				'template' => 'page-full',
				'excerpt'  => 'Find the studio, our opening hours and how to reach us.',
			),
			'journal'    => array(
				'title'    => 'Journal',
				'pattern'  => 'page-journal',
				'template' => 'page-full',
				'excerpt'  => 'Tips and answers from the Lumen team.',
			),
		),
		'front'    => 'home',
		'menu'     => array(
			array( 'Treatments', 'treatments' ),
			array( 'Team', 'team' ),
			array( 'Prices', 'prices' ),
			array( 'Journal', 'journal' ),
			array( 'Contact', 'contact' ),
		),
	);
}

/* After setup: remove WordPress's sample category. */
function cw_site_after_setup( $page_ids, $item_ids ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter -- the theme set-up passes both; this site needs neither.
	$uncat = get_term_by( 'slug', 'uncategorized', 'category' );
	if ( $uncat && 0 === (int) $uncat->count ) {
		wp_update_term(
			$uncat->term_id,
			'category',
			array(
				'name' => 'News',
				'slug' => 'news',
			)
		);
	}
}
