<?php

declare(strict_types=1);

namespace JPry\AdventOfCode\Console;

use JPry\AdventOfCode\Puzzle\AdventOfCodeClient;
use JPry\AdventOfCode\Puzzle\InvalidPuzzleSelection;
use JPry\AdventOfCode\Puzzle\PuzzleCalendar;
use JPry\AdventOfCode\Puzzle\PuzzleDay;
use JPry\AdventOfCode\Puzzle\PuzzleScaffolder;
use RuntimeException;
use Tempest\Console\Console;
use Tempest\Console\ConsoleArgument;
use Tempest\Console\ConsoleCommand;
use Tempest\Console\ExitCode;

final readonly class DownloadInputCommand
{
	public function __construct(
		private Console $console,
		private PuzzleCalendar $calendar,
		private PuzzleScaffolder $scaffolder,
		private AdventOfCodeClient $client,
	) {}

	#[ConsoleCommand(
		name: 'input:download',
		description: 'Download puzzle input from adventofcode.com',
		aliases: ['input'],
		help: 'Skips days whose input.txt already has content, and days that haven\'t unlocked yet. Requires AOC_SESSION in .env.',
	)]
	public function __invoke(
		#[ConsoleArgument(description: 'Day(s) to download: 3, 1..5, or 1,3,5. Defaults to today')]
		?string $days = null,
		#[ConsoleArgument(description: 'Puzzle year. Defaults to the latest event')]
		?int $year = null,
	): ExitCode {
		try {
			$puzzles = $this->calendar->resolve($days, $year);
		} catch (InvalidPuzzleSelection $e) {
			$this->console->error($e->getMessage());
			return ExitCode::INVALID;
		}

		return $this->download(...$puzzles) ? ExitCode::SUCCESS : ExitCode::ERROR;
	}

	/**
	 * @return bool Whether all downloads succeeded. Skipped days count as success.
	 */
	public function download(PuzzleDay ...$puzzles): bool
	{
		$ok = true;
		foreach ($puzzles as $puzzle) {
			if ($this->scaffolder->hasInput($puzzle)) {
				$this->console->writeln("<style=\"dim\">Input for {$puzzle} already exists, skipping</style>");
				continue;
			}

			if (!$this->calendar->isUnlocked($puzzle)) {
				$unlocks = $this->calendar->unlocksAt($puzzle)->format('M j, Y g:i A T');
				$this->console->writeln("<style=\"dim\">{$puzzle} unlocks {$unlocks}, skipping</style>");
				continue;
			}

			try {
				$path = $this->scaffolder->saveInput($puzzle, $this->client->fetchInput($puzzle));
			} catch (RuntimeException $e) {
				$this->console->error("Could not download input for {$puzzle}: {$e->getMessage()}");
				$ok = false;
				continue;
			}

			$this->console->writeln('<style="fg-green">Downloaded</style> ' . PuzzleDay::relative($path));
		}

		return $ok;
	}
}
