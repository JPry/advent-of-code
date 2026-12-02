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

final readonly class MakeDayCommand
{
	public function __construct(
		private Console $console,
		private PuzzleCalendar $calendar,
		private PuzzleScaffolder $scaffolder,
		private DownloadInputCommand $downloadInput,
		private MakeTestCommand $makeTest,
	) {}

	#[ConsoleCommand(
		name: 'make:day',
		description: 'Create the solver and input files for a puzzle',
		aliases: ['new', 'create:day'],
	)]
	public function __invoke(
		#[ConsoleArgument(description: 'Day(s) to create: 3, 1..5, or 1,3,5. Defaults to today')]
		?string $days = null,
		#[ConsoleArgument(description: 'Puzzle year. Defaults to the latest event')]
		?int $year = null,
		#[ConsoleArgument(description: 'Also download the puzzle input', aliases: ['d'])]
		bool $download = false,
		#[ConsoleArgument(description: 'Also create a Pest test', aliases: ['t'])]
		bool $test = false,
	): ExitCode {
		try {
			$puzzles = $this->calendar->resolve($days, $year);
		} catch (InvalidPuzzleSelection $e) {
			$this->console->error($e->getMessage());
			return ExitCode::INVALID;
		}

		foreach ($puzzles as $puzzle) {
			$created = [
				...$this->scaffolder->createSolver($puzzle),
				...$this->scaffolder->createInputFiles($puzzle),
			];

			if ([] === $created) {
				$this->console->writeln("<style=\"dim\">Files for {$puzzle} already exist, skipping</style>");
			}

			foreach ($created as $path) {
				$this->console->writeln('<style="fg-green">Created</style> ' . PuzzleDay::relative($path));
			}
		}

		if ($test) {
			$this->makeTest->createTests($puzzles);
		}

		if ($download && !$this->downloadInput->download(...$puzzles)) {
			return ExitCode::ERROR;
		}

		return ExitCode::SUCCESS;
	}
}
