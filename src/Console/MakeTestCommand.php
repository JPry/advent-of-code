<?php

declare(strict_types=1);

namespace JPry\AdventOfCode\Console;

use JPry\AdventOfCode\Puzzle\InvalidPuzzleSelection;
use JPry\AdventOfCode\Puzzle\PuzzleCalendar;
use JPry\AdventOfCode\Puzzle\PuzzleDay;
use JPry\AdventOfCode\Puzzle\PuzzleScaffolder;
use Tempest\Console\Console;
use Tempest\Console\ConsoleArgument;
use Tempest\Console\ConsoleCommand;
use Tempest\Console\ExitCode;

final readonly class MakeTestCommand
{
	public function __construct(
		private Console $console,
		private PuzzleCalendar $calendar,
		private PuzzleScaffolder $scaffolder,
	) {}

	#[ConsoleCommand(
		name: 'make:test',
		description: 'Create a Pest test for a puzzle',
		aliases: ['create:test'],
	)]
	public function __invoke(
		#[ConsoleArgument(description: 'Day(s) to create tests for: 3, 1..5, or 1,3,5. Defaults to today')]
		?string $days = null,
		#[ConsoleArgument(description: 'Puzzle year. Defaults to the latest event')]
		?int $year = null,
		#[ConsoleArgument(description: 'Also add an empty dataset to the year\'s Datasets.php', aliases: ['d'])]
		bool $dataset = false,
	): ExitCode {
		try {
			$puzzles = $this->calendar->resolve($days, $year);
		} catch (InvalidPuzzleSelection $e) {
			$this->console->error($e->getMessage());
			return ExitCode::INVALID;
		}

		$this->createTests($puzzles, $dataset);

		return ExitCode::SUCCESS;
	}

	/**
	 * @param list<PuzzleDay> $puzzles
	 */
	public function createTests(array $puzzles, bool $dataset = false): void
	{
		foreach ($puzzles as $puzzle) {
			$created = $this->scaffolder->createTest($puzzle, $dataset);
			if ([] === $created) {
				$this->console->writeln("<style=\"dim\">Test for {$puzzle} already exists, skipping</style>");
			}

			foreach ($created as $path) {
				$this->console->writeln('<style="fg-green">Created</style> ' . PuzzleDay::relative($path));
			}
		}
	}
}
