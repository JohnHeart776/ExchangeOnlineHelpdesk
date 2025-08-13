<?php
require_once __DIR__ . '/../../src/bootstrap.php';

Login::requireLogin();

// Validate input
if (!isset($_GET['term'])) {
	http_response_code(400);
	die('Kein Benutzer angegeben.');
}
$term = trim((string)$_GET['term']);

// Basic input hardening: limit length and only allow email or GUID
if (strlen($term) > 320) { // longer than max email length
	http_response_code(400);
	die('Ungültiger Parameter.');
}

$user = null;
if (filter_var($term, FILTER_VALIDATE_EMAIL)) {
	$user = UserController::searchOneBy('Upn', $term);
} elseif (preg_match('/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/', $term)) {
	$user = new User($term);
} else {
	// Do not try fuzzy lookups with unvalidated terms
	http_response_code(400);
	die('Ungültiger Parameter.');
}

if (!$user) {
	http_response_code(404);
	die('Nicht gefunden');
}

$userImage = $user->getUserImage();
if (!$userImage || !$userImage->hasPhoto()) {
	// Fallback: 404 to avoid leaking user enumeration via images
	http_response_code(404);
	die('Nicht gefunden');
}

$data = $userImage->getPhotoDecoded();
if ($data === null || $data === '' ) {
	http_response_code(404);
	die('Nicht gefunden');
}

header('Content-Type: image/jpeg');
header('Content-Length: ' . strlen($data));
header('Cache-Control: public, max-age=2592000');
header('X-Content-Type-Options: nosniff');
echo $data;
exit;
