/* LateTally Federal Tax Penalty Calculator: the form's behavior. The math is assets/irs-late-engine.js (the same engine as the free
   calculator at simpletoolshop.com, tested against IRC 6651 and 6601 and Treas. Reg. 301.6651-1). Runs in the visitor's browser;
   nothing is saved or sent anywhere. */
( function () {
	'use strict';
	var MONTHS = [ 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' ];
	var money = function ( n, d ) {
		d = d === undefined ? 2 : d;
		return n.toLocaleString( 'en-US', { style: 'currency', currency: 'USD', minimumFractionDigits: d, maximumFractionDigits: d } );
	};
	var long = function ( s ) { var p = s.split( '-' ).map( Number ); return MONTHS[ p[ 1 ] - 1 ] + ' ' + p[ 2 ] + ', ' + p[ 0 ]; };
	var short = function ( s ) { var p = s.split( '-' ).map( Number ); return MONTHS[ p[ 1 ] - 1 ].slice( 0, 3 ) + ' ' + p[ 2 ]; };
	var pad = function ( n ) { return String( n ).padStart( 2, '0' ); };
	var today = function () { var t = new Date(); return t.getFullYear() + '-' + pad( t.getMonth() + 1 ) + '-' + pad( t.getDate() ); };

	function setup( box, E ) {
		var cfg = {};
		try { cfg = JSON.parse( box.getAttribute( 'data-latetally' ) || '{}' ) || {}; } catch ( e ) { cfg = {}; }
		var doc = box.ownerDocument;
		var q = function ( sel ) { return box.querySelector( sel ); };
		var f = function ( name ) { return box.querySelector( '[name="' + name + '"]' ); };
		var num = function ( name ) { var el = f( name ), v = el ? parseFloat( el.value ) : NaN; return isFinite( v ) ? v : null; };
		var el = function ( tag, cls, kids ) {
			var e = doc.createElement( tag );
			if ( cls ) e.className = cls;
			[].concat( kids === undefined ? [] : kids ).forEach( function ( k ) { e.append( k ); } );
			return e;
		};
		var stat = function ( k, v, win ) { return el( 'div', win ? 'latetally-win' : '', [ el( 'dt', '', k ), el( 'dd', '', v ) ] ); };
		var lastRate = Math.round( E.RATES[ E.RATES.length - 1 ][ 1 ] * 100 );
		var monthsBox = q( '.latetally-months-box' );

		if ( ! f( 'asOf' ).value ) f( 'asOf' ).value = today();

		function render() {
			var taxShown = num( 'taxShown' );
			var inp = {
				year: Number( f( 'year' ).value ), taxShown: taxShown, paidOnTime: Math.max( 0, num( 'paidOnTime' ) || 0 ),
				extension: f( 'extension' ).checked, filed: f( 'filed' ).value, asOf: f( 'asOf' ).value,
				payments: [ 0, 1, 2, 3 ].map( function ( i ) { return { date: f( 'd' + i ).value, amount: num( 'a' + i ) || 0 }; } ),
			};
			var rel = q( '.latetally-relief' );
			var clear = function ( msg ) {
				q( '.latetally-stats' ).replaceChildren(); q( '.latetally-summary' ).textContent = msg; q( '.latetally-advice' ).textContent = '';
				q( '.latetally-note' ).textContent = ''; rel.hidden = true;
				if ( monthsBox ) { monthsBox.hidden = true; q( '.latetally-months' ).replaceChildren(); }
			};
			if ( taxShown === null || taxShown < 0 ) return clear( 'Enter the total tax on the return to see the penalties and interest.' );
			if ( ! E.valid( inp.asOf ) ) return clear( 'Pick the date to figure everything as of.' );
			var r = E.compute( inp );
			if ( ! r.ok ) return clear( 'Check the dates entered.' );
			var Y = r.dates;
			var penalties = r.ftfCharged + r.ftpCharged;

			q( '.latetally-stats' ).replaceChildren( stat( 'Penalties + interest', money( r.totalCharges ), true ),
				stat( 'Late-filing penalty', money( r.ftf ) ), stat( 'Late-payment penalty', money( r.ftp ) ), stat( 'Interest', money( r.interest ) ),
				stat( 'Total still owed', money( r.stillOwed ) ) );

			var asOf = long( inp.asOf );
			var summary;
			if ( r.balance === 0 ) {
				summary = 'No penalty: ' + money( r.timely, 0 ) + ' was paid by ' + long( Y.onTime ) + ', which covers the ' + money( taxShown, 0 ) + ' tax on the return' +
					( r.timely > taxShown ? ', so a refund of about ' + money( r.timely - taxShown, 0 ) + ' is due once the return is filed.' : '. Filing late costs nothing when nothing is owed.' );
			} else {
				var fileTxt = r.notFiled
					? ( r.ftfMonths ? 'the return isn\'t filed, ' + ( r.ftfMonths >= 5 ? '5 or more months' : r.ftfMonths + ( r.ftfMonths === 1 ? ' month' : ' months' ) ) + ' past the ' + ( inp.extension ? 'extended ' : '' ) + 'due date' : 'the return isn\'t late yet (due ' + long( inp.extension ? Y.extOnTime : Y.onTime ) + ')' )
					: ( r.ftfMonths ? 'the return was filed ' + long( inp.filed ) + ', ' + r.ftfMonths + ' month' + ( r.ftfMonths === 1 ? '' : 's' ) + ' late' : 'the return was filed on time' );
				var payTxt = r.paidInFull ? 'the ' + money( r.balance, 0 ) + ' balance was paid in full by ' + long( r.paidInFull ) : money( Math.max( 0, r.balance - r.latePaid ), 0 ) + ' of the ' + money( r.balance, 0 ) + ' balance is still unpaid';
				summary = 'As of ' + asOf + ', ' + fileTxt + ', and ' + payTxt + '. That adds ' + money( penalties ) + ' in penalties and ' + money( r.interest ) + ' in interest' +
					( r.stillOwed > 0 ? ', for ' + money( r.stillOwed ) + ' owed if the return is ' + ( r.notFiled ? 'filed and ' : '' ) + 'paid on ' + asOf + '.' : '. The payments cover it all.' );
				if ( r.harbor ) summary += ' Because at least 90% of the tax was paid by ' + long( Y.onTime ) + ', the return was filed by ' + long( Y.extOnTime ) + ' under the extension, and the rest was paid with it, there\'s no late-payment penalty: only interest on the part paid late.';
				if ( r.minApplies && r.minAmount > r.ftfNet ) summary += ' The late-filing penalty is the ' + money( r.minAmount ) + ' minimum because the return is more than 60 days late.';
			}
			q( '.latetally-summary' ).textContent = summary;

			// What another month of waiting costs.
			var advice = '';
			if ( r.balance > 0 && r.stillOwed > 0 ) {
				var next = E.compute( Object.assign( {}, inp, { asOf: E.ds( E.addMonths( inp.asOf, 1 ) ), filed: r.notFiled ? '' : inp.filed } ) );
				var more = next.ok ? next.totalCharges - r.totalCharges : 0;
				if ( r.notFiled && r.ftfMonths < 5 ) advice = 'File now, even without full payment: the late-filing penalty grows 4.5% of the balance a month until filing, against 0.5% for paying late. Another month adds about ' + money( more ) + '.';
				else if ( r.notFiled ) advice = 'File now. The late-filing penalty is at its maximum, but another month still adds about ' + money( more ) + ' in late-payment penalty and interest.';
				else advice = 'Each month the balance stays unpaid adds about ' + money( more ) + ' in late-payment penalty and interest.' + ( r.ftfMonths === 0 ? ' The return was filed on time, so an IRS payment plan would cut the late-payment penalty to 0.25% a month (not shown here).' : '' );
			}
			q( '.latetally-advice' ).textContent = advice;

			var clean = f( 'clean' );
			if ( cfg.showRelief && clean && clean.checked && penalties > 0 ) {
				var z = E.compute( Object.assign( {}, inp, { noPenalties: true } ) );
				rel.textContent = r.year >= 2025
					? 'Automatic Exemption from Penalty: for 2025 returns and later, the IRS says it won\'t assess the failure-to-file or failure-to-pay penalty when the 3 prior years were filed and paid on time. If that applies, it\'s interest only: ' + money( z.interest ) + ' instead of ' + money( r.totalCharges ) + ' in penalties and interest, plus any tax still unpaid.'
					: 'First Time Abate: with a clean record for the 3 prior years, the taxpayer can ask the IRS to remove both penalties (phone, or Form 843). If granted, the interest on the penalties comes off too, leaving ' + money( z.interest ) + ' of interest instead of ' + money( r.totalCharges ) + ' in penalties and interest.';
				rel.hidden = false;
			} else rel.hidden = true;

			if ( monthsBox ) {
				var rows = r.months.filter( function ( m ) { return m.ftp > 0 || m.ftf > 0; } );
				var tr = function ( cells, head ) { return el( 'tr', '', cells.map( function ( c, i ) { return el( head ? 'th' : 'td', i ? 'latetally-num' : '', c ); } ) ); };
				q( '.latetally-months' ).replaceChildren.apply( q( '.latetally-months' ), rows.length ? [
					el( 'thead', '', tr( [ 'Period', 'Unpaid tax', 'Late payment', 'Late filing' ], true ) ),
					el( 'tbody', '', rows.map( function ( m ) { return tr( [ short( m.start ) + ' – ' + short( m.end ) + ', ' + m.end.slice( 0, 4 ), money( m.base, 0 ), money( m.ftp ), money( m.ftf ) ] ); } ) ),
					el( 'tfoot', '', tr( [ el( 'strong', '', 'Total' ), '', el( 'strong', '', money( r.ftp ) ), el( 'strong', '', money( r.ftfNet ) ) ] ) ),
				] : [] );
				monthsBox.hidden = ! rows.length;
			}
			var notes = [];
			if ( r.minApplies && r.minAmount > r.ftfNet ) notes.push( 'Late filing raised from ' + money( r.ftfNet ) + ' to the ' + money( r.minAmount ) + ' minimum (more than 60 days late).' );
			notes.push( 'Interest compounds daily at each quarter\'s IRS underpayment rate (' + Math.round( E.rateOn( E.dn( inp.asOf ) ) * 100 ) + '% on ' + asOf + '). It leaves out interest on the late-payment penalty, which the IRS charges only after a notice goes unpaid 21 days.' );
			if ( r.rateAssumed ) notes.push( 'Rates after ' + long( E.RATES_KNOWN_THROUGH ) + ' aren\'t set yet; ' + lastRate + '% is assumed to continue.' );
			if ( r.ignored ) notes.push( r.ignored + ' payment' + ( r.ignored === 1 ? ' is' : 's are' ) + ' dated after ' + asOf + ' and left out.' );
			if ( inp.extension && r.balance > 0 ) notes.push( 'With an extension, late-filing months count from October 15; late-payment months still count from April 15.' );
			q( '.latetally-note' ).textContent = notes.join( ' ' );
		}

		box.querySelectorAll( 'input, select' ).forEach( function ( x ) {
			x.addEventListener( 'input', render );
			x.addEventListener( 'change', render );
		} );
		render();
	}

	function init( doc, engine ) {
		var E = engine || ( doc.defaultView && doc.defaultView.IrsLateEngine );
		if ( ! E ) return;
		doc.querySelectorAll( '[data-latetally]' ).forEach( function ( box ) {
			if ( box.getAttribute( 'data-latetally-ready' ) ) return;
			box.setAttribute( 'data-latetally-ready', '1' );
			setup( box, E );
		} );
	}

	if ( typeof module === 'object' && module.exports ) {
		module.exports = { init: init };
	} else if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function () { init( document ); } );
	} else {
		init( document );
	}
} )();
