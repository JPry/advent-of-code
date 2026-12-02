<?php
declare(strict_types=1);

namespace JPry\AdventOfCode;

use Closure;

abstract class Solution
{
	/** @var (Closure(string): void)|null */
	private ?Closure $debugger = null;

	abstract public function part1(PuzzleInput $input): mixed;

	abstract public function part2(PuzzleInput $input): mixed;

	/**
	 * @param (Closure(string): void)|null $debugger
	 */
	public function setDebugger(?Closure $debugger): static
	{
		$this->debugger = $debugger;

		return $this;
	}

	/**
	 * Shown by `solve -v`.
	 */
	protected function debug(string ...$messages): void
	{
		if (null === $this->debugger) {
			return;
		}

		foreach ($messages as $message) {
			($this->debugger)($message);
		}
	}
}
