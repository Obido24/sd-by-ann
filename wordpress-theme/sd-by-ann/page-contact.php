<?php
/** The approved Contact composition with a progressively enhanced enquiry form. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$flash = array();
$flash_key = isset( $_GET['contact_result'] ) && is_string( $_GET['contact_result'] ) ? sanitize_text_field( wp_unslash( $_GET['contact_result'] ) ) : '';
if ( preg_match( '/^[a-f0-9]{32}$/D', $flash_key ) ) {
  $flash = (array) get_transient( 'sdbyann_contact_flash_' . $flash_key );
  delete_transient( 'sdbyann_contact_flash_' . $flash_key );
}
$values = (array) ( $flash['values'] ?? array() );
$errors = (array) ( $flash['errors'] ?? array() );
$local_capture = 'local' === wp_get_environment_type() && 'sd-by-ann.local' === wp_parse_url( home_url(), PHP_URL_HOST );
get_header();
?>
<main id="main" class="sd-supporting sd-contact">
  <header class="page-hero"><div class="container"><p class="eyebrow">Connect with SD By Ann</p><h1>Contact</h1><p class="lead">Visit the shop or connect with us through our confirmed social channels.</p></div></header>
  <section class="section"><div class="container contact-grid">
    <div class="contact-information">
      <section><p class="eyebrow">The location</p><h2>Visit Us</h2><address>Block 20, Shop 25,<br>Dutse-PE Model Market,<br>by Army Estate,<br>Kubwa, Abuja FCT,<br>Nigeria</address></section>
      <section><p class="eyebrow">Stay connected</p><h2>Connect With Us</h2><ul class="contact-list"><li><span>Instagram</span><a href="https://instagram.com/sdbyann" aria-label="Instagram @sdbyann">@sdbyann</a></li><li><span>TikTok</span><a href="https://tiktok.com/@sdbyann" aria-label="TikTok @sdbyann">@sdbyann</a></li><li><span>YouTube</span><a href="https://youtube.com/@sdbyann" aria-label="YouTube @sdbyann">@sdbyann</a></li><li><span>Facebook</span><span>Serenity Design By Ann</span></li></ul></section>
    </div>
    <div class="contact-form-shell"><p class="eyebrow">An enquiry</p><h2>Send Us a Message</h2><p id="contact-form-note"><?php if ( $local_capture ) : ?>This local preview captures enquiries for testing but does not deliver them to the SD By Ann inbox. Please use a contact channel shown here for a reply.<?php elseif ( ! sdbyann_contact_mail_ready() ) : ?>Email enquiries are currently unavailable. Please use a contact channel shown here for a reply.<?php else : ?>Send us a message about a piece or an order.<?php endif; ?></p>
      <form id="contact-form" class="form-grid" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" aria-describedby="contact-form-note">
        <input type="hidden" name="action" value="sdbyann_contact">
        <?php wp_nonce_field( 'sdbyann_contact' ); ?>
        <input type="hidden" name="sdbyann_token" value="<?php echo esc_attr( sdbyann_contact_token() ); ?>">
        <div class="sr-only" aria-hidden="true"><label for="contact-website">Leave this field empty</label><input id="contact-website" name="website" tabindex="-1" autocomplete="off"></div>
        <?php if ( ! empty( $flash['message'] ) ) : ?><p id="contact-feedback" class="status-message field--full" data-contact-status role="status" aria-live="polite" tabindex="-1"><?php echo esc_html( $flash['message'] ); ?></p><?php endif; ?>
        <div class="field field--full"><label for="contact-name">Name <span aria-hidden="true">*</span></label><input id="contact-name" name="name" required autocomplete="name" maxlength="100" value="<?php echo esc_attr( $values['name'] ?? '' ); ?>" <?php echo isset( $errors['name'] ) ? 'aria-invalid="true" aria-describedby="contact-feedback"' : ''; ?>></div>
        <div class="field field--full"><label for="contact-email">Email <span aria-hidden="true">*</span></label><input id="contact-email" name="email" type="email" required autocomplete="email" maxlength="254" value="<?php echo esc_attr( $values['email'] ?? '' ); ?>" <?php echo isset( $errors['email'] ) ? 'aria-invalid="true" aria-describedby="contact-feedback"' : ''; ?>></div>
        <div class="field field--full"><label for="contact-subject">Subject <span aria-hidden="true">*</span></label><select id="contact-subject" name="subject" required <?php echo isset( $errors['subject'] ) ? 'aria-invalid="true" aria-describedby="contact-feedback"' : ''; ?>><option value="">Select a subject</option><option value="product" <?php selected( $values['subject'] ?? '', 'product' ); ?>>Product enquiry</option><option value="order" <?php selected( $values['subject'] ?? '', 'order' ); ?>>Order enquiry</option><option value="other" <?php selected( $values['subject'] ?? '', 'other' ); ?>>Other enquiry</option></select></div>
        <div class="field field--full"><label for="contact-message">Message <span aria-hidden="true">*</span></label><textarea id="contact-message" name="message" rows="6" required maxlength="3000" <?php echo isset( $errors['message'] ) ? 'aria-invalid="true" aria-describedby="contact-feedback"' : ''; ?>><?php echo esc_textarea( $values['message'] ?? '' ); ?></textarea></div>
        <div class="field field--full"><button class="button" type="submit" <?php disabled( ! sdbyann_contact_mail_ready() ); ?>>Send Message</button></div>
      </form>
    </div>
  </div></section>
</main>
<?php get_footer(); ?>
