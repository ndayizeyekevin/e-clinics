<?php
session_start();
/**
 * Returns true if we can fetch headers from google.com
 */
function isOnline(): bool
{
    return (bool) @get_headers('https://www.google.com');
}

// Usage:
if (!isOnline()) {
    $_SESSION['registration_status'] = [
        'type' => 'error',
        'message' => "Connection timed out. Please reconnect to the internet and try again."
    ];
    header('Location: ./');
} else {
    $_SESSION['registration_status'] = [
        'type' => 'success',
        'message' => "You are connected to internet."
    ];
    header('Location: ./');
}


?>