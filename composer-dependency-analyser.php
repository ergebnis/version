<?php

declare(strict_types=1);

/**
 * Copyright (c) 2023-2026 Andreas Möller
 *
 * For the full copyright and license information, please view
 * the LICENSE.md file that was distributed with this source code.
 *
 * @see https://github.com/ergebnis/version
 */

use ShipMonk\ComposerDependencyAnalyser;

$configuration = new ComposerDependencyAnalyser\Config\Configuration();

return $configuration
    // The extension is optional, see the suggest section in composer.json.
    ->ignoreErrorsOnExtension(
        'ext-bcmath',
        [
            ComposerDependencyAnalyser\Config\ErrorType::DEV_DEPENDENCY_IN_PROD,
        ],
    );
