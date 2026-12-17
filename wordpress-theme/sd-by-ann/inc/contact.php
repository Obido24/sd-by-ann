<?php
/** Contact enquiries use WordPress mail, with production delivery explicitly gated. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function sdbyann_contact_mail_ready() {
	if ( 'local' === wp_get_environment_type() && 'sd-by-ann.local' === wp_parse_url( home_url(), PHP_URL_HOST ) ) { return true; }
	if ( ! defined( 'SD_BY_ANN_MAIL_READY' ) || true !== SD_BY_ANN_MAIL_READY || ! defined( 'SD_BY_ANN_TRANSACTIONAL_FROM_EMAIL' ) ) { return false; }
	$from = strtolower( (string) SD_BY_ANN_TRANSACTIONAL_FROM_EMAIL );
	$domain = substr( strrchr( $from, '@' ) ?: '', 1 );
	return (bool) is_email( $from ) && $domain && ! str_ends_with( $domain, '.local' ) && ! in_array( $domain, array( 'gmail.com', 'googlemail.com' ), true );
}

function sdbyann_contact_token() {
	$issued = (string) time();
	$random = wp_generate_password( 20, false, false );
	$payload = $issued . ':' . $random;
	return $payload . ':' . hash_hmac( 'sha256', $payload, wp_salt( 'auth' ) );
}

function sdbyann_contact_token_valid( $token ) {
	if ( ! is_string( $token ) || ! preg_match( '/^(\d{10}):([A-Za-z0-9]{20}):([a-f0-9]{64})$/D', $token, $parts ) ) { return false; }
	$age = time() - (int) $parts[1];
	return $age >= 2 && $age <= 2 * HOUR_IN_SECONDS && hash_equals( hash_hmac( 'sha256', $parts[1] . ':' . $parts[2], wp_salt( 'auth' ) ), $parts[3] );
}

function sdbyann_contact_flash( $message, $values = array(), $errors = array() ) {
	$key = bin2hex( random_bytes( 16 ) );
	set_transient( 'sdbyann_contact_flash_' . $key, array( 'message' => $message, 'values' => $values, 'errors' => $errors ), 5 * MINUTE_IN_SECONDS );
	wp_safe_redirect( add_query_arg( 'contact_result', $key, sdbyann_page_url( 'contact' ) ) . '#contact-feedback', 303 );
	exit;
}

function sdbyann_handle_contact_submission() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) { sdbyann_contact_flash( 'Please use the form to submit your enquiry.' ); }
	$post = wp_unslash( $_POST );
	$scalar = static function ( $key ) use ( $post ) { return isset( $post[ $key ] ) && is_string( $post[ $key ] ) ? $post[ $key ] : ''; };
	$name = sanitize_text_field( $scalar( 'name' ) );
	$email = sanitize_email( $scalar( 'email' ) );
	$subject = sanitize_key( $scalar( 'subject' ) );
	$message = sanitize_textarea_field( $scalar( 'message' ) );
	$values = array( 'name' => $name, 'email' => $email, 'subject' => $subject, 'message' => $message );
	if ( ! sdbyann_contact_mail_ready() ) { sdbyann_contact_flash( 'Email enquiries are currently unavailable. Please use the contact channels shown here.', $values ); }
	$nonce = isset( $post['_wpnonce'] ) && is_string( $post['_wpnonce'] ) ? $post['_wpnonce'] : '';
	$token = isset( $post['sdbyann_token'] ) && is_string( $post['sdbyann_token'] ) ? $post['sdbyann_token'] : '';
	if ( ! wp_verify_nonce( $nonce, 'sdbyann_contact' ) || ! sdbyann_contact_token_valid( $token ) ) {
		sdbyann_contact_flash( 'Please refresh the page and try again.', $values );
	}
	$used_key = 'sdbyann_contact_used_' . hash( 'sha256', $token );
	if ( get_transient( $used_key ) ) { sdbyann_contact_flash( 'This enquiry was already submitted. Please refresh the page before trying again.' ); }
	$ip = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '' );
	$rate_key = 'sdbyann_contact_rate_' . hash_hmac( 'sha256', $ip, wp_salt( 'auth' ) );
	$attempts = (int) get_transient( $rate_key );
	if ( $attempts >= 12 ) { sdbyann_contact_flash( 'Please wait a while before trying again.', $values ); }
	set_transient( $rate_key, $attempts + 1, 15 * MINUTE_IN_SECONDS );
	if ( ! empty( $post['website'] ) ) { sdbyann_contact_flash( 'We could not accept this enquiry. Please use the contact channels shown here.' ); }
	$errors = array();
	if ( '' === $name || strlen( $name ) > 100 ) { $errors['name'] = true; }
	if ( ! is_email( $email ) || strlen( $email ) > 254 || preg_match( '/[\r\n]/', $scalar( 'email' ) ) ) { $errors['email'] = true; }
	$subjects = array( 'product' => 'Product enquiry', 'order' => 'Order enquiry', 'other' => 'Other enquiry' );
	if ( ! isset( $subjects[ $subject ] ) ) { $errors['subject'] = true; }
	if ( '' === $message || strlen( $message ) > 3000 ) { $errors['message'] = true; }
	if ( $errors ) { sdbyann_contact_flash( 'Please complete the highlighted fields with valid information.', $values, $errors ); }
	set_transient( $used_key, 1, 2 * HOUR_IN_SECONDS );
	$body = "Name: {$name}\nEmail: {$email}\nSubject: {$subjects[$subject]}\n\nMessage:\n{$message}\n";
	$headers = array( 'Content-Type: text/plain; charset=UTF-8', 'Reply-To: ' . $email );
	if ( 'local' !== wp_get_environment_type() ) {
		$headers[] = 'From: SD By Ann <' . SD_BY_ANN_TRANSACTIONAL_FROM_EMAIL . '>';
	}
	$accepted = wp_mail( 'sdbyann@gmail.com', 'SD By Ann — ' . $subjects[ $subject ], $body, $headers );
	if ( ! $accepted ) {
		delete_transient( $used_key );
		sdbyann_contact_flash( 'We could not accept your enquiry. Please use the contact channels shown here.', $values );
	}
	sdbyann_contact_flash( 'Thank you. Your enquiry has been accepted by the site.' );
}
add_action( 'admin_post_nopriv_sdbyann_contact', 'sdbyann_handle_contact_submission' );
add_action( 'admin_post_sdbyann_contact', 'sdbyann_handle_contact_submission' );
