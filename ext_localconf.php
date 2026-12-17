<?php

defined('TYPO3') || die();

// TypoScript is provided via Site Set (Configuration/Sets/GedankenfolgerFaq)

// ws_scss is optional. TypoScript conditions cannot ask for loaded extensions, so expose it as a feature flag.
$GLOBALS['TYPO3_CONF_VARS']['SYS']['features']['gedankenfolgerFaq.wsScss']
    = \TYPO3\CMS\Core\Utility\ExtensionManagementUtility::isLoaded('ws_scss');
