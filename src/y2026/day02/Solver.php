<?php
declare(strict_types=1);

namespace JPry\AdventOfCode\y2026\day02;

use JPry\AdventOfCode\PuzzleInput;
use JPry\AdventOfCode\Solution;

/**
 * @link https://adventofcode.com/2026/day/2
 */
class Solver extends Solution
{
	public function part1(PuzzleInput $input): mixed
	{
		$waypoints = [
			'r' => 1,
			'o' => 2,
			'y' => 3,
			'g' => 4,
			'b' => 5,
			'v' => 6,
		];
		$program = str_split($input->raw());
		$distance = 0;
		$lastStep = 'r';
		$debug = function () use (&$distance) {
			printf("Distance: %d\n", $distance);
		};
		foreach ($program as $step) {
			if ($step === $lastStep) {
				$distance += 6;
//				$debug();
				continue;
			}

			if ($waypoints[$step] > $waypoints[$lastStep]) {
				$stepDistance = $waypoints[$step] - $waypoints[$lastStep];
			} else {
				$stepDistance = 6 - ($waypoints[$lastStep] - $waypoints[$step]);
			}

			$distance += $stepDistance;
			$lastStep = $step;
//			$debug();
		}

		return $distance;
	}

	public function part2(PuzzleInput $input): mixed
	{
		$order = ['r', 'v', 'b', 'g', 'y', 'o'];
		$characterCounts = $input->raw()
			|> str_split(...)
			|> array_count_values(...);

		$newInput = '';
		array_map(
			function ($key) use (&$newInput, &$characterCounts) {
				$newInput .= str_repeat($key, $characterCounts[$key] ?? 0);
			},
			$order
		);

		return $this->part1(PuzzleInput::fromString($newInput));
	}
}
