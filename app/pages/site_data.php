<?php
if (!defined('APP_RUNNING')) {
    http_response_code(403);
    exit;
}
require_login();
header('Content-Type: application/json; charset=UTF-8');
echo json_encode(site_products(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
