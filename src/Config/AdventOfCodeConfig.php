<?php

declare(strict_types=1);

namespace JPry\AdventOfCode\Config;

final class AdventOfCodeConfig
{
	public function __construct(
		public ?string $session = null,
		// AoC's automation guidelines ask scripts to identify themselves.
		public string $userAgent = 'github.com/JPry/advent-of-code',
		public string $baseUri = 'https://adventofcode.com',
	) {}
}
