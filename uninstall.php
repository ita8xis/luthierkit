<?php
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/*
 * LuthierKit intentionally does not delete user-created content on uninstall.
 * This protects service and quote records from accidental data loss.
 */
