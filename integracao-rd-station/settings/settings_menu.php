<?php


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', 'rdsm_settings_menu' );
function rdsm_settings_menu() {
  global $rdsm_settings_page;

  $rdsm_settings_page = add_options_page(
    __('RD Station Settings', 'integracao-rd-station'),
    __('RD Station Settings', 'integracao-rd-station'),
    'manage_options',
    'rdstation-settings-page',
    'rdsm_settings_page_callback'
  );
}
