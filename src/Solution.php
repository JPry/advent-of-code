<?php
declare(strict_types=1);

namespace JPry\AdventOfCode;

use Symfony\Component\Console\Output\OutputInterface;

/**
 * Base class for puzzle solutions (2025 onward).
 *
 * A solution only turns input into answers: the runner (the `solve` command or a test)
 * is responsible for loading input, printing results, and timing.
 */
abstract class Solution
{
	private ?OutputInterface $output = null;

	abstract public function part1(PuzzleInput $input): mixed;

	abstract public function part2(PuzzleInput $input): mixed;

	/**
	 * Used by the runner so that debug() can write to the console.
	 */
	public function setOutput(?OutputInterface $output): static
	{
		$this->output = $output;

		return $this;
	}

	/**
	 * Write a debug message. Only shown when the command is run with -v (or more).
	 */
	protected function debug(string ...$messages): void
	{
		if ($this->output?->isVerbose()) {
			foreach ($messages as $message) {
				$this->output->writeln("<comment>{$message}</comment>");
			}
		}
	}
}
