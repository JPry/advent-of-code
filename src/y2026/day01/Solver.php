<?php
declare(strict_types=1);

namespace JPry\AdventOfCode\y2026\day01;

use JPry\AdventOfCode\PuzzleInput;
use JPry\AdventOfCode\Solution;

/**
 * @link https://adventofcode.com/2026/day/1
 */
class Solver extends Solution
{
	public function part1(PuzzleInput $input): mixed
	{
		$numbers = [];
		foreach ($input->ints() as $line) {
			if (!isset($numbers[$line])) {
				$numbers[$line] = 0;
			}
			$numbers[$line]++;
		}

		arsort($numbers);
		$topThree = array_slice($numbers, 0, 3, true);

		return array_reduce(array_keys($topThree), fn($carry, $item) => $carry * $item, 1);
	}

	public function part2(PuzzleInput $input): mixed
	{
		$numbers = [];
		foreach ($input->ints() as $line) {
			if (!isset($numbers[$line])) {
				$numbers[$line] = 0;
			}
			$numbers[$line]++;
		}

		asort($numbers);
		$topThree = array_slice($numbers, 0, 3, true);

		return array_reduce(array_keys($topThree), fn($carry, $item) => $carry * $item, 1);
	}
}
