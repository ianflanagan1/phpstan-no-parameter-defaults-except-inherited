# phpstan-no-parameter-defaults-except-inherited

A PHPStan rule that reports a parameter with a default value. With none, every call passes every argument, so adding a parameter makes PHPStan report each call that needs a decision.

## Installation

```sh
composer require --dev ianflanagan1/phpstan-no-parameter-defaults-except-inherited
```

With [phpstan/extension-installer](https://github.com/phpstan/extension-installer) the package is enabled automatically. Otherwise, include it in your `phpstan.neon`:

```neon
includes:
    - vendor/ianflanagan1/phpstan-no-parameter-defaults-except-inherited/rules.neon
```

Requires PHP 8.3+ and PHPStan 2.4+.

## What it reports

Each default value of a parameter of a function, method, constructor, closure or arrow function, an interface's and an abstract method's among them. The identifier is `noParameterDefaultsExceptInherited.default`.

```php
interface Pages
{
    public function page(int $number, int $length = 10): string;   // reported
}
```

It allows a default only where PHP refuses the method without one: the method implements or overrides another, and that one lets a caller leave out the parameter in the same place.

```php
final class Moment extends DateTimeImmutable
{
    public function setTime(int $hour, int $minute, int $second = 0, int $microsecond = 0): static   // allowed
```

So a default this project's own interface declares is reported once, on the interface, and not on each class that implements it. These are reported, since PHP doesn't force them:

- a parameter that a method adds to the ones it inherits
- a constructor's, even where the parent's constructor has the same default, unless the parent's is abstract or an interface's

A variadic parameter (`int ...$numbers`) has no default, and is allowed.

## Development

The tools come from [devbox](https://www.jetify.com/devbox) and the tasks from [Task](https://taskfile.dev):

```sh
devbox run -- task setup   # once after cloning: install the Composer dependencies and turn on the git pre-commit hook
devbox run -- task check   # PHP-CS-Fixer, PHPStan and PHPUnit, failing on any problem
```

Before each commit the hook runs `task pre-commit`, which formats with PHP-CS-Fixer, then runs PHPStan and PHPUnit. Stage everything first (`git add -A`): the hook refuses a commit that leaves changes unstaged or files untracked.

To run parallel Claude Code sessions, each in its own worktree, start each with `task agent:start` from the repository root. That needs the agent-worktrees repository checked out at `~/projects/go/agent-worktrees`; the other tasks work without it.

The test in `tests/` is built on PHPStan's `RuleTestCase`, with fixture files in `tests/data/`. The fixtures break the rule on purpose, so PHPStan and PHP-CS-Fixer skip them.

## License

MIT
