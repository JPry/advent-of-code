<?php

declare(strict_types=1);

namespace JPry\AdventOfCode\Console;

use InvalidArgumentException;
use JPry\AdventOfCode\DayPuzzle;
use JPry\AdventOfCode\Puzzle\InvalidPuzzleSelection;
use JPry\AdventOfCode\Puzzle\PuzzleCalendar;
use JPry\AdventOfCode\Puzzle\PuzzleDay;
use JPry\AdventOfCode\PuzzleInput;
use JPry\AdventOfCode\Solution;
use Stringable;
use Tempest\Console\Console;
use Tempest\Console\ConsoleArgument;
use Tempest\Console\ConsoleCommand;
use Tempest\Console\ExitCode;
use Tempest\Console\Input\ConsoleArgumentBag;
use Throwable;

final readonly class SolveCommand
{
	public function __construct(
		private Console $console,
		private ConsoleArgumentBag $argumentBag,
		private PuzzleCalendar $calendar,
	) {}

	#[ConsoleCommand(
		name: 'solve',
		description: 'Run puzzle solutions and print the answers with timings',
		help: 'Options take values with an equals sign: solve 3 --year=2024 --part=2 --file=test2. Add -v to show debug() output and stack traces.',
	)]
	public function __invoke(
		#[ConsoleArgument(description: 'Day(s) to run: 3, 1..5, or 1,3,5. Defaults to today')]
		?string $days = null,
		#[ConsoleArgument(description: 'Puzzle year. Defaults to the latest event')]
		?int $year = null,
		#[ConsoleArgument(description: 'Use test.txt instead of input.txt', aliases: ['t'])]
		bool $test = false,
		#[ConsoleArgument(description: 'Use another input file in the day\'s folder (name without .txt)')]
		?string $file = null,
		#[ConsoleArgument(description: 'Only run one part: 1 or 2')]
		?int $part = null,
	): ExitCode {
		try {
			$puzzles = $this->calendar->resolve($days, $year);
		} catch (InvalidPuzzleSelection $e) {
			$this->console->error($e->getMessage());
			return ExitCode::INVALID;
		}

		if (null !== $part && !in_array($part, [1, 2], true)) {
			$this->console->error('--part must be 1 or 2, e.g. --part=2');
			return ExitCode::INVALID;
		}

		$fileName = $file ?? ($test ? 'test' : 'input');
		$parts = null === $part ? [1, 2] : [$part];

		$ok = true;
		foreach ($puzzles as $puzzle) {
			$ok = $this->solve($puzzle, $fileName, $parts, $test) && $ok;
		}

		return $ok ? ExitCode::SUCCESS : ExitCode::ERROR;
	}

	/**
	 * @param list<int> $parts
	 */
	private function solve(PuzzleDay $puzzle, string $fileName, array $parts, bool $test): bool
	{
		$className = $puzzle->solverClass();
		if (!class_exists($className)) {
			$this->console->error("No solver found for {$puzzle}. Create one with: bin/aoc make:day {$puzzle->day} --year={$puzzle->year}");
			return false;
		}

		$solver = new $className($this->console);

		// Older years use DayPuzzle, which handles its own I/O and printing.
		if ($solver instanceof DayPuzzle) {
			$test ? $solver->runTests() : $solver->run();
			return true;
		}

		if (!$solver instanceof Solution) {
			$this->console->error(sprintf('%s must extend %s', $className, Solution::class));
			return false;
		}

		$this->console->writeln("<strong>{$puzzle}</strong> <style=\"dim\">({$fileName}.txt)</style>");

		try {
			$input = PuzzleInput::forDay($puzzle->year, $puzzle->day, $fileName);
		} catch (InvalidArgumentException $e) {
			$this->console->error($e->getMessage());
			return false;
		}

		if ($input->isEmpty()) {
			$this->console->warning(PuzzleDay::relative($puzzle->inputPath($fileName)) . ' is empty');
			return false;
		}

		if ($this->isVerbose()) {
			$solver->setDebugger(fn(string $message) => $this->console->writeln("<style=\"dim\">  {$message}</style>"));
		}

		$ok = true;
		foreach ($parts as $part) {
			$ok = $this->runPart($solver, $part, $input) && $ok;
		}
		$this->console->writeln();

		return $ok;
	}

	private function runPart(Solution $solver, int $part, PuzzleInput $input): bool
	{
		$start = hrtime(true);
		try {
			$result = $part === 1 ? $solver->part1($input) : $solver->part2($input);
		} catch (Throwable $e) {
			$this->console->writeln(sprintf(
				'  Part %d: <style="fg-red">%s: %s</style>',
				$part,
				$e::class,
				$e->getMessage()
			));
			if ($this->isVerbose()) {
				$this->console->writeln($e->getTraceAsString());
			}
			return false;
		}

		$this->console->writeln(sprintf(
			'  Part %d: %s <style="dim">(%s)</style>',
			$part,
			$this->formatResult($result),
			$this->formatDuration(hrtime(true) - $start)
		));

		return true;
	}

	private function formatResult(mixed $result): string
	{
		return match (true) {
			null === $result => '<style="fg-gray">(not implemented)</style>',
			is_bool($result) => '<style="bold fg-green">' . ($result ? 'true' : 'false') . '</style>',
			is_scalar($result), $result instanceof Stringable => "<style=\"bold fg-green\">{$result}</style>",
			default => '<style="bold fg-green">' . json_encode($result) . '</style>',
		};
	}

	private function formatDuration(int $nanoseconds): string
	{
		return match (true) {
			$nanoseconds < 1_000_000 => sprintf('%.1f µs', $nanoseconds / 1_000),
			$nanoseconds < 1_000_000_000 => sprintf('%.1f ms', $nanoseconds / 1_000_000),
			default => sprintf('%.2f s', $nanoseconds / 1_000_000_000),
		};
	}

	private function isVerbose(): bool
	{
		return $this->argumentBag->has('v', 'verbose');
	}
}
