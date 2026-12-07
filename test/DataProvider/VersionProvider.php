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

final class VersionProvider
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
            'alpha-and-build-metadata-without-numbers' => 'alpha+beta',
            'alpha-with-alphanumeric-and-numeric-identifiers-without-numbers' => 'alpha.beta.1',
            'alpha-with-alphanumeric-identifier-without-numbers' => 'alpha.beta',
            'alpha-with-numeric-identifier-without-numbers' => 'alpha.1',
            'alpha-without-numbers' => 'alpha',
            'beta-without-numbers' => 'beta',
            'build-metadata-only' => '+invalid',
            'build-metadata-only-without-plus-sign-in-word' => '+justmeta',
            'empty-build-metadata-identifier' => '1.1.2+.123',
            /**
             * @see https://github.com/ergebnis/version/issues/14
             */
            'empty-pre-release-identifier' => '1.2.3-.+b',
            'four-dot-separated-parts' => '1.2.3.DEV',
            'leading-hyphen' => '-1.0.3-gamma+b7718',
            'major-and-minor-only' => '1.2',
            'major-and-minor-with-pre-release' => '1.2-SNAPSHOT',
            'major-and-minor-with-uppercase-pre-release' => '1.2-RC-SNAPSHOT',
            'major-only' => '1',
            'major-with-leading-zero' => '01.1.1',
            'minor-with-leading-zero' => '1.01.1',
            'numbers-greater-than-php-int-max-with-invalid-pre-release' => '99999999999999999999999.999999999999999999.99999999999999999----RC-SNAPSHOT.12.09.1--------------------------------..12',
            'numeric-pre-release-identifier-with-leading-zero' => '1.2.3-0123',
            'numeric-pre-release-identifiers-with-leading-zeros' => '1.2.3-0123.0123',
            'patch-with-leading-zero' => '1.1.01',
            'pre-release-and-build-metadata-only' => '-invalid+invalid',
            'pre-release-and-two-build-metadata' => '9.8.7-whatever+meta+meta',
            'pre-release-identifier-with-underscore' => '1.0.0-alpha_beta',
            'pre-release-identifier-with-underscore-without-numbers' => 'alpha_beta',
            'pre-release-only' => '-invalid',
            'pre-release-only-with-numeric-identifier-with-leading-zero' => '-invalid.01',
            'pre-release-only-with-trailing-dot' => '-alpha.',
            'pre-release-with-five-consecutive-dots' => '1.0.0-alpha.....1',
            'pre-release-with-four-consecutive-dots' => '1.0.0-alpha....1',
            'pre-release-with-seven-consecutive-dots' => '1.0.0-alpha.......1',
            'pre-release-with-six-consecutive-dots' => '1.0.0-alpha......1',
            'pre-release-with-three-consecutive-dots' => '1.0.0-alpha...1',
            'pre-release-with-trailing-dot-without-numbers' => 'alpha.',
            'pre-release-with-two-consecutive-dots' => '1.0.0-alpha..1',
            'pre-release-with-two-trailing-dots' => '1.0.0-alpha..',
            'pre-release-with-two-trailing-dots-without-numbers' => 'alpha..',
            'too-many-dot-separated-parts-with-pre-release-and-build-metadata' => '1.2.31.2.3----RC-SNAPSHOT.12.09.1--..12+788',
            'two-build-metadata' => '9.8.7+meta+meta',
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
        $values = [
            'alpha' => '1.0.0-alpha',
            'alpha-and-build-metadata' => '1.0.0-alpha+beta',
            'alpha-with-alphanumeric-and-numeric-identifiers' => '1.0.0-alpha.beta.1',
            'alpha-with-alphanumeric-identifier' => '1.0.0-alpha.beta',
            'alpha-with-alphanumeric-identifier-starting-with-zero' => '1.0.0-alpha.0valid',
            'alpha-with-four-digit-numeric-identifier' => '2.0.1-alpha.1227',
            'alpha-with-numeric-identifier' => '1.0.0-alpha.1',
            'alphanumeric-identifier-ending-in-digit' => '1.0.0-alpha0.valid',
            'alphanumeric-identifier-with-leading-zero' => '1.0.0-0A.is.legal',
            'beta' => '1.0.0-beta',
            'beta-with-non-zero-minor-and-patch' => '1.2.3-beta',
            'build-metadata' => '1.1.2+meta',
            'build-metadata-with-hyphen' => '1.1.2+meta-valid',
            'build-metadata-with-leading-zero' => '1.0.0+0.build.1-rc.10000aaa-kk-0.1',
            'first-major' => '1.0.0',
            'initial-development' => '0.0.4',
            'leading-hyphens-in-pre-release' => '1.2.3----RC-SNAPSHOT.12.9.1--.12',
            'leading-hyphens-in-pre-release-and-numeric-build-metadata' => '1.2.3----RC-SNAPSHOT.12.9.1--.12+788',
            'leading-hyphens-in-short-pre-release-and-build-metadata' => '1.2.3----R-S.12.9.1--.12+meta',
            'next-major' => '2.0.0',
            'next-major-and-build-metadata' => '2.0.0+build.1848',
            'non-zero-minor-and-patch' => '1.1.7',
            'numbers-greater-than-php-int-max' => '99999999999999999999999.999999999999999999.99999999999999999',
            'pre-release-and-build-metadata' => '1.1.2-prerelease+meta',
            'pre-release-identifiers-with-hyphens-and-build-metadata' => '1.0.0-alpha-a.b-c-somethinglong+build.1-aef.1-its-okay',
            'release-candidate-and-build-metadata' => '1.0.0-rc.1+build.1',
            'release-candidate-of-next-major-and-build-metadata' => '2.0.0-rc.1+build.123',
            'single-digit-numbers' => '1.2.3',
            'two-digit-numbers' => '10.20.30',
            'uppercase-pre-release-with-hyphen' => '10.2.3-DEV-SNAPSHOT',
            'uppercase-pre-release-with-hyphen-and-digits' => '1.2.3-SNAPSHOT-123',
        ];

        foreach ($values as $key => $value) {
            yield $key => [
                $value,
            ];
        }
    }

    /**
     * @see https://semver.org/#is-there-a-suggested-regular-expression-regex-to-check-a-semver-string
     * @see https://regex101.com/r/Ly7O1x/3/
     *
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function valueAndValueWithBumpedMajor(): \Generator
    {
        $values = [
            'alpha' => [
                '1.0.0-alpha',
                '2.0.0',
            ],
            'build-metadata' => [
                '1.1.2+meta',
                '2.0.0',
            ],
            'initial-development' => [
                '0.0.4',
                '1.0.0',
            ],
            'pre-release-and-build-metadata' => [
                '1.1.2-prerelease+meta',
                '2.0.0',
            ],
            'single-digit-numbers' => [
                '1.2.3',
                '2.0.0',
            ],
            'two-digit-numbers' => [
                '10.20.30',
                '11.0.0',
            ],
        ];

        foreach ($values as $key => [$value, $valueWithBumpedMajor]) {
            yield $key => [
                $value,
                $valueWithBumpedMajor,
            ];
        }
    }

    /**
     * @see https://semver.org/#is-there-a-suggested-regular-expression-regex-to-check-a-semver-string
     * @see https://regex101.com/r/Ly7O1x/3/
     *
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function valueAndValueWithBumpedMinor(): \Generator
    {
        $values = [
            'alpha' => [
                '1.0.0-alpha',
                '1.1.0',
            ],
            'build-metadata' => [
                '1.1.2+meta',
                '1.2.0',
            ],
            'initial-development' => [
                '0.0.4',
                '0.1.0',
            ],
            'pre-release-and-build-metadata' => [
                '1.1.2-prerelease+meta',
                '1.2.0',
            ],
            'single-digit-numbers' => [
                '1.2.3',
                '1.3.0',
            ],
            'two-digit-numbers' => [
                '10.20.30',
                '10.21.0',
            ],
        ];

        foreach ($values as $key => [$value, $valueWithBumpedMinor]) {
            yield $key => [
                $value,
                $valueWithBumpedMinor,
            ];
        }
    }

    /**
     * @see https://semver.org/#is-there-a-suggested-regular-expression-regex-to-check-a-semver-string
     * @see https://regex101.com/r/Ly7O1x/3/
     *
     * @return \Generator<string, array{0: string, 1: string}>
     */
    public static function valueAndValueWithBumpedPatch(): \Generator
    {
        $values = [
            'alpha' => [
                '1.0.0-alpha',
                '1.0.1',
            ],
            'build-metadata' => [
                '1.1.2+meta',
                '1.1.3',
            ],
            'initial-development' => [
                '0.0.4',
                '0.0.5',
            ],
            'pre-release-and-build-metadata' => [
                '1.1.2-prerelease+meta',
                '1.1.3',
            ],
            'single-digit-numbers' => [
                '1.2.3',
                '1.2.4',
            ],
            'two-digit-numbers' => [
                '10.20.30',
                '10.20.31',
            ],
        ];

        foreach ($values as $key => [$value, $valueWithBumpedPatch]) {
            yield $key => [
                $value,
                $valueWithBumpedPatch,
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
     * @see https://semver.org/#spec-item-11
     * @see https://semver.org/#is-there-a-suggested-regular-expression-regex-to-check-a-semver-string
     * @see https://regex101.com/r/Ly7O1x/3/
     *
     * @return \Generator<string, array{0: string, 1: string, 2: int}>
     */
    public static function valuesWhereFirstValueIsEqualToSecondValue(): \Generator
    {
        $values = [
            [
                'build-metadata-with-leading-zero' => '1.0.0+0.build.1-rc.10000aaa-kk-0.1',
                'first-major' => '1.0.0',
            ],
            [
                'release-candidate' => '1.0.0-rc.1',
                'release-candidate-and-build-metadata' => '1.0.0-rc.1+build.1',
                'release-candidate-and-other-build-metadata' => '1.0.0-rc.1+build.9000',
            ],
            [
                'build-metadata' => '1.1.2+meta',
                'build-metadata-with-hyphen' => '1.1.2+meta-valid',
                'without-build-metadata' => '1.1.2',
            ],
            [
                'leading-hyphens-in-pre-release' => '1.2.3----RC-SNAPSHOT.12.9.1--.12',
                'leading-hyphens-in-pre-release-and-numeric-build-metadata' => '1.2.3----RC-SNAPSHOT.12.9.1--.12+788',
            ],
            [
                'next-major' => '2.0.0',
                'next-major-and-build-metadata' => '2.0.0+build.1848',
            ],
        ];

        foreach ($values as $valuesWithBuildMetaData) {
            $keys = \array_keys($valuesWithBuildMetaData);
            $values = \array_values($valuesWithBuildMetaData);

            $count = \count($values);

            for ($i = 0; $count - 1 > $i; ++$i) {
                $value = $values[$i];

                for ($j = $i + 1; $j < $count; ++$j) {
                    $otherValue = $values[$j];

                    $key = \sprintf(
                        '%s-equal-to-%s',
                        $keys[$i],
                        $keys[$j],
                    );

                    yield $key => [
                        $value,
                        $otherValue,
                        -1,
                    ];
                }
            }
        }
    }

    /**
     * @see https://semver.org/#spec-item-11
     * @see https://semver.org/#is-there-a-suggested-regular-expression-regex-to-check-a-semver-string
     * @see https://regex101.com/r/Ly7O1x/3/
     * @see https://www.sfu.ca/sasdoc/sashtml/proc/z1epts.htm
     *
     * @return list<array{0: string, 1: string}>
     */
    private static function valuesOrderedByPrecedence(): array
    {
        return [
            [
                'initial-development',
                '0.0.4',
            ],
            [
                'alphanumeric-identifier-with-leading-zero',
                '1.0.0-0A.is.legal',
            ],
            [
                'alpha',
                '1.0.0-alpha',
            ],
            [
                'alpha-with-numeric-identifier',
                '1.0.0-alpha.1',
            ],
            [
                'alpha-with-alphanumeric-identifier-starting-with-zero',
                '1.0.0-alpha.0valid',
            ],
            [
                'alpha-with-alphanumeric-identifier',
                '1.0.0-alpha.beta',
            ],
            [
                'alpha-with-alphanumeric-and-numeric-identifiers',
                '1.0.0-alpha.beta.1',
            ],
            [
                'pre-release-identifiers-with-hyphens-and-build-metadata',
                '1.0.0-alpha-a.b-c-somethinglong+build.1-aef.1-its-okay',
            ],
            [
                'alphanumeric-identifier-ending-in-digit',
                '1.0.0-alpha0.valid',
            ],
            [
                'beta',
                '1.0.0-beta',
            ],
            [
                'release-candidate-and-build-metadata',
                '1.0.0-rc.1+build.1',
            ],
            [
                'first-major',
                '1.0.0',
            ],
            [
                'pre-release-and-build-metadata',
                '1.1.2-prerelease+meta',
            ],
            [
                'build-metadata',
                '1.1.2+meta',
            ],
            [
                'non-zero-minor-and-patch',
                '1.1.7',
            ],
            [
                'leading-hyphens-in-short-pre-release',
                '1.2.3----R-S.12.9.1--.12',
            ],
            [
                'leading-hyphens-in-pre-release',
                '1.2.3----RC-SNAPSHOT.12.9.1--.12',
            ],
            [
                'uppercase-pre-release-with-hyphen-and-digits',
                '1.2.3-SNAPSHOT-123',
            ],
            [
                'beta-with-non-zero-minor-and-patch',
                '1.2.3-beta',
            ],
            [
                'single-digit-numbers',
                '1.2.3',
            ],
            [
                'release-candidate-of-next-major-and-build-metadata',
                '2.0.0-rc.1+build.123',
            ],
            [
                'next-major',
                '2.0.0',
            ],
            [
                'alpha-with-four-digit-numeric-identifier',
                '2.0.1-alpha.1227',
            ],
            [
                'uppercase-pre-release-with-hyphen',
                '10.2.3-DEV-SNAPSHOT',
            ],
            [
                'two-digit-numbers',
                '10.20.30',
            ],
            [
                'numbers-greater-than-php-int-max',
                '99999999999999999999999.999999999999999999.99999999999999999',
            ],
        ];
    }
}
