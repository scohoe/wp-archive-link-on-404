<?php
/**
 * Plugin Name: Archive.org Link on 404
 * Plugin URI: https://github.com/scohoe/wp-archive-link-on-404
 * Description: Displays a link to an archive.org search for the missing URL on 404 pages.
 * Version: 1.0
 * Author: Scott Hoenes
 * Author URI: https://scohoe.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

function archive_link_shortcode() {
    global $wp;
    $requested_url = home_url( add_query_arg( array(), $wp->request ) );
    $archive_url = 'https://web.archive.org/web/' . $requested_url;
    return '<a href="' . esc_url( $archive_url ) . '" target="_blank">Search for this page on Archive.org</a>';
}
add_shortcode( 'archive_link', 'archive_link_shortcode' );

function archive_url_shortcode() {
    global $wp;
    $requested_url = home_url( add_query_arg( array(), $wp->request ) );
    return 'https://web.archive.org/web/' . $requested_url;
}
add_shortcode( 'archive_url', 'archive_url_shortcode' );