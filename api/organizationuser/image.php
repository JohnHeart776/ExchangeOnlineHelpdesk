<?php
require_once __DIR__ . '/../../src/bootstrap.php';

Login::requireLogin();

// Validate input
if (!isset($_GET['term'])) {
	http_response_code(400);
	die('Kein Benutzer angegeben.');
}
$term = trim((string)$_GET['term']);

if (strlen($term) > 320) {
	http_response_code(400);
	die('Ungültiger Parameter.');
}

$ouser = null;
if (filter_var($term, FILTER_VALIDATE_EMAIL)) {
	$ouser = OrganizationUserController::searchBy('UserPrincipalName', $term, true);
} elseif (preg_match('/^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$/', $term)) {
	$ouser = new OrganizationUser($term);
} else {
	http_response_code(400);
	die('Ungültiger Parameter.');
}

if (!$ouser) {
	http_response_code(404);
	die('Nicht gefunden');
}

if (!$ouser->hasPhoto()) {
	$localPart = explode('@', $term)[0] ?? '';
	$parts = preg_split('/[\.\-_]+/', $localPart);

	if (count($parts) >= 2) {
		$firstName = ucfirst($parts[0]);
		$lastName = ucfirst($parts[1]);
	} elseif (strlen($localPart) >= 2) {
		$firstName = strtoupper($localPart[0]);
		$lastName = strtoupper($localPart[1]);
	} else {
		$firstName = 'John';
		$lastName = 'Doe';
	}

	$fullName = "$firstName $lastName";
	$bgColor = substr(md5($fullName), 0, 6);
	$textColor = 'ffffff';

	$url = 'https://ui-avatar.com/api/?name=' . urlencode($fullName) . "&background={$bgColor}&color={$textColor}";
	header('Cache-Control: public, max-age=3600');
	header('X-Content-Type-Options: nosniff');
	header("Location: $url", true, 302);
	exit;
}

$data = $ouser->getPhotoDecoded();
if ($data === null || $data === '') {
	http_response_code(404);
	die('Nicht gefunden');
}

header('Content-Type: image/jpeg');
header('Content-Length: ' . strlen($data));
header('Cache-Control: public, max-age=3600');
header('X-Content-Type-Options: nosniff');
echo $data;
exit;
