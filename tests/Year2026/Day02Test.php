<?php

declare(strict_types=1);

use JPry\AdventOfCode\PuzzleInput;
use JPry\AdventOfCode\y2026\day02\Solver;

describe('Part 1', function () {
	it('should get the correct result for the test input', function () {
		$solver = solver(Solver::class);

		$result = $solver->part1(PuzzleInput::fromString('obbvb'));
		expect($result)->toBe(16);

		$result = $solver->part1(PuzzleInput::fromString('roygbv'));
		expect($result)->toBe(11);

		$result = $solver->part1(PuzzleInput::fromString('vbgyor'));
		expect($result)->toBe(30);

		$result = $solver->part1(PuzzleInput::fromString('vvvvvv'));
		expect($result)->toBe(35);
	});

	it('should get the correct result for the real input', function () {
		$result = solver(Solver::class)->part1(PuzzleInput::forDay(2026, 2));
		expect($result)->toBe(3840);
		printResult($result, __FILE__);
	});
});

describe('Part 2', function () {
	it('should get the correct result for the test input', function () {
		$solver = solver(Solver::class);

		$result = $solver->part2(PuzzleInput::fromString('rybryb'));
		expect($result)->toBe(32);

		$result = $solver->part2(PuzzleInput::fromString('vrvbvg'));
		expect($result)->toBe(33);

		$result = $solver->part2(PuzzleInput::fromString('groovyyoyo'));
		expect($result)->toBe(55);

		$result = $solver->part2(PuzzleInput::fromString('roygbvroygbvroygbv'));
		expect($result)->toBe(103);
	});

	it('should get the correct result for the real input', function () {
		$result = solver(Solver::class)->part2(PuzzleInput::forDay(2026, 2));
		expect($result)->toBe(6493);
		printResult($result, __FILE__);
	});
});
