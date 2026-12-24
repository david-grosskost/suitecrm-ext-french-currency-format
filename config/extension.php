<?php

// Format monétaire français (extension french-currency-format): declares its
// Angular module to SuiteCRM 8, which loads it when the interface starts
// (module federation). The module (public/, built from app/ by make
// front@build) is under extensions/FrenchCurrencyFormat/ in SuiteCRM: the slug
// in PascalCase. Enabled: the extension's files are there only when it is
// installed (Module Loader).

declare(strict_types=1);

use Symfony\Component\DependencyInjection\Container;

if (!isset($container)) {
    return;
}

/** @var Container $container */
$extensions = $container->getParameter('extensions');
$extensions = is_array($extensions) ? $extensions : [];

$extensions['FrenchCurrencyFormat'] = [
    'remoteEntry' => '../extensions/FrenchCurrencyFormat/remoteEntry.js',
    'remoteName' => 'FrenchCurrencyFormat',
    'enabled' => true,
    'extension_name' => 'Format monétaire français',
    'extension_uri' => 'https://github.com/david-grosskost/suitecrm-ext-french-currency-format',
    'description' => 'Montants au format français : symbole après le nombre.',
    'version' => '0.1.1', // x-release-please-version
    'author' => 'David Grosskost',
    'author_uri' => 'https://david-grosskost.fr',
    'license' => 'proprietary',
];

$container->setParameter('extensions', $extensions);
