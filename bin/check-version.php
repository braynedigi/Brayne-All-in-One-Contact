<?php
/**
 * Confirm plugin version values stay aligned.
 */

$root = dirname(__DIR__);
$plugin = file_get_contents($root . '/baio-contact.php');
$readme = file_get_contents($root . '/README.txt');

if ($plugin === false || $readme === false) {
	fwrite(STDERR, "Unable to read plugin version files.\n");
	exit(1);
}

$header_version = null;
$constant_version = null;
$stable_tag = null;

if (preg_match('/^\s*\*\s*Version:\s*(.+)$/m', $plugin, $matches)) {
	$header_version = trim($matches[1]);
}
if (preg_match("/define\(\s*'BAIO_CONTACT_VERSION'\s*,\s*'([^']+)'\s*\)/", $plugin, $matches)) {
	$constant_version = $matches[1];
}
if (preg_match('/^Stable tag:\s*(.+)$/m', $readme, $matches)) {
	$stable_tag = trim($matches[1]);
}

$values = array(
	'plugin header Version' => $header_version,
	'BAIO_CONTACT_VERSION' => $constant_version,
	'README.txt Stable tag' => $stable_tag,
);

foreach ($values as $label => $value) {
	if ($value === null || $value === '') {
		fwrite(STDERR, "Missing {$label}.\n");
		exit(1);
	}
}

$unique = array_unique(array_values($values));
if (count($unique) !== 1) {
	fwrite(STDERR, "Version mismatch:\n");
	foreach ($values as $label => $value) {
		fwrite(STDERR, "  {$label}: {$value}\n");
	}
	exit(1);
}

echo 'Version values match: ' . $header_version . PHP_EOL;
