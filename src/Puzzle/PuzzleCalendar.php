<?php

declare(strict_types=1);

namespace JPry\AdventOfCode\Puzzle;

use DateTimeImmutable;
use DateTimeZone;

final readonly class PuzzleCalendar
{
	public const string TIMEZONE = 'America/New_York';

	public const int FIRST_YEAR = 2015;

	/**
	 * @param string|null $now Fixed time for tests, e.g. "2025-12-03 00:00".
	 */
	public function __construct(
		private ?string $now = null,
	) {}

	public function now(): DateTimeImmutable
	{
		return new DateTimeImmutable($this->now ?? 'now', new DateTimeZone(self::TIMEZONE));
	}

	public function latestYear(): int
	{
		$now = $this->now();
		$year = (int) $now->format('Y');

		return (int) $now->format('n') === 12 ? $year : $year - 1;
	}

	public function daysIn(int $year): int
	{
		return $year >= 2025 ? 12 : 25;
	}

	public function unlocksAt(PuzzleDay $puzzle): DateTimeImmutable
	{
		return new DateTimeImmutable(
			sprintf('%d-12-%02d 00:00:00', $puzzle->year, $puzzle->day),
			new DateTimeZone(self::TIMEZONE)
		);
	}

	public function isUnlocked(PuzzleDay $puzzle): bool
	{
		return $this->now() >= $this->unlocksAt($puzzle);
	}

	/**
	 * @return list<PuzzleDay>
	 * @throws InvalidPuzzleSelection
	 */
	public function resolve(?string $days, ?int $year): array
	{
		$year ??= $this->latestYear();
		$this->validateYear($year);

		$numbers = null === $days || '' === trim($days)
			? [$this->today($year)]
			: $this->parseDays($days, $year);

		return array_map(fn(int $day) => new PuzzleDay($year, $day), $numbers);
	}

	/**
	 * @return list<int>
	 * @throws InvalidPuzzleSelection
	 */
	public function parseDays(string $days, int $year): array
	{
		$max = $this->daysIn($year);
		$result = [];

		foreach (explode(',', $days) as $part) {
			$part = trim($part);
			if (preg_match('/^(\d+)\.\.(\d+)$/', $part, $matches)) {
				[$start, $end] = [(int) $matches[1], (int) $matches[2]];
				if ($start > $end) {
					throw new InvalidPuzzleSelection("Invalid day range \"{$part}\": the start is after the end.");
				}
				$numbers = range($start, $end);
			} elseif (ctype_digit($part)) {
				$numbers = [(int) $part];
			} else {
				throw new InvalidPuzzleSelection(
					"Invalid day \"{$part}\". Use a number (3), a range (1..5), or a list (1,3,5)."
				);
			}

			foreach ($numbers as $day) {
				if ($day < 1 || $day > $max) {
					throw new InvalidPuzzleSelection("Day {$day} doesn't exist: {$year} has days 1-{$max}.");
				}
				$result[$day] = $day;
			}
		}

		return array_values($result);
	}

	/**
	 * @throws InvalidPuzzleSelection
	 */
	public function validateYear(int $year): void
	{
		$latest = $this->latestYear();
		if ($year < self::FIRST_YEAR || $year > $latest) {
			throw new InvalidPuzzleSelection(sprintf(
				'Invalid year %d: expected %d-%d. Pass options with an equals sign, e.g. --year=%d.',
				$year,
				self::FIRST_YEAR,
				$latest,
				$latest
			));
		}
	}

	/**
	 * @throws InvalidPuzzleSelection
	 */
	private function today(int $year): int
	{
		$now = $this->now();
		if ((int) $now->format('Y') !== $year || (int) $now->format('n') !== 12) {
			throw new InvalidPuzzleSelection('No puzzle unlocks today. Specify which day(s) to use.');
		}

		return min((int) $now->format('j'), $this->daysIn($year));
	}
}
