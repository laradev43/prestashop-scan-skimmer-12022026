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
| - chemins exacts
| - dossiers
| - regex
*/

/**
 * Le script s'auto exclut afin d'éviter les faux positifs, veillez donc à laisser __FILE__ pour cela.
 */
$whitelistFiles = [
	__FILE__,
];

$whitelistDirs = [
];

$whitelistRegex = [
];

/************************************
 * SIGNATURES MALWARE
 ************************************/

$patterns = [
	"<script>(function(){var x=new XMLHttpRequest;x.open('GET',atob(",
	";x.onload=function(){if(200===x.status)try{Function(x.responseText)()}catch(e){}};x.send();})();</script>"
];

/************************************
 * FONCTIONS
 ************************************/

function isWhitelisted($path, $files, $dirs, $regexes) {
	// Fichiers exacts
	if (in_array($path, $files)) {
		return true;
	}

	// Dossiers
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
		echo "Impossible de scanner votre installation Prestashop, merci de vérifier le paramètre 'scanDir'.";
		exit;
	}

	$infected = [];

	$iterator = new RecursiveIteratorIterator(
		new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
	);

	foreach ($iterator as $file) {

		if (!$file->isFile()) continue;

		$path = $file->getPathname();

		// whitelist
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

$report = "Scan PrestaShop - " . date("Y-m-d H:i:s") . "\n";
$report .= "Dossier : $scanDir\n";
$report .= "---------------------------------\n\n";

$infected = scanFiles(
	$scanDir,
	$patterns,
	$whitelistFiles,
	$whitelistDirs,
	$whitelistRegex
);

if (!empty($infected)) {

	$report .= "⚠️ FICHIERS INFECTÉS DÉTECTÉS\n\n";

	foreach ($infected as $file => $hits) {
		$report .= "Fichier : $file\n";
		$report .= "Signatures : " . implode(", ", $hits) . "\n\n";
	}

	foreach ($emails as $email) {
		mail($email, $subject, $report);
	}

	echo "ALERTE envoyée.\n";

} else {
	echo "Aucune infection détectée.\n";
}