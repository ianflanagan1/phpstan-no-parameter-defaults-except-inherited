<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoParameterDefaultsExceptInherited\Tests;

use IanFlanagan\PhpstanRules\NoParameterDefaultsExceptInherited\NoParameterDefaultsExceptInheritedRule;
use Override;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/**
 * @extends RuleTestCase<NoParameterDefaultsExceptInheritedRule>
 */
final class NoParameterDefaultsExceptInheritedRuleTest extends RuleTestCase
{
    public function test_a_default_no_signature_forces_is_reported_wherever_a_parameter_is_declared(): void
    {
        $this->analyse([__DIR__ . '/data/reported.php'], [
            self::hasDefault('places', 14),
            self::hasDefault('name', 30),
            self::hasDefault('isLong', 36),
            self::hasDefault('title', 43),
            self::hasDefault('size', 44),
            self::hasDefault('message', 52),
            self::hasDefault('y', 62),
            self::hasDefault('size', 67),
            self::hasDefault('by', 69),
            self::hasDefault('by', 72),
        ]);
    }

    public function test_a_default_the_method_must_match_is_reported_only_where_it_is_first_declared(): void
    {
        $this->analyse([__DIR__ . '/data/inherited.php'], [
            self::hasDefault('length', 18),
            self::hasDefault('size', 41),
        ]);
    }

    /**
     * @return array{string, int, string}
     */
    private static function hasDefault(string $parameter, int $line): array
    {
        return [
            "`\${$parameter}` has a default value, so a call can leave it out without anyone choosing that.",
            $line,
            'Take the default off, and pass the argument in every call.',
        ];
    }

    #[Override]
    public static function getAdditionalConfigFiles(): array
    {
        return [__DIR__ . '/../rules.neon'];
    }

    #[Override]
    protected function getRule(): Rule
    {
        return self::getContainer()->getByType(NoParameterDefaultsExceptInheritedRule::class);
    }
}
