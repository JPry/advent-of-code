<?php

namespace JPry\AdventOfCode\Command;

use InvalidArgumentException;
use JPry\AdventOfCode\DayPuzzle;
use JPry\AdventOfCode\PuzzleInput;
use JPry\AdventOfCode\Solution;
use JPry\AdventOfCode\Utils\DayArgument;
use JPry\AdventOfCode\Utils\YearOption;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;

/**
 * Class Solve
 *
 * @since %VERSION%
 */
class Solve extends Command
{
	use DayArgument;
	use YearOption;

	protected function configure(): void
	{
		$this
			->setName('solve')
			->setDescription('Solve a puzzle')
			->configureDayArgument()
			->configureYearOption()
			->addOption(
				'test',
				't',
				InputOption::VALUE_NONE,
				'Run against test.txt instead of input.txt'
			)
			->addOption(
				'file',
				'f',
				InputOption::VALUE_REQUIRED,
				'Run against a specific input file name (without .txt), e.g. "test2"'
			)
			->addOption(
				'part',
				'p',
				InputOption::VALUE_REQUIRED,
				'Only run one part (1 or 2)'
			);
	}

	protected function execute(InputInterface $input, OutputInterface $output): int
	{
		$days = $this->normalizeDays($input->getArgument('days'));
		$year = $input->getOption('year');
		$doTests = (bool) $input->getOption('test');
		$fileName = $input->getOption('file') ?? ($doTests ? 'test' : 'input');

		$part = $input->getOption('part');
		if (null !== $part && !in_array($part, ['1', '2'], true)) {
			$output->writeln('<error>--part must be 1 or 2</error>');
			return Command::FAILURE;
		}
		$parts = null === $part ? [1, 2] : [(int) $part];

		$status = Command::SUCCESS;
		foreach ($days as $day) {
			$className = "{$this->getBaseNamespace()}\\y{$year}\\day{$day}\\Solver";
			if (!class_exists($className)) {
				$output->writeln(sprintf('<error>No solver found for %s day %s (%s)</error>', $year, $day, $className));
				$status = Command::FAILURE;
				continue;
			}

			$solver = new $className($output);

			// Older years use DayPuzzle, which handles its own I/O and printing.
			if ($solver instanceof DayPuzzle) {
				$doTests ? $solver->runTests() : $solver->run();
				continue;
			}

			if (!$solver instanceof Solution) {
				$output->writeln(sprintf('<error>%s must extend %s</error>', $className, Solution::class));
				$status = Command::FAILURE;
				continue;
			}

			if (!$this->runSolution($solver->setOutput($output), $year, $day, $fileName, $parts, $output)) {
				$status = Command::FAILURE;
			}
		}

		return $status;
	}

	/**
	 * @param int[] $parts
	 * @return bool Whether everything ran without error.
	 */
	private function runSolution(
		Solution $solver,
		string $year,
		string $day,
		string $fileName,
		array $parts,
		OutputInterface $output
	): bool {
		$output->writeln(sprintf('<info>%s day %s</info> <comment>(%s.txt)</comment>', $year, $day, $fileName));

		try {
			$puzzleInput = PuzzleInput::forDay($year, $day, $fileName);
		} catch (InvalidArgumentException $e) {
			$output->writeln("<error>{$e->getMessage()}</error>");
			return false;
		}

		if ($puzzleInput->isEmpty()) {
			$output->writeln(sprintf(
				'<warning>%s is empty</warning>',
				PuzzleInput::pathForDay($year, $day, $fileName)
			));
			return false;
		}

		$ok = true;
		foreach ($parts as $part) {
			$method = "part{$part}";
			$start = hrtime(true);
			try {
				$result = $solver->{$method}($puzzleInput);
			} catch (Throwable $e) {
				$output->writeln(sprintf('  Part %d: <error>%s: %s</error>', $part, $e::class, $e->getMessage()));
				if ($output->isVerbose()) {
					$output->writeln($e->getTraceAsString());
				}
				$ok = false;
				continue;
			}

			$output->writeln(sprintf(
				'  Part %d: <options=bold>%s</> <comment>(%s)</comment>',
				$part,
				$this->formatResult($result),
				$this->formatDuration(hrtime(true) - $start)
			));
		}

		$output->writeln('');

		return $ok;
	}

	private function formatResult(mixed $result): string
	{
		return match (true) {
			null === $result => '<fg=gray>(not implemented)</>',
			is_bool($result) => $result ? 'true' : 'false',
			is_scalar($result) || $result instanceof \Stringable => (string) $result,
			default => json_encode($result),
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

	protected function getBaseNamespace(): string
	{
		return 'JPry\\AdventOfCode';
	}
}
