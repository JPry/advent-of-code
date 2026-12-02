<?php

declare(strict_types=1);

use JPry\AdventOfCode\PuzzleInput;
use JPry\AdventOfCode\y2026\day01\Solver;

describe('Part 1', function () {
	it('should get the correct result for the test input', function () {
		$result = solver(Solver::class)->part1(PuzzleInput::forDay(2026, 1, 'test'));
		expect($result)->toBe(186276);
	});

	it('should get the correct result for the real input', function () {
		$result = solver(Solver::class)->part1(PuzzleInput::forDay(2026, 1));
		printResult($result, __FILE__);
		expect($result)->toBe(52416072);
	});
});

describe('Part 2', function () {
	it('should get the correct result for the test input', function () {
		$result = solver(Solver::class)->part2(PuzzleInput::forDay(2026, 1, 'test'));
		expect($result)->toBe(193050);
	});

	it('should get the correct result for the real input', function () {
		$result = solver(Solver::class)->part2(PuzzleInput::forDay(2026, 1));
		printResult($result, __FILE__);
		expect($result)->toBe(21901376);
	});
});
