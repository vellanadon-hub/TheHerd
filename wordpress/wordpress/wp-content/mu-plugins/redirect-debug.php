<?php
header('X-HERD-DEBUG: mu-plugin-loaded');
error_log('HERD_DEBUG_FILE_LOADED');

add_filter('wp_redirect', function ($location, $status) {
    error_log(
        'WP_REDIRECT_DEBUG: ' . $status .
        ' Location=' . $location .
        ' Trace=' . wp_debug_backtrace_summary()
    );

    return $location;
}, PHP_INT_MAX, 2);
