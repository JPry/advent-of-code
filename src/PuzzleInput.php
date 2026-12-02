<?php
declare(strict_types=1);

namespace JPry\AdventOfCode;

use InvalidArgumentException;
use Stringable;

/**
 * Immutable wrapper around a puzzle's input text, with common parsing helpers.
 *
 * Solvers receive one of these and never need to touch the filesystem.
 */
final class PuzzleInput implements Stringable
{
	private readonly string $raw;

	public function __construct(string $raw)
	{
		// Normalize Windows line endings, and drop trailing whitespace/newlines.
		$this->raw = rtrim(str_replace("\r\n", "\n", $raw));
	}

	public static function fromString(string $raw): self
	{
		return new self($raw);
	}

	/**
	 * Load a file from disk.
	 *
	 * @throws InvalidArgumentException When the file does not exist.
	 */
	public static function fromFile(string $path): self
	{
		if (!is_file($path)) {
			throw new InvalidArgumentException(sprintf('Input file not found: %s', $path));
		}

		return new self((string) file_get_contents($path));
	}

	/**
	 * Load a file for a specific puzzle day, e.g. input/2025/03/test.txt.
	 *
	 * @param string $name The file name without extension ("input", "test", "test2", ...).
	 */
	public static function forDay(int|string $year, int|string $day, string $name = 'input'): self
	{
		return self::fromFile(self::pathForDay($year, $day, $name));
	}

	public static function pathForDay(int|string $year, int|string $day, string $name = 'input'): string
	{
		return sprintf('%s/input/%d/%02d/%s.txt', dirname(__DIR__), (int) $year, (int) $day, $name);
	}

	/**
	 * The full input, with trailing whitespace removed.
	 */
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
	 * The input split into lines.
	 *
	 * @param bool $skipEmpty Whether to drop blank lines.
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
	 * Map each line through a callback.
	 *
	 * @template T
	 * @param callable(string, int): T $callback Receives the line and its index.
	 * @return T[]
	 */
	public function mapLines(callable $callback): array
	{
		$lines = $this->lines();

		return array_map($callback, $lines, array_keys($lines));
	}

	/**
	 * Blocks of input separated by blank lines, each as its own PuzzleInput.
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
	 * Every integer (including negatives) found anywhere in the input.
	 *
	 * @return int[]
	 */
	public function ints(): array
	{
		preg_match_all('/-?\d+/', $this->raw, $matches);

		return array_map('intval', $matches[0]);
	}

	/**
	 * Every integer on each line, as one array per line.
	 *
	 * @return int[][]
	 */
	public function intsPerLine(): array
	{
		return $this->mapLines(fn(string $line) => self::fromString($line)->ints());
	}

	/**
	 * The input as a 2D array of characters (or transformed cells).
	 *
	 * @param callable(string, int, int): mixed|null $cell Optional transform, receives (char, row, column).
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
	 * The input as a Map (grid) of characters, or of transformed cells.
	 *
	 * @param callable(string, int, int): mixed|null $cell Optional transform, receives (char, row, column).
	 */
	public function grid(?callable $cell = null): Map
	{
		return new Map($this->chars($cell));
	}
}
