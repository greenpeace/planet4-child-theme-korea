<?php

/**
* Additional code for the child theme goes in here.
*/

add_action('wp_enqueue_scripts', 'enqueue_child_styles', 99);
function enqueue_child_styles() {
  $css_creation = filectime(get_stylesheet_directory() . '/style.css');

  wp_enqueue_style('child-style', get_stylesheet_directory_uri() . '/style.css', [], $css_creation);
}

add_filter('ep_config_mapping', function($mapping) {
  if (isset($mapping['settings']['analysis']['analyzer']['default'])) {
    $mapping['settings']['analysis']['analyzer']['default'] = array(
      'type' => 'cjk',
    );
  }

  // Remove the unused Snowball stemmer/stopword filters that cause the error
  unset($mapping['settings']['analysis']['filter']['ewp_snowball']);
  unset($mapping['settings']['analysis']['filter']['ewp_stop']);

  return $mapping;
});
