<?php

declare(strict_types=1);

use JPry\AdventOfCode\Puzzle\InvalidPuzzleSelection;
use JPry\AdventOfCode\Puzzle\PuzzleCalendar;
use JPry\AdventOfCode\Puzzle\PuzzleDay;

describe('PuzzleCalendar', function () {
	it('uses the current year as the latest year during December', function () {
		expect(new PuzzleCalendar('2025-12-05 12:00')->latestYear())->toBe(2025);
	});

	it('uses the previous year as the latest year before December', function () {
		expect(new PuzzleCalendar('2026-11-30 23:00')->latestYear())->toBe(2025);
	});

	it('has 12 days from 2025 onward and 25 before', function () {
		$calendar = new PuzzleCalendar();
		expect($calendar->daysIn(2024))->toBe(25)
			->and($calendar->daysIn(2025))->toBe(12);
	});

	it('unlocks puzzles at midnight US Eastern', function () {
		$puzzle = new PuzzleDay(2025, 3);
		expect(new PuzzleCalendar('2025-12-02 23:59:59')->isUnlocked($puzzle))->toBeFalse()
			->and(new PuzzleCalendar('2025-12-03 00:00:00')->isUnlocked($puzzle))->toBeTrue();
	});

	it('parses single days, ranges, and lists', function (string $input, array $expected) {
		expect(new PuzzleCalendar()->parseDays($input, 2024))->toBe($expected);
	})->with([
		['3', [3]],
		['1..4', [1, 2, 3, 4]],
		['1,3,5', [1, 3, 5]],
		['1..3, 7', [1, 2, 3, 7]],
		['2,2,1..2', [2, 1]],
	]);

	it('rejects invalid days', function (string $input) {
		new PuzzleCalendar()->parseDays($input, 2025);
	})->with(['0', '13', '5..3', 'x', '1..'])->throws(InvalidPuzzleSelection::class);

	it('defaults to today during an event', function () {
		$puzzles = new PuzzleCalendar('2025-12-04 08:00')->resolve(null, null);
		expect($puzzles)->toEqual([new PuzzleDay(2025, 4)]);
	});

	it('caps the default day at the last day of the event', function () {
		$puzzles = new PuzzleCalendar('2025-12-25 08:00')->resolve(null, null);
		expect($puzzles)->toEqual([new PuzzleDay(2025, 12)]);
	});

	it('requires a day outside of an event', function () {
		new PuzzleCalendar('2026-03-01')->resolve(null, null);
	})->throws(InvalidPuzzleSelection::class, 'Specify which day');

	it('rejects years without an event', function (int $year) {
		new PuzzleCalendar('2025-12-01')->resolve('1', $year);
	})->with([1, 2014, 2026])->throws(InvalidPuzzleSelection::class, '--year=');
});

describe('PuzzleDay', function () {
	it('builds paths and names', function () {
		$puzzle = new PuzzleDay(2025, 3);
		expect($puzzle->solverClass())->toBe('JPry\\AdventOfCode\\y2025\\day03\\Solver')
			->and(PuzzleDay::relative($puzzle->solverPath()))->toBe('src/y2025/day03/Solver.php')
			->and(PuzzleDay::relative($puzzle->inputPath('test')))->toBe('input/2025/03/test.txt')
			->and(PuzzleDay::relative($puzzle->testPath()))->toBe('tests/Year2025/Day03Test.php')
			->and($puzzle->url())->toBe('https://adventofcode.com/2025/day/3')
			->and((string) $puzzle)->toBe('2025 day 03');
	});
});
