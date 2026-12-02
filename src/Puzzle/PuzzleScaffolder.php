<?php

declare(strict_types=1);

namespace JPry\AdventOfCode\Puzzle;

use RuntimeException;

final readonly class PuzzleScaffolder
{
	/**
	 * @return list<string>
	 */
	public function createSolver(PuzzleDay $puzzle): array
	{
		return $this->writeIfMissing($puzzle->solverPath(), $this->renderStub('solver', $puzzle));
	}

	/**
	 * @return list<string>
	 */
	public function createInputFiles(PuzzleDay $puzzle): array
	{
		$created = [];
		foreach (['input', 'test'] as $name) {
			$created = [...$created, ...$this->writeIfMissing($puzzle->inputPath($name), '')];
		}

		return $created;
	}

	/**
	 * @return list<string>
	 */
	public function createTest(PuzzleDay $puzzle, bool $withDataset = false): array
	{
		$created = $this->writeIfMissing($puzzle->testPath(), $this->renderStub('test', $puzzle));

		if ($withDataset) {
			$datasetFile = "{$puzzle->testDirectory()}/Datasets.php";
			$created = [...$created, ...$this->writeIfMissing($datasetFile, "<?php\n\n")];

			$name = "day{$puzzle->day}";
			if (!str_contains((string) file_get_contents($datasetFile), "dataset('{$name}'")) {
				file_put_contents($datasetFile, "dataset('{$name}', function () {\n\n});\n\n", FILE_APPEND);
			}
		}

		return $created;
	}

	public function hasInput(PuzzleDay $puzzle): bool
	{
		$path = $puzzle->inputPath();

		return is_file($path) && '' !== trim((string) file_get_contents($path));
	}

	public function saveInput(PuzzleDay $puzzle, string $contents): string
	{
		$path = $puzzle->inputPath();
		$this->ensureDirectory(dirname($path));
		$this->write($path, $contents);

		return $path;
	}

	/**
	 * @return list<string>
	 */
	private function writeIfMissing(string $path, string $contents): array
	{
		if (file_exists($path)) {
			return [];
		}

		$this->ensureDirectory(dirname($path));
		$this->write($path, $contents);

		return [$path];
	}

	private function write(string $path, string $contents): void
	{
		if (false === file_put_contents($path, $contents)) {
			throw new RuntimeException("Could not write {$path}");
		}
	}

	private function ensureDirectory(string $directory): void
	{
		if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
			throw new RuntimeException("Could not create directory {$directory}");
		}
	}

	private function renderStub(string $name, PuzzleDay $puzzle): string
	{
		return strtr((string) file_get_contents(__DIR__ . "/Stubs/{$name}.stub"), [
			'{{YEAR}}' => (string) $puzzle->year,
			'{{DAY}}' => $puzzle->paddedDay(),
			'{{DAY_NUMBER}}' => (string) $puzzle->day,
			'{{URL}}' => $puzzle->url(),
		]);
	}
}
