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

namespace Ergebnis\Version\Test\DataProvider;

final class BuildMetaDataProvider
{
    /**
     * @see https://semver.org/#is-there-a-suggested-regular-expression-regex-to-check-a-semver-string
     * @see https://regex101.com/r/Ly7O1x/3/
     *
     * @return \Generator<string, array{0: string}>
     */
    public static function invalid(): \Generator
    {
        $values = [
            'plus-sign-between-identifiers' => 'meta+meta',
            'two-plus-signs-between-identifiers' => 'whatever+meta+meta',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }

        foreach (self::values() as $key => $value) {
            $adjustedKey = \sprintf(
                '%s-with-leading-space',
                $key,
            );

            yield $adjustedKey => [
                \sprintf(
                    ' %s',
                    $value,
                ),
            ];
        }

        foreach (self::values() as $key => $value) {
            $adjustedKey = \sprintf(
                '%s-with-trailing-space',
                $key,
            );

            yield $adjustedKey => [
                \sprintf(
                    '%s ',
                    $value,
                ),
            ];
        }

        foreach (self::values() as $key => $value) {
            $adjustedKey = \sprintf(
                '%s-with-leading-and-trailing-space',
                $key,
            );

            yield $adjustedKey => [
                \sprintf(
                    ' %s ',
                    $value,
                ),
            ];
        }
    }

    /**
     * @see https://semver.org/#is-there-a-suggested-regular-expression-regex-to-check-a-semver-string
     * @see https://regex101.com/r/Ly7O1x/3/
     *
     * @return \Generator<string, array{0: string}>
     */
    public static function valid(): \Generator
    {
        foreach (self::values() as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @return array<string, string>
     */
    private static function values(): array
    {
        return [
            'build-number-with-four-digits' => 'build.1848',
            'build-number-with-one-digit' => 'build.1',
            'build-number-with-three-digits' => 'build.123',
            'identifier-with-hyphen' => 'meta-valid',
            'identifiers-with-hyphens' => 'build.1-aef.1-its-okay',
            'numeric' => '788',
            'numeric-identifier-with-leading-zero' => '0.build.1-rc.10000aaa-kk-0.1',
            'pre-release-word' => 'beta',
            'single-identifier' => 'meta',
        ];
    }
}
