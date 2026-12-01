/* RM24 Product Tab Optimizer – settings page */
jQuery( function ( $ ) {
	var $heading = $( '#rm24-pto-preview-heading' );

	function preview() {
		$heading.css( {
			'font-size': ( parseInt( $( '#rm24-pto-font-size' ).val(), 10 ) || 18 ) + 'px',
			color: $( '#rm24-pto-text-color' ).val() || '#0f2733',
			'border-bottom-color': $( '#rm24-pto-border-color' ).val() || '#e6f6f9'
		} );
		$( '.rm24-pto-preview' ).toggleClass( 'is-off', ! $( '#rm24-pto-style' ).is( ':checked' ) );
	}

	$( '.rm24-pto-color' ).wpColorPicker( {
		change: function ( event, ui ) {
			$( event.target ).val( ui.color.toString() );
			preview();
		},
		clear: preview
	} );
	$( '#rm24-pto-font-size' ).on( 'input change', preview );
	$( '#rm24-pto-style' ).on( 'change', preview );
	$( '#rm24-pto-heading' ).on( 'change', function () {
		$( '.rm24-pto-custom-row' ).prop( 'hidden', 'custom' !== this.value );
	} );
	preview();
} );
