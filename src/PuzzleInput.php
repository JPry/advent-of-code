<?php
declare(strict_types=1);

namespace JPry\AdventOfCode;

use InvalidArgumentException;
use JPry\AdventOfCode\Puzzle\PuzzleDay;
use Stringable;

final class PuzzleInput implements Stringable
{
	private readonly string $raw;

	public function __construct(string $raw)
	{
		$this->raw = rtrim(str_replace("\r\n", "\n", $raw));
	}

	public static function fromString(string $raw): self
	{
		return new self($raw);
	}

	/**
	 * @throws InvalidArgumentException
	 */
	public static function fromFile(string $path): self
	{
		if (!is_file($path)) {
			throw new InvalidArgumentException(sprintf('Input file not found: %s', $path));
		}

		return new self((string) file_get_contents($path));
	}

	/**
	 * @param string $name File name without the .txt extension.
	 */
	public static function forDay(int|string $year, int|string $day, string $name = 'input'): self
	{
		return self::fromFile(self::pathForDay($year, $day, $name));
	}

	public static function pathForDay(int|string $year, int|string $day, string $name = 'input'): string
	{
		return new PuzzleDay((int) $year, (int) $day)->inputPath($name);
	}

	public function raw(): string
	{
		return $this->raw;
	}

	public function __toString(): string
	{
		return $this->raw;
	}

	public function isEmpty(): bool
	{
		return '' === $this->raw;
	}

	/**
	 * @return string[]
	 */
	public function lines(bool $skipEmpty = true): array
	{
		if ($this->isEmpty()) {
			return [];
		}

		$lines = explode("\n", $this->raw);

		return $skipEmpty ? array_values(array_filter($lines, fn(string $line) => '' !== trim($line))) : $lines;
	}

	/**
	 * @template T
	 * @param callable(string $line, int $index): T $callback
	 * @return T[]
	 */
	public function mapLines(callable $callback): array
	{
		$lines = $this->lines();

		return array_map($callback, $lines, array_keys($lines));
	}

	/**
	 * Blocks separated by blank lines.
	 *
	 * @return self[]
	 */
	public function sections(): array
	{
		if ($this->isEmpty()) {
			return [];
		}

		return array_map(
			fn(string $section) => new self($section),
			preg_split('/\n[ \t]*\n/', $this->raw)
		);
	}

	/**
	 * @return int[]
	 */
	public function ints(): array
	{
		preg_match_all('/-?\d+/', $this->raw, $matches);

		return array_map('intval', $matches[0]);
	}

	/**
	 * @return int[][]
	 */
	public function intsPerLine(): array
	{
		return $this->mapLines(fn(string $line) => self::fromString($line)->ints());
	}

	/**
	 * @param callable(string $char, int $row, int $column): mixed|null $cell
	 * @return array<int, array<int, mixed>>
	 */
	public function chars(?callable $cell = null): array
	{
		$grid = [];
		foreach ($this->lines() as $row => $line) {
			$chars = str_split($line);
			$grid[$row] = null === $cell
				? $chars
				: array_map(fn(string $char, int $column) => $cell($char, $row, $column), $chars, array_keys($chars));
		}

		return $grid;
	}

	/**
	 * @param callable(string $char, int $row, int $column): mixed|null $cell
	 */
	public function grid(?callable $cell = null): Map
	{
		return new Map($this->chars($cell));
	}
}
