<?php

defined( 'ABSPATH' ) || exit;

function sr_handle_dream_builder_submission() {
	check_ajax_referer( 'sr_dream_builder_nonce', 'nonce' );

	$interests = isset( $_POST['interests'] ) ? array_map( 'sanitize_text_field', (array) wp_unslash( $_POST['interests'] ) ) : array();
	$pace      = isset( $_POST['pace'] ) ? sanitize_text_field( wp_unslash( $_POST['pace'] ) ) : '';
	$party     = isset( $_POST['party'] ) ? sanitize_text_field( wp_unslash( $_POST['party'] ) ) : '';
	$arrival   = isset( $_POST['arrival'] ) ? sanitize_text_field( wp_unslash( $_POST['arrival'] ) ) : '';
	$duration  = isset( $_POST['duration'] ) ? sanitize_text_field( wp_unslash( $_POST['duration'] ) ) : '';
	$name      = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$whatsapp  = isset( $_POST['whatsapp'] ) ? sanitize_text_field( wp_unslash( $_POST['whatsapp'] ) ) : '';
	$notes     = isset( $_POST['notes'] ) ? sanitize_textarea_field( wp_unslash( $_POST['notes'] ) ) : '';

	if ( empty( $name ) || empty( $email ) || ! is_email( $email ) ) {
		wp_send_json_error( array(
			'message' => __( 'Please provide your name and a valid email address.', 'sanderreisen' ),
		), 400 );
	}

	$to      = sr_option( 'sr_email', get_option( 'admin_email' ) );
	$subject = sprintf( '[Sander Reisen] New Tailor-Made Inquiry from %s', $name );

	$body  = "New Dream Builder Quiz Inquiry — Sander Reisen Sri Lanka\n";
	$body .= "========================================================\n\n";
	$body .= "Name: {$name}\n";
	$body .= "Email: {$email}\n";
	$body .= "WhatsApp / Phone: {$whatsapp}\n\n";
	$body .= "1. Inspiration / Interests: " . ( ! empty( $interests ) ? implode( ', ', $interests ) : 'Not specified' ) . "\n";
	$body .= "2. Travel Pace: " . ( $pace ?: 'Not specified' ) . "\n";
	$body .= "3. Travel Party: " . ( $party ?: 'Not specified' ) . "\n";
	$body .= "4. Arrival Month / Year: " . ( $arrival ?: 'Flexible' ) . "\n";
	$body .= "5. Duration: " . ( $duration ?: 'Not specified' ) . "\n";
	if ( ! empty( $notes ) ) {
		$body .= "\nAdditional Notes:\n{$notes}\n";
	}

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	$wa_num  = preg_replace( '/[^0-9]/', '', sr_option( 'sr_whatsapp', '+94777615974' ) );
	$wa_text = rawurlencode( "Hello Bonny / Sander Reisen! My name is {$name}. I'd love a tailor-made Sri Lanka itinerary.\nInterests: " . implode( ', ', $interests ) . "\nPace: {$pace}\nParty: {$party}\nArrival: {$arrival} ({$duration})" );
	$wa_url  = "https://wa.me/{$wa_num}?text={$wa_text}";

	wp_send_json_success( array(
		'sent'        => (bool) $sent,
		'whatsappUrl' => $wa_url,
		'message'     => __( 'Thank you! Bonny Sudusinghe will personally review your preferences and prepare your free, non-binding itinerary proposal.', 'sanderreisen' ),
		'message_de'  => 'Vielen Dank! Bonny Sudusinghe prüft Ihre Wünsche persönlich und erstellt Ihr kostenloses & unverbindliches Angebot.',
	) );
}
add_action( 'wp_ajax_sr_submit_dream_builder', 'sr_handle_dream_builder_submission' );
add_action( 'wp_ajax_nopriv_sr_submit_dream_builder', 'sr_handle_dream_builder_submission' );
