<?php

/**
 * Bootstrap for the tests inside a project that has this package installed.
 *
 * Composer reads "autoload-dev" of the project only, and bootstrap.php expects a vendor directory in the package.
 *
 * @copyright Copyright (C) eZ Systems AS. All rights reserved.
 * @license For full copyright and license information view LICENSE file distributed with this source code.
 */
declare(strict_types=1);

$package = dirname(__DIR__);
$loader = require getcwd() . '/vendor/autoload.php';

$composer = json_decode((string)file_get_contents($package . '/composer.json'), true);
foreach ($composer['autoload-dev']['psr-4'] as $namespace => $directory) {
    $loader->addPsr4($namespace, $package . '/' . $directory);
}

// settings of the integration tests of the kernel, see bootstrap.php
$config = getcwd() . '/vendor/se7enxweb/ezplatform-kernel/config.php';
if (!file_exists($config)) {
    copy($config . '-DEVELOPMENT', $config);
}
