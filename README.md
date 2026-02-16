# PrestaShop Skimmer Scanner

Script PHP de détection de malwares de type **skimmer** (vol de données bancaires) dans une installation PrestaShop.

Il analyse récursivement tous les fichiers d'un répertoire à la recherche de signatures malveillantes connues et envoie une alerte par e-mail en cas de détection.

## Information officielle de PrestaShop 
https://help-center.prestashop.com/hc/fr/articles/33259937046034-Alerte-de-s%C3%A9curit%C3%A9-V%C3%A9rification-recommand%C3%A9e-de-vos-boutiques?utm_campaign=26061922-Security&utm_medium=email&_hsmi=403314967&utm_content=403314967&utm_source=hs_email

## Recommandations
1. Renommer ce fichier
2. Suivre les recommandations de Prestahosp
3. Si vous n'êtes pas à l'aise avec la mise ne place de ce script contactez votre Prestataire habituel

## Fonctionnement

1. Parcours récursif de l'ensemble des fichiers du répertoire PrestaShop configuré
2. Comparaison du contenu de chaque fichier avec une liste de signatures malveillantes
3. Exclusion des fichiers/dossiers présents en whitelist
4. Envoi d'un rapport par e-mail si des fichiers infectés sont détectés

## Configuration

Éditez les variables en haut du fichier `scan.php` :

```php
// Chemin vers votre installation PrestaShop
$scanDir = "/var/www/maboutique/";

// Adresses e-mail destinataires des alertes
$emails = [
    "exemple@exemple.fr",
    "exemple2@exemple.fr"
];

// Objet de l'e-mail d'alerte
$subject = "[ALERTE] Malware PrestaShop détecté";
```

### Whitelist

Trois niveaux d'exclusion sont disponibles pour éviter les faux positifs :

| Variable | Type | Description |
|---|---|---|
| `$whitelistFiles` | Chemins exacts | Fichiers spécifiques à ignorer |
| `$whitelistDirs` | Dossiers | Répertoires entiers à ignorer |
| `$whitelistRegex` | Expressions régulières | Exclusions par motif regex |

> Le script s'exclut automatiquement via `__FILE__`.

### Signatures

Les signatures sont définies dans le tableau `$patterns`. Elles correspondent à des fragments de code JavaScript injectés par des skimmers connus.

## Utilisation

### Exécution manuelle

```bash
php scan.php
```

### Automatisation via cron

Pour un scan quotidien à 3h du matin :

```cron
0 3 * * * php /chemin/vers/scan.php
```

## Prérequis

- PHP 5.4+ (avec la fonction `mail()` activée)
- Accès en lecture au répertoire PrestaShop à scanner
- Serveur mail configuré pour l'envoi des alertes

## Sortie

- **Aucune infection** : affiche `Aucune infection détectée.`
- **Infection détectée** : envoie un e-mail aux destinataires configurés avec le détail des fichiers infectés et les signatures trouvées, et affiche `ALERTE envoyée.`
