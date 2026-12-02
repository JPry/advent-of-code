<?php

declare(strict_types=1);

use Tempest\Console\Testing\ConsoleTester;
use Tempest\Core\Tempest;

beforeEach(function () {
	$this->errorHandler = get_error_handler();
	$this->exceptionHandler = get_exception_handler();

	$root = dirname(__DIR__, 2);
	$container = Tempest::boot($root, internalStorage: "{$root}/.tempest");
	$this->console = new ConsoleTester($container)->withoutPrompting();
});

// Booting Tempest registers its own error/exception handlers; put PHPUnit's back.
afterEach(function () {
	while (get_error_handler() !== $this->errorHandler && restore_error_handler()) {
	}
	while (get_exception_handler() !== $this->exceptionHandler && restore_exception_handler()) {
	}
});

describe('Console commands', function () {
	it('rejects an invalid part', function () {
		$this->console->call('solve 1 --year=2024 --part=3')
			->assertInvalid()
			->assertSee('--part must be 1 or 2');
	});

	it('explains how to pass option values', function () {
		$this->console->call('solve 1 --year 2024')
			->assertInvalid()
			->assertSee('--year=');
	});

	it('reports a missing solver', function () {
		$this->console->call('solve 1 --year=2016')
			->assertError()
			->assertSee('No solver found for 2016 day 01');
	});

	it('skips downloading input that already exists', function () {
		$this->console->call('input:download 1 --year=2015')
			->assertSuccess();
	})->skip(!is_file(dirname(__DIR__, 2) . '/input/2015/01/input.txt'), 'Needs input/2015/01/input.txt');
});
