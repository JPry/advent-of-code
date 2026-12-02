<?php

declare(strict_types=1);

namespace JPry\AdventOfCode\Puzzle;

use Stringable;

final readonly class PuzzleDay implements Stringable
{
	public function __construct(
		public int $year,
		public int $day,
	) {}

	public function paddedDay(): string
	{
		return sprintf('%02d', $this->day);
	}

	/**
	 * @return class-string
	 */
	public function solverClass(): string
	{
		return "JPry\\AdventOfCode\\y{$this->year}\\day{$this->paddedDay()}\\Solver";
	}

	public function solverDirectory(): string
	{
		return self::root("src/y{$this->year}/day{$this->paddedDay()}");
	}

	public function solverPath(): string
	{
		return "{$this->solverDirectory()}/Solver.php";
	}

	public function inputDirectory(): string
	{
		return self::root("input/{$this->year}/{$this->paddedDay()}");
	}

	/**
	 * @param string $name File name without the .txt extension.
	 */
	public function inputPath(string $name = 'input'): string
	{
		return "{$this->inputDirectory()}/{$name}.txt";
	}

	public function testDirectory(): string
	{
		return self::root("tests/Year{$this->year}");
	}

	public function testPath(): string
	{
		return "{$this->testDirectory()}/Day{$this->paddedDay()}Test.php";
	}

	public function url(): string
	{
		return "https://adventofcode.com/{$this->year}/day/{$this->day}";
	}

	public function __toString(): string
	{
		return "{$this->year} day {$this->paddedDay()}";
	}

	public static function root(string $path = ''): string
	{
		return rtrim(dirname(__DIR__, 2) . '/' . ltrim($path, '/'), '/');
	}

	public static function relative(string $path): string
	{
		$root = self::root() . '/';

		return str_starts_with($path, $root) ? substr($path, strlen($root)) : $path;
	}
}
