<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<pre>";
echo "Session contents:\n";
print_r($_SESSION);
echo "\n\nPHP Info for sessions:\n";
print_r(session_get_cookie_params());
echo "\nSession ID: " . session_id();
echo "\nSession status: " . session_status();
echo "</pre>";
?>