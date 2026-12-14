<?php


if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function rdsm_initialize_gravity_forms() {
  $setup = new RDCustomPostType('rdgf');
  $setup->acronym = 'GF';
  $setup->name = 'Gravity Forms';
  $setup->plugin_path = 'gravityforms/gravityforms.php';
  $setup->init();
}

rdsm_initialize_gravity_forms();
