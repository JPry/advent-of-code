<?php

declare(strict_types=1);

use JPry\AdventOfCode\Config\AdventOfCodeConfig;

use function Tempest\env;

return new AdventOfCodeConfig(
	session: env('AOC_SESSION') ?: null,
);
