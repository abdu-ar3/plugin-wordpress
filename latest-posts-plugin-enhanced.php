<?php
/**
 * Plugin Name: Latest Posts Plugin Enhanced
 * Description: Menampilkan daftar postingan terbaru dengan thumbnail, excerpt, dan label "Baru".
 * Version: 2.0
 * Author: Custom Developer
 */

if ( ! defined( 'ABSPATH' ) ) exit;

require_once plugin_dir_path( __FILE__ ) . 'class-latest-posts.php';
require_once plugin_dir_path( __FILE__ ) . 'admin-settings.php';

function lpp_register_shortcode() {
    $latest_posts = new Latest_Posts();
    add_shortcode( 'latest_posts', [ $latest_posts, 'render_latest_posts' ] );
}
add_action( 'init', 'lpp_register_shortcode' );
