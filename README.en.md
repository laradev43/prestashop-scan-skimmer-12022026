# PrestaShop Skimmer Scanner

PHP script for detecting **skimmer** malware (credit card data theft) in a PrestaShop installation.

It recursively scans all files in a directory looking for known malicious signatures and sends an email alert if any are detected.

## Official PrestaShop Information
https://help-center.prestashop.com/hc/fr/articles/33259937046034-Alerte-de-s%C3%A9curit%C3%A9-V%C3%A9rification-recommand%C3%A9e-de-vos-boutiques?utm_campaign=26061922-Security&utm_medium=email&_hsmi=403314967&utm_content=403314967&utm_source=hs_email

## Recommendations
1. Rename this file
2. Follow PrestaShop's official recommendations
3. If you are not comfortable setting up this script, contact your usual service provider

## How It Works

1. Recursively scans all files in the configured PrestaShop directory
2. Compares file contents against a list of known malicious signatures
3. Excludes whitelisted files/directories
4. Sends an email report if infected files are detected

## Configuration

Edit the variables at the top of `scan.php`:

```php
// Path to your PrestaShop installation
$scanDir = "/var/www/myshop/";

// Email addresses to receive alerts
$emails = [
    "example@example.com",
    "example2@example.com"
];

// Alert email subject
$subject = "[ALERT] PrestaShop malware detected";
```

### Whitelist

Three exclusion levels are available to prevent false positives:

| Variable | Type | Description |
|---|---|---|
| `$whitelistFiles` | Exact paths | Specific files to ignore |
| `$whitelistDirs` | Directories | Entire directories to ignore |
| `$whitelistRegex` | Regular expressions | Pattern-based exclusions |

> The script automatically excludes itself via `__FILE__`.

### Signatures

Signatures are defined in the `$patterns` array. They correspond to JavaScript code fragments injected by known skimmers.

## Usage

### Manual execution

```bash
php scan.php
```

### Automated via cron

For a daily scan at 3 AM:

```cron
0 3 * * * php /path/to/scan.php
```

## Requirements

- PHP 5.4+ (with the `mail()` function enabled)
- Read access to the PrestaShop directory to scan
- Mail server configured for sending alerts

## Output

- **No infection**: displays `Aucune infection détectée.`
- **Infection detected**: sends an email to configured recipients with details of infected files and matched signatures, and displays `ALERTE envoyée.`
