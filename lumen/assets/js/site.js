/* Lumen Dental Studio: the four-step booking with live free times, the before-and-after slider,
   the live "next free appointment" card and an Add to calendar file after booking.
   Works without a build step or outside libraries. */
( function () {
	'use strict';
	var d = document;
	var $ = function ( sel, root ) { return ( root || d ).querySelector( sel ); };
	var $$ = function ( sel, root ) { return Array.prototype.slice.call( ( root || d ).querySelectorAll( sel ) ); };
	var cw = window.cw || {};
	var esc = function ( s ) {
		return String( s == null ? '' : s ).replace( /[&<>"']/g, function ( c ) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ c ];
		} );
	};

	/* ---------- Before and after slider ---------- */
	$$( '[data-lum-ba]' ).forEach( function ( fig ) {
		var range = $( '[data-lum-ba-range]', fig );
		if ( ! range ) { return; }
		var set = function () { fig.style.setProperty( '--pos', range.value + '%' ); };
		range.addEventListener( 'input', set );
		set();
	} );

	/* ---------- Live next-free card ---------- */
	var cards = $$( '[data-lum-nextcard]' );
	var refreshCards = function () {
		if ( d.hidden || ! cw.get ) { return; }
		cards.forEach( function ( card ) {
			cw.get( 'next', { service: card.getAttribute( 'data-lum-nextcard' ) } ).then( function ( r ) {
				var label = $( '[data-lum-nextcard-label]', card );
				if ( label && r ) {
					label.textContent = r.next ? r.next.label : 'Call us for a time';
					card.classList.toggle( 'is-live', !! r.next );
				}
			} ).catch( function () {} );
		} );
	};
	if ( cards.length ) {
		refreshCards();
		setInterval( refreshCards, 60000 );
		d.addEventListener( 'visibilitychange', refreshCards );
	}

	/* ---------- Booking ---------- */
	var root = $( '[data-lum-book]' );
	if ( ! root ) { return; }
	var form = $( 'form', root );
	var steps = $$( '[data-lum-step]', root );
	var stepper = $$( '[data-lum-stepper]', root );
	var dateInput = $( '[data-lum-date]', root );
	var daysBox = $( '[data-lum-days]', root );
	var timesBox = $( '[data-lum-times]', root );
	var nextFree = $( '[data-lum-next-free]', root );
	var current = 1;
	var loadedKey = '';
	var wantTime = '';

	var picked = function ( name ) { return $( 'input[name="' + name + '"]:checked', form ); };
	var sum = function ( key, text, empty ) {
		var dd = $( '[data-sum="' + key + '"]', root );
		if ( dd ) { dd.textContent = text; dd.classList.toggle( 'is-empty', !! empty ); }
	};
	var fieldError = function ( name, msg ) {
		var f = $( '[data-field="' + name + '"]', form );
		if ( ! f ) { return; }
		f.classList.toggle( 'has-error', !! msg );
		var er = $( '.cw-f__error', f );
		if ( er ) { er.textContent = msg || ''; }
	};
	var paintSummary = function () {
		var s = picked( 'service' );
		var p = picked( 'dentist' );
		var t = picked( 'time' );
		sum( 'service', s ? s.getAttribute( 'data-title' ) : 'Not chosen yet', ! s );
		sum( 'length', s ? s.getAttribute( 'data-length' ) : '–', ! s );
		sum( 'price', s ? s.getAttribute( 'data-price' ) : '–', ! s );
		sum( 'dentist', p && p.value !== 'any' ? p.getAttribute( 'data-name' ) : 'First available', false );
		var when = dateInput.value && t ? dayLabel( dateInput.value ) + ' at ' + t.getAttribute( 'data-label' ) : 'Not chosen yet';
		sum( 'when', when, ! ( dateInput.value && t ) );
	};
	var dayLabel = function ( iso ) {
		var p = iso.split( '-' );
		var dt = new Date( Date.UTC( +p[0], +p[1] - 1, +p[2], 12 ) );
		return dt.toLocaleDateString( 'en-GB', { weekday: 'long', day: 'numeric', month: 'long', timeZone: 'UTC' } );
	};

	var show = function ( n, focus ) {
		current = n;
		steps.forEach( function ( s ) {
			var on = +s.getAttribute( 'data-lum-step' ) === n;
			s.hidden = ! on;
			s.classList.toggle( 'is-on', on );
		} );
		stepper.forEach( function ( li ) {
			var i = +li.getAttribute( 'data-lum-stepper' );
			li.classList.toggle( 'is-on', i === n );
			li.classList.toggle( 'is-done', i < n );
			if ( i === n ) { li.setAttribute( 'aria-current', 'step' ); } else { li.removeAttribute( 'aria-current' ); }
		} );
		if ( n === 3 ) { loadDays(); }
		if ( focus !== false ) {
			var title = $( '[data-lum-step="' + n + '"] .lum-step__title', root );
			if ( title ) { title.setAttribute( 'tabindex', '-1' ); title.focus( { preventScroll: true } ); }
			var top = root.getBoundingClientRect().top + window.scrollY - 110;
			if ( window.scrollY > top ) { window.scrollTo( { top: top, behavior: 'smooth' } ); }
		}
	};

	var check = function ( n ) {
		if ( n === 1 && ! picked( 'service' ) ) { fieldError( 'service', 'Choose a treatment to carry on.' ); return false; }
		if ( n === 3 ) {
			if ( ! dateInput.value ) { fieldError( 'date', 'Pick a day.' ); return false; }
			if ( ! picked( 'time' ) ) { fieldError( 'time', 'Pick a time.' ); return false; }
		}
		return true;
	};

	root.addEventListener( 'click', function ( e ) {
		var next = e.target.closest( '[data-lum-next]' );
		var prev = e.target.closest( '[data-lum-prev]' );
		var scroll = e.target.closest( '[data-lum-scroll]' );
		var day = e.target.closest( '[data-day]' );
		var jump = e.target.closest( '[data-jump]' );
		if ( next ) { if ( check( current ) ) { show( current + 1 ); } }
		if ( prev ) { show( current - 1 ); }
		if ( scroll ) { daysBox.scrollBy( { left: +scroll.getAttribute( 'data-lum-scroll' ) * daysBox.clientWidth * 0.8, behavior: 'smooth' } ); }
		if ( day && ! day.disabled ) { pickDay( day.getAttribute( 'data-day' ) ); }
		if ( jump ) {
			wantTime = jump.getAttribute( 'data-time' );
			pickDay( jump.getAttribute( 'data-jump' ), true );
		}
	} );

	/* People who don't offer the chosen treatment drop out of step two. */
	var filterPeople = function () {
		var s = picked( 'service' );
		$$( '.lum-person[data-does]', root ).forEach( function ( label ) {
			var does = ( label.getAttribute( 'data-does' ) || '' ).split( ',' );
			var ok = ! s || does.indexOf( s.value ) > -1;
			label.hidden = ! ok;
			var input = $( 'input', label );
			if ( ! ok && input.checked ) { $( 'input[name="dentist"][value="any"]', form ).checked = true; }
		} );
	};
	var resetWhen = function () {
		dateInput.value = '';
		timesBox.innerHTML = '';
		loadedKey = '';
	};

	form.addEventListener( 'change', function ( e ) {
		var n = e.target.name;
		if ( n === 'service' ) { fieldError( 'service', '' ); filterPeople(); resetWhen(); }
		if ( n === 'dentist' ) { resetWhen(); }
		if ( n === 'time' ) { fieldError( 'time', '' ); }
		paintSummary();
	} );

	var params = function () {
		var s = picked( 'service' );
		var p = picked( 'dentist' );
		return { service: s ? s.value : '', dentist: p && p.value !== 'any' ? p.value : '' };
	};

	var nextBanner = function ( next ) {
		if ( ! next ) { nextFree.hidden = true; return; }
		nextFree.hidden = false;
		nextFree.innerHTML = '<span>Earliest free: <strong>' + esc( next.label ) + '</strong></span><button type="button" data-jump="' + esc( next.date ) + '" data-time="' + esc( next.time ) + '">Take it</button>';
	};

	var loadDays = function () {
		var p = params();
		var key = p.service + '|' + p.dentist;
		if ( ! p.service || key === loadedKey ) { return; }
		loadedKey = key;
		daysBox.innerHTML = '<div class="lum-days__loading">Finding free days…</div>';
		cw.get( 'days', p ).then( function ( r ) {
			if ( ! r || ! r.days ) { daysBox.innerHTML = '<div class="lum-days__loading">Couldn\'t load days. Please call us.</div>'; return; }
			daysBox.innerHTML = r.days.map( function ( day ) {
				var tag = day.free ? day.free + ' free' : ( day.open ? 'Full' : 'Closed' );
				return '<button type="button" class="lum-day" role="option" aria-selected="false" data-day="' + esc( day.date ) + '"' + ( day.free ? '' : ' disabled' ) +
					' aria-label="' + esc( dayLabel( day.date ) + ', ' + tag ) + '"><small>' + esc( day.today ? 'Today' : day.dow ) + '</small><strong>' + esc( day.day ) + '</strong><i>' + esc( day.free ? tag : ( day.open ? 'Full' : day.month ) ) + '</i></button>';
			} ).join( '' );
			nextBanner( r.next );
			var keep = dateInput.value && $( '[data-day="' + dateInput.value + '"]:not(:disabled)', daysBox );
			var first = keep || $( '.lum-day:not(:disabled)', daysBox );
			if ( first ) {
				pickDay( first.getAttribute( 'data-day' ) );
			} else {
				timesBox.innerHTML = '<p class="lum-times__note">No free times in the next three weeks. Call us and we\'ll find one.</p>';
			}
		} ).catch( function () {
			loadedKey = '';
			daysBox.innerHTML = '<div class="lum-days__loading">Couldn\'t load days. Please try again.</div>';
		} );
	};

	var pickDay = function ( date, scrollTo ) {
		fieldError( 'date', '' );
		dateInput.value = date;
		$$( '.lum-day', daysBox ).forEach( function ( b ) {
			var on = b.getAttribute( 'data-day' ) === date;
			b.classList.toggle( 'is-on', on );
			b.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			if ( on && scrollTo ) { b.scrollIntoView( { block: 'nearest', inline: 'center', behavior: 'smooth' } ); }
		} );
		loadTimes( date );
		paintSummary();
	};

	var loadTimes = function ( date ) {
		timesBox.classList.add( 'is-loading' );
		var p = params();
		p.date = date;
		cw.get( 'times', p ).then( function ( r ) {
			timesBox.classList.remove( 'is-loading' );
			if ( dateInput.value !== date ) { return; }
			if ( ! r || r.code ) { timesBox.innerHTML = '<p class="lum-times__note">' + esc( r && r.message ? r.message : 'Couldn\'t load times.' ) + '</p>'; return; }
			var html = '';
			if ( r.note ) {
				html = '<p class="lum-times__note">' + esc( r.note ) + ( r.next ? ' <button type="button" data-jump="' + esc( r.next.date ) + '" data-time="' + esc( r.next.time ) + '">Next free: ' + esc( r.next.label ) + '</button>' : '' ) + '</p>';
			} else {
				[ [ 'morning', 'Morning' ], [ 'afternoon', 'Afternoon' ] ].forEach( function ( g ) {
					var list = r.times.filter( function ( t ) { return t.period === g[0]; } );
					if ( ! list.length ) { return; }
					html += '<div class="lum-times__group" role="group" aria-label="' + g[1] + '"><h3>' + g[1] + '</h3><div class="lum-times__list">';
					html += list.map( function ( t ) {
						return '<label class="lum-time"><input type="radio" name="time" value="' + esc( t.time ) + '" data-label="' + esc( t.label ) + '"' + ( t.free ? '' : ' disabled' ) + '><span>' + esc( t.label ) + ( t.free ? '' : '<span class="screen-reader-text"> (taken)</span>' ) + '</span></label>';
					} ).join( '' );
					html += '</div></div>';
				} );
			}
			timesBox.innerHTML = html;
			if ( wantTime ) {
				var want = $( 'input[name="time"][value="' + wantTime + '"]:not(:disabled)', timesBox );
				if ( want ) { want.checked = true; want.focus( { preventScroll: true } ); fieldError( 'time', '' ); }
				wantTime = '';
			}
			paintSummary();
		} ).catch( function () {
			timesBox.classList.remove( 'is-loading' );
			timesBox.innerHTML = '<p class="lum-times__note">Couldn\'t load times. Please try again.</p>';
		} );
	};

	/* If the site sends back an error (say the time was just taken), open the step it belongs to. */
	var sending = false;
	form.addEventListener( 'submit', function () { sending = true; }, true );
	if ( 'MutationObserver' in window ) {
		new MutationObserver( function () {
			var bad = sending && $( '.cw-f.has-error', form );
			if ( ! bad ) { return; }
			sending = false;
			var step = bad.closest( '[data-lum-step]' );
			var n = step ? +step.getAttribute( 'data-lum-step' ) : current;
			if ( n !== current ) {
				if ( n === 3 ) { loadedKey = ''; }
				show( n, false );
			}
		} ).observe( form, { subtree: true, attributes: true, attributeFilter: [ 'class' ] } );
	}

	/* After booking: an .ics file for any calendar app. */
	var pad = function ( n ) { return ( n < 10 ? '0' : '' ) + n; };
	var stamp = function ( dt ) {
		return dt.getUTCFullYear() + pad( dt.getUTCMonth() + 1 ) + pad( dt.getUTCDate() ) + 'T' + pad( dt.getUTCHours() ) + pad( dt.getUTCMinutes() ) + '00';
	};
	d.addEventListener( 'cw:sent', function ( e ) {
		if ( ! e.detail || e.detail.form !== 'appointment' ) { return; }
		var pl = e.detail.payload || {};
		var s = $( 'input[name="service"][value="' + pl.service + '"]', form );
		var mins = s ? +s.getAttribute( 'data-minutes' ) || 30 : 30;
		var dp = String( pl.date || '' ).split( '-' );
		var tp = String( pl.time || '' ).split( ':' );
		stepper.forEach( function ( li ) { li.classList.remove( 'is-on' ); li.classList.add( 'is-done' ); li.removeAttribute( 'aria-current' ); } );
		var h = $( '[data-lum-summary] h3', root );
		if ( h ) { h.textContent = 'You\'re booked in'; }
		if ( dp.length !== 3 || tp.length < 2 ) { return; }
		// Clinic times are local, so the file uses "floating" times that calendars read as the clinic's.
		var start = new Date( Date.UTC( +dp[0], +dp[1] - 1, +dp[2], +tp[0], +tp[1] ) );
		var end = new Date( start.getTime() + mins * 60000 );
		var title = 'Dental appointment: ' + ( s ? s.getAttribute( 'data-title' ) : 'Lumen Dental Studio' );
		var place = root.getAttribute( 'data-place' ) || '';
		var ics = [
			'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Lumen Dental Studio//Booking//EN', 'BEGIN:VEVENT',
			'UID:' + Date.now() + '@lumen-dental', 'DTSTAMP:' + stamp( new Date() ) + 'Z',
			'DTSTART:' + stamp( start ), 'DTEND:' + stamp( end ),
			'SUMMARY:' + title.replace( /[,;]/g, '\\$&' ), 'LOCATION:' + place.replace( /[,;]/g, '\\$&' ),
			'BEGIN:VALARM', 'TRIGGER:-PT2H', 'ACTION:DISPLAY', 'DESCRIPTION:' + title.replace( /[,;]/g, '\\$&' ), 'END:VALARM',
			'END:VEVENT', 'END:VCALENDAR'
		].join( '\r\n' );
		var done = $( '.cw-form__done', root );
		if ( ! done ) { return; }
		var a = d.createElement( 'a' );
		a.className = 'lum-cal';
		a.href = URL.createObjectURL( new Blob( [ ics ], { type: 'text/calendar' } ) );
		a.download = 'lumen-appointment.ics';
		a.innerHTML = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 10h18"/></svg>Add to calendar';
		done.appendChild( a );
	} );

	/* Start: tick anything the link asked for (?treatment= and ?with=) and jump ahead. */
	var wantS = root.getAttribute( 'data-want-service' );
	var wantD = root.getAttribute( 'data-want-dentist' );
	var start = 1;
	if ( wantS ) {
		var si = $( 'input[name="service"][data-slug="' + wantS + '"]', form );
		if ( si ) { si.checked = true; filterPeople(); start = 2; }
	}
	if ( wantD ) {
		var di = $( 'input[name="dentist"][data-slug="' + wantD + '"]', form );
		if ( di && ! di.closest( '.lum-person' ).hidden ) { di.checked = true; start = start === 2 ? 3 : start; }
	}
	paintSummary();
	if ( start > 1 ) { show( start, false ); }
} )();
