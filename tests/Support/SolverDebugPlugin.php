<?php

declare(strict_types=1);

namespace JPry\AdventOfCode\Tests\Support;

use Pest\Contracts\Plugins\HandlesArguments;

final class SolverDebugPlugin implements HandlesArguments
{
	public const string FLAG = '--solver-debug';

	public static bool $enabled = false;

	public function handleArguments(array $arguments): array
	{
		if (!in_array(self::FLAG, $arguments, true)) {
			return $arguments;
		}

		self::$enabled = true;

		return array_values(array_filter($arguments, fn(string $argument) => self::FLAG !== $argument));
	}
}
