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

final class PreReleaseProvider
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
            'build-metadata-only' => '+justmeta',
            'empty' => '',
            'five-consecutive-dots' => 'alpha.....1',
            'four-consecutive-dots' => 'alpha....1',
            'identifier-with-underscore' => 'alpha_beta', // use named constructor to create an empty pre-release
            'numeric-identifier-with-leading-zero' => '0123',
            'numeric-identifiers-with-leading-zeros' => '0123.0123',
            'seven-consecutive-dots' => 'alpha.......1',
            'six-consecutive-dots' => 'alpha......1',
            'three-consecutive-dots' => 'alpha...1',
            'trailing-dot' => 'alpha.',
            'two-consecutive-dots' => 'alpha..1',
            'two-trailing-dots' => 'alpha..',
            'version-with-consecutive-dots' => '99999999999999999999999.999999999999999999.99999999999999999----RC-SNAPSHOT.12.09.1--------------------------------..12',
            'version-with-leading-hyphen-and-build-metadata' => '-1.0.3-gamma+b7718',
            'version-with-pre-release-and-two-build-metadata' => '9.8.7-whatever+meta+meta',
            'version-with-two-build-metadata' => '9.8.7+meta+meta',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }

        foreach (self::valuesOrderedByPrecedence() as [$key, $value]) {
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

        foreach (self::valuesOrderedByPrecedence() as [$key, $value]) {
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

        foreach (self::valuesOrderedByPrecedence() as [$key, $value]) {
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
        foreach (self::valuesOrderedByPrecedence() as [$key, $value]) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @return \Generator<string, array{0: string, 1: string, 2: int}>
     */
    public static function valuesWhereFirstValueIsLessThanSecondValue(): \Generator
    {
        $values = self::valuesOrderedByPrecedence();

        $count = \count($values);

        for ($i = 0; $count - 1 > $i; ++$i) {
            [$valueKey, $value] = $values[$i];

            for ($j = $i + 1; $count > $j; ++$j) {
                [$otherValueKey, $otherValue] = $values[$j];

                $key = \sprintf(
                    '%s-less-than-%s',
                    $valueKey,
                    $otherValueKey,
                );

                yield $key => [
                    $value,
                    $otherValue,
                    -1,
                ];
            }
        }
    }

    /**
     * @return \Generator<string, array{0: string, 1: string, 2: int}>
     */
    public static function valuesWhereFirstValueIsGreaterThanSecondValue(): \Generator
    {
        $values = \array_reverse(self::valuesOrderedByPrecedence());

        $count = \count($values);

        for ($i = 0; $count - 1 > $i; ++$i) {
            [$valueKey, $value] = $values[$i];

            for ($j = $i + 1; $count > $j; ++$j) {
                [$otherValueKey, $otherValue] = $values[$j];

                $key = \sprintf(
                    '%s-greater-than-%s',
                    $valueKey,
                    $otherValueKey,
                );

                yield $key => [
                    $value,
                    $otherValue,
                    -1,
                ];
            }
        }
    }

    /**
     * @see https://regex101.com/r/Ly7O1x/3/     *
     * @see https://semver.org/#is-there-a-suggested-regular-expression-regex-to-check-a-semver-string
     * @see https://semver.org/#spec-item-11
     * @see https://www.sfu.ca/sasdoc/sashtml/proc/z1epts.htm
     *
     * @return list<array{0: string, 1: string}>
     */
    private static function valuesOrderedByPrecedence(): array
    {
        return [
            [
                'leading-hyphens-short',
                '---R-S.12.9.1--.12',
            ],
            [
                'leading-hyphens',
                '---RC-SNAPSHOT.12.9.1--.12',
            ],
            [
                'alphanumeric-identifier-with-leading-zero',
                '0A.is.legal',
            ],
            [
                'uppercase-with-hyphen',
                'DEV-SNAPSHOT',
            ],
            [
                'uppercase-with-hyphen-and-digits',
                'SNAPSHOT-123',
            ],
            [
                'alpha-only',
                'alpha',
            ],
            [
                'alpha-with-numeric-identifier',
                'alpha.1',
            ],
            [
                'alpha-with-four-digit-numeric-identifier',
                'alpha.1227',
            ],
            [
                'alpha-with-alphanumeric-identifier',
                'alpha.beta',
            ],
            [
                'alpha-with-alphanumeric-and-numeric-identifiers',
                'alpha.beta.1',
            ],
            [
                'identifiers-with-hyphens',
                'alpha-a.b-c-somethinglong',
            ],
            [
                'alphanumeric-identifier-ending-in-digit',
                'alpha0.valid',
            ],
            [
                'beta-only',
                'beta',
            ],
            [
                'beta-with-numeric-identifier',
                'beta.2',
            ],
            [
                'beta-with-two-digit-numeric-identifier',
                'beta.11',
            ],
            [
                'single-word',
                'prerelease',
            ],
            [
                'release-candidate',
                'rc.1',
            ],
        ];
    }
}
