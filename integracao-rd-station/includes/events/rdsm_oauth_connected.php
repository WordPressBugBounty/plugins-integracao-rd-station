<?php


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once(RDSM_SRC_DIR . '/entities/rdsm_user_credentials.php');
require_once(RDSM_SRC_DIR . '/events/rdsm_events_interface.php');

class RDSMOauthConnected implements RDSMEventsInterface {
  public function register_hooks() {
    add_action('wp_ajax_rd-persist-tokens', array($this, 'persist_tokens'), 1);
  }

  public static function persist_tokens() {
    RDSMSecurityHelper::verify_admin_ajax( 'rd-persist-tokens-nonce', 'rd_persist_tokens_nonce' );

    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce validado em verify_admin_ajax().
    if (!isset($_POST['accessToken']) || !isset($_POST['refreshToken'])) {
      wp_die('0', 400);
    }

    // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce validado em verify_admin_ajax().
    $access_token_value = sanitize_text_field(wp_unslash($_POST['accessToken']));
    // phpcs:ignore WordPress.Security.NonceVerification.Missing,WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Nonce validado em verify_admin_ajax(); o token é sanitizado e validado em validate_refresh_token().
    $refresh_token_value = RDSMSecurityHelper::validate_refresh_token(wp_unslash($_POST['refreshToken']));

    if (false === $refresh_token_value) {
      wp_die( esc_html__( 'Formato de refreshToken inválido', 'integracao-rd-station' ), '', array( 'response' => 400 ) );
    }

    $user_credentials = new RDSMUserCredentials($access_token_value, $refresh_token_value);

    $user_credentials->save_access_token($access_token_value);
    $user_credentials->save_refresh_token($refresh_token_value);

    wp_die('1');
  }
}
