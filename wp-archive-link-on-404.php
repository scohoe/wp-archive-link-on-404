<?php
/**
 * Plugin Name: Archive.org Link on 404
 * Plugin URI: https://github.com/archuletacounty/wp-archive-link-on-404
 * Description: Displays a link to an archive.org search for the missing URL on 404 pages.
 * Version: 1.0
 * Author: Archuleta County
 * Author URI: https://archuletacounty.org
 */

function archive_link_shortcode() {
    $requested_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    $archive_url = 'https://web.archive.org/web/' . $requested_url;
    return '<a href="' . esc_url( $archive_url ) . '" target="_blank">Search for this page on Archive.org</a>';
}
add_shortcode( 'archive_link', 'archive_link_shortcode' );

function archive_url_shortcode() {
    $requested_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
    return 'https://web.archive.org/web/' . $requested_url;
}
add_shortcode( 'archive_url', 'archive_url_shortcode' );