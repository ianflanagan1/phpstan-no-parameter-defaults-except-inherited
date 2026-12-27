<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoParameterDefaultsExceptInherited;

use Override;
use PhpParser\Node;
use PhpParser\Node\Expr\Variable;
use PhpParser\Node\FunctionLike;
use PhpParser\Node\Stmt\ClassMethod;
use PHPStan\Analyser\Scope;
use PHPStan\Reflection\ClassReflection;
use PHPStan\Reflection\ExtendedMethodReflection;
use PHPStan\Rules\Rule;
use PHPStan\Rules\RuleErrorBuilder;

/**
 * Reports each parameter with a default value, unless PHP refuses the method without one: the
 * method it overrides or implements lets a caller leave out the parameter in the same place.
 *
 * @implements Rule<FunctionLike>
 */
final readonly class NoParameterDefaultsExceptInheritedRule implements Rule
{
    #[Override]
    public function getNodeType(): string
    {
        return FunctionLike::class;
    }

    #[Override]
    public function processNode(Node $node, Scope $scope): array
    {
        $matched = $node instanceof ClassMethod ? self::matched($node->name->toString(), $scope->getClassReflection()) : [];
        $errors = [];

        foreach (array_values($node->getParams()) as $position => $param) {
            if ($param->default === null || self::isOptionalInAny($matched, $position)) {
                continue;
            }

            $errors[] = RuleErrorBuilder::message(sprintf(
                '`$%s` has a default value, so a call can leave it out without anyone choosing that.',
                $param->var instanceof Variable && is_string($param->var->name) ? $param->var->name : '',
            ))
                ->identifier('noParameterDefaultsExceptInherited.default')
                ->line($param->getStartLine())
                ->tip('Take the default off, and pass the argument in every call.')
                ->build();
        }

        return $errors;
    }

    /**
     * The methods whose signatures PHP holds the class's method to
     *
     * @return list<ExtendedMethodReflection>
     */
    private static function matched(string $method, ?ClassReflection $class): array
    {
        if ($class === null) {
            return [];
        }

        $matched = [];

        foreach ([...$class->getParents(), ...array_values($class->getInterfaces())] as $ancestor) {
            if (!$ancestor->hasNativeMethod($method)) {
                continue;
            }

            $inherited = $ancestor->getNativeMethod($method);

            // PHP holds a constructor only to an abstract one or an interface's, and no method to
            // a private one.
            if (!$inherited->isPrivate() && (strtolower($method) !== '__construct' || self::isAbstract($inherited))) {
                $matched[] = $inherited;
            }
        }

        return $matched;
    }

    private static function isAbstract(ExtendedMethodReflection $method): bool
    {
        $abstract = $method->isAbstract();

        return $method->getDeclaringClass()->isInterface() || (is_bool($abstract) ? $abstract : $abstract->yes());
    }

    /**
     * @param list<ExtendedMethodReflection> $methods
     */
    private static function isOptionalInAny(array $methods, int $position): bool
    {
        foreach ($methods as $method) {
            foreach ($method->getVariants() as $variant) {
                $parameter = $variant->getParameters()[$position] ?? null;

                if ($parameter !== null && $parameter->isOptional() && !$parameter->isVariadic()) {
                    return true;
                }
            }
        }

        return false;
    }
}
