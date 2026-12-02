<?php

declare(strict_types=1);

use JPry\AdventOfCode\Map;
use JPry\AdventOfCode\Point;
use JPry\AdventOfCode\PuzzleInput;

describe('PuzzleInput', function () {
	it('trims trailing whitespace and normalizes line endings', function () {
		$input = PuzzleInput::fromString("a\r\nb\r\n\r\n");
		expect($input->raw())->toBe("a\nb");
	});

	it('splits lines, skipping blanks by default', function () {
		$input = PuzzleInput::fromString("a\n\nb\nc\n");
		expect($input->lines())->toBe(['a', 'b', 'c'])
			->and($input->lines(skipEmpty: false))->toBe(['a', '', 'b', 'c']);
	});

	it('returns no lines for empty input', function () {
		expect(PuzzleInput::fromString("\n")->lines())->toBe([])
			->and(PuzzleInput::fromString('')->sections())->toBe([]);
	});

	it('maps lines with their index', function () {
		$input = PuzzleInput::fromString("a\nb");
		expect($input->mapLines(fn($line, $i) => "{$i}:{$line}"))->toBe(['0:a', '1:b']);
	});

	it('splits into sections on blank lines', function () {
		$sections = PuzzleInput::fromString("47|53\n97|13\n\n75,47,61\n97,61\n")->sections();
		expect($sections)->toHaveCount(2)
			->and($sections[0]->lines())->toBe(['47|53', '97|13'])
			->and($sections[1]->raw())->toBe("75,47,61\n97,61");
	});

	it('extracts all integers including negatives', function () {
		$input = PuzzleInput::fromString("p=0,4 v=3,-3\np=6,3 v=-1,-3");
		expect($input->ints())->toBe([0, 4, 3, -3, 6, 3, -1, -3])
			->and($input->intsPerLine())->toBe([[0, 4, 3, -3], [6, 3, -1, -3]]);
	});

	it('builds a character grid, optionally transformed', function () {
		$input = PuzzleInput::fromString("0.\n12");
		expect($input->chars())->toBe([['0', '.'], ['1', '2']])
			->and($input->chars(fn($c) => is_numeric($c) ? (int) $c : -1))->toBe([[0, -1], [1, 2]]);
	});

	it('passes row and column to the cell callback', function () {
		$input = PuzzleInput::fromString("ab\ncd");
		expect($input->chars(fn($c, $r, $col) => "{$c}{$r}{$col}"))->toBe([['a00', 'b01'], ['c10', 'd11']]);
	});

	it('builds a Map', function () {
		$map = PuzzleInput::fromString("ab\ncd")->grid();
		expect($map)->toBeInstanceOf(Map::class)
			->and($map->getValue(new Point(1, 0)))->toBe('c')
			->and($map->getRowCount())->toBe(2);
	});

	it('resolves the path for a day', function () {
		expect(PuzzleInput::pathForDay(2025, 3, 'test'))->toEndWith('/input/2025/03/test.txt')
			->and(PuzzleInput::pathForDay('2025', '03'))->toEndWith('/input/2025/03/input.txt');
	});

	it('throws for a missing file', function () {
		PuzzleInput::forDay(1999, 1);
	})->throws(InvalidArgumentException::class);
});
