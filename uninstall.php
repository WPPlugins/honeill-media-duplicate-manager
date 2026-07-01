<?php
/**
 * Runs when the plugin is deleted from the WordPress admin.
 * Removes all options, cached usage transients, and per-attachment bookkeeping meta.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

// Options.
$honeill_options = array(
    'honeill_visual_distance',
    'honeill_batch_size',
    'honeill_deep_usage',
    'honeill_delete_mode',
    'honeill_ignored_signatures',
);

foreach ($honeill_options as $honeill_option) {
    delete_option($honeill_option);
}

// Per-attachment meta written by the plugin.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time cleanup on uninstall using fixed, hardcoded meta keys.
$wpdb->query(
    "DELETE FROM {$wpdb->postmeta}
    WHERE meta_key IN ('_honeill_sha256', '_honeill_visual_hash', '_honeill_visual_skipped', '_honeill_scanned_at')"
);

// Cached usage transients.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching -- One-time cleanup on uninstall; deletes this plugin's transient option rows by fixed prefix.
$wpdb->query(
    "DELETE FROM {$wpdb->options}
    WHERE option_name LIKE '\_transient\_honeill\_usage\_%'
        OR option_name LIKE '\_transient\_timeout\_honeill\_usage\_%'"
);
