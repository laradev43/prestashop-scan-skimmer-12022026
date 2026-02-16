<?php

/************************************
 * CONFIGURATION
 ************************************/

$scanDir = "/var/www/maboutique/";

$emails = [
	"exemple@exemple.fr",
	"exemple2@exemple.fr"
];

$subject = "[ALERTE] Malware PrestaShop détecté";

/*
|--------------------------------------------------------------------------
| WHITELIST
|--------------------------------------------------------------------------
| - exact paths
| - directories
| - regex
*/

/**
 * The script automatically excludes itself to avoid false positives, so make sure to keep __FILE__ here.
 */
$whitelistFiles = [
	__FILE__,
];

$whitelistDirs = [
];

$whitelistRegex = [
];

/************************************
 * MALWARE SIGNATURES
 ************************************/

$patterns = [
	"<script>(function(){var x=new XMLHttpRequest;x.open('GET',atob(",
	";x.onload=function(){if(200===x.status)try{Function(x.responseText)()}catch(e){}};x.send();})();</script>"
];

/************************************
 * FUNCTIONS
 ************************************/

function isWhitelisted($path, $files, $dirs, $regexes) {
	// Exact files
	if (in_array($path, $files)) {
		return true;
	}

	// Directories
	foreach ($dirs as $dir) {
		if (strpos($path, $dir) === 0) {
			return true;
		}
	}

	// Regex
	foreach ($regexes as $regex) {
		if (preg_match($regex, $path)) {
			return true;
		}
	}

	return false;
}

function scanFiles($dir, $patterns, $filesWL, $dirsWL, $regexWL) {

	if (!is_dir($dir)) {
		echo "Unable to scan your PrestaShop installation, please check the 'scanDir' parameter.";
		exit;
	}

	$infected = [];

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
	);

	foreach ($iterator as $file) {

		if (!$file->isFile()) continue;

		$path = $file->getPathname();

		// Whitelist check
		if (isWhitelisted($path, $filesWL, $dirsWL, $regexWL)) {
			continue;
		}

		$content = @file_get_contents($path);
		if ($content === false) continue;

		foreach ($patterns as $pattern) {
			if (stripos($content, $pattern) !== false) {
				$infected[$path][] = $pattern;
			}
		}
	}

	return $infected;
}

/************************************
 * SCAN
 ************************************/

$report = "PrestaShop Scan - " . date("Y-m-d H:i:s") . "\n";
$report .= "Directory: $scanDir\n";
$report .= "---------------------------------\n\n";

$infected = scanFiles(
	$scanDir,
	$patterns,
	$whitelistFiles,
	$whitelistDirs,
	$whitelistRegex
);

if (!empty($infected)) {

	$report .= "⚠️ INFECTED FILES DETECTED\n\n";

	foreach ($infected as $file => $hits) {
		$report .= "File: $file\n";
		$report .= "Signatures: " . implode(", ", $hits) . "\n\n";
	}

	foreach ($emails as $email) {
		mail($email, $subject, $report);
	}

	echo "ALERT sent.\n";

} else {
	echo "No infection detected.\n";
}