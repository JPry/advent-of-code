<?php

use JPry\AdventOfCode\Solution;
use JPry\AdventOfCode\Tests\Support\SolverDebugPlugin;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

// pest()->extend(Tests\TestCase::class)->in('Feature');

/*
|--------------------------------------------------------------------------
| Expectations
|--------------------------------------------------------------------------
|
| When you're writing tests, you often need to check that values meet certain conditions. The
| "expect()" function gives you access to a set of "expectations" methods that you can use
| to assert different things. Of course, you may extend the Expectation API at any time.
|
*/

expect()->extend('toBeOne', function () {
    return $this->toBe(1);
});

/*
|--------------------------------------------------------------------------
| Functions
|--------------------------------------------------------------------------
|
| While Pest is very powerful out-of-the-box, you may have some testing code specific to your
| project that you don't want to repeat in every file. Here you can also expose helpers as
| global functions to help you to reduce the number of lines of code in your test files.
|
*/

function something()
{
    // ..
}

/**
 * Print the result of a test.
 *
 * @param mixed $result The result to print.
 * @param string $file The test file from __FILE__.
 * @return void No return value.
 */
function printResult(mixed $result, string $file): void
{
	printf(
		'%s Result: %s%s',
		basename($file),
		$result,
		PHP_EOL
	);
}

/**
 * Returns the same instance for each class unless `$fresh` is true. Debug output is written to
 * STDERR when Pest runs with `--solver-debug`.
 *
 * @template T of Solution
 * @param class-string<T> $class
 * @return T
 */
function solver(string $class, bool $fresh = false): Solution
{
	static $instances = [];

	if ($fresh || !isset($instances[$class])) {
		$instances[$class] = new $class();

		if (SolverDebugPlugin::$enabled) {
			$instances[$class]->setDebugger(fn(string $message) => fwrite(STDERR, $message . PHP_EOL));
		}
	}

	return $instances[$class];
}
