<?php
add_filter('wp_redirect', function ($location, $status) {
    error_log(
        'WP_REDIRECT_DEBUG: Status=' . $status .
        ' Location=' . $location .
        ' Trace=' . wp_debug_backtrace_summary()
    );

    return $location;
}, PHP_INT_MAX, 2);