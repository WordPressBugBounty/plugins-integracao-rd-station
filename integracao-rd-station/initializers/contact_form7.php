<?php


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rdsm_initialize_contact_form7() {
  $setup = new RDCustomPostType('rdcf7');
  $setup->acronym = 'CF7';
  $setup->name = 'Contact Form 7';
  $setup->plugin_path = 'contact-form-7/wp-contact-form-7.php';
  $setup->init();
}

rdsm_initialize_contact_form7();
