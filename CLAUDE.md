# CLAUDE.md

Advent of Code solutions across many years. PHP is the main implementation; there is also a newer
TypeScript (Bun) runner in `ts/` and a legacy 2020 oclif project in `js/`.

## Puzzle-solving policy (most important)

I solve the puzzles myself. **Never write, complete, or directly reveal a solution to a puzzle**, in any
language, not even partially or as pseudocode that amounts to the answer. This includes:

- Don't fill in `part1`/`part2` bodies, or write puzzle-specific logic in solver files.
- Don't state the answer, the key insight, or the algorithm that cracks a puzzle unless I explicitly
  ask for a hint, and even then give the smallest nudge that helps (a question, a concept to look up,
  a pointer to where my reasoning goes wrong) rather than the approach.
- Answering questions *about* a puzzle is fine: clarifying what the puzzle text means, explaining a
  general concept or algorithm in the abstract, explaining PHP/TS language behavior, or pointing out
  a bug in my code (describe what's wrong, don't rewrite the solution).

Framework/tooling work (CLI commands, input parsing helpers, test harness, templates) is fair game.

## Code comments

Only comment when it's needed to explain something that isn't intuitive or obvious from the code.
Don't write multi-line comments explaining something that isn't directly relevant to the code they're
attached to (e.g. explaining how the framework works in the file that boots it). Don't restate
what a well-named method, property or parameter already says.

## Commits

- Only commit when I explicitly ask. I review all commits manually.
- **No `Co-Authored-By` trailer** or other attribution lines in commit messages.
- Style: small, focused commits; a single-line imperative subject ("Add …", "Set …", "Use …",
  "Allow …"), no body. Split unrelated changes into separate commits.

## PHP framework

- PHP 8.6. CLI at `bin/aoc`, built on Tempest console (`tempest/console`, standalone, not the full
  framework). Needs `.env` with `AOC_SESSION=` (copy `.env.sample`).
- Commands:
  - `bin/aoc solve [days] [--year=Y] [-t] [--file=name] [--part=1|2] [-v]` runs solvers and prints
    each answer with timing. `-t` uses `test.txt`, `--file=test2` any file in the day's input dir,
    `-v` shows `debug()` output and stack traces.
  - `bin/aoc make:day [days] [--year=Y] [-d] [-t]` (aliases `new`, `create:day`) creates the solver
    from `src/Puzzle/Stubs/solver.stub` plus empty `input/YYYY/DD/{input,test}.txt`. `-d` downloads
    input, `-t` creates a Pest test.
  - `bin/aoc input:download [days] [--year=Y]` (alias `input`) skips non-empty files and locked days.
  - `bin/aoc make:test [days] [--year=Y] [-d]` (alias `create:test`) creates a Pest test, `-d` also
    adds a dataset to `tests/YearYYYY/Datasets.php`.
  - Days: `3`, `1..5`, `1,3,5`, or a mix. Default day is today during an event; default year is the
    latest event. Puzzles unlock at midnight US Eastern; 2025 onward has 12 days.
  - **Option values need `=`** (`--year=2024`). Tempest reads `--year 2024` as a `true` flag plus a
    stray positional argument. Short flags (`-t`, `-d`) can't take values. `-v`, `-h` and `-f` are
    reserved Tempest global flags.
- Layout (Tempest style: thin attribute-based commands, services injected by the container):
  - `src/Console/` – commands (`#[ConsoleCommand]` methods, discovered automatically).
  - `src/Puzzle/` – services: `PuzzleCalendar` (day/year parsing, unlock times), `PuzzleDay`
    (value object for paths and class names), `PuzzleScaffolder` (creates files from `Stubs/`),
    `AdventOfCodeClient` (Guzzle HTTP).
  - `src/Config/` – `*.config.php` files: `aoc.config.php` (`AdventOfCodeConfig`, reads env),
    `console.config.php`, `discovery.config.php`.
- Discovery autoloads classes it scans, so `discovery.config.php` excludes `src/yYYYY/`. Several
  old solvers fatal on load (e.g. 2022 day 10's signature mismatch), and discovering them would
  break the whole CLI. Keep that exclusion.
- Set `DISCOVERY_CACHE=false` in `.env`, otherwise the command overview warns that the cache is
  invalid.
- Namespace `JPry\AdventOfCode\` → `src/` (PSR-4). Solvers are `JPry\AdventOfCode\yYYYY\dayDD\Solver`.

### Two solver styles

- **2025 onward: `Solution`** (`src/Solution.php`). Implement
  `part1(PuzzleInput $input): mixed` and `part2(...)` and return the answer. The `solve` command
  loads input, prints results, and times them. Use `$this->debug()` for `-v`-only output.
  Solvers should not touch the filesystem.
- **Older years: `DayPuzzle`** (`src/DayPuzzle.php`): `part1()/part2()` load files and call
  `part1Logic()/part2Logic()`; `returnPart1()`, `returnTest1($input)` etc. are used by tests.
  Leave these as-is; don't migrate old solutions unless asked.
- 2017 and earlier use their own ad-hoc layouts (`part1.php`, `index.php`, etc.).

### Helpers

- `PuzzleInput` (`src/PuzzleInput.php`): `fromString()`, `fromFile()`, `forDay($y, $d, 'test')`,
  `raw()`, `lines()`, `mapLines()`, `sections()` (blank-line separated), `ints()`, `intsPerLine()`,
  `chars(?fn)`, `grid(?fn)` → `Map`.
  Not to be confused with `src/Input.php`, the file locator used by `DayPuzzle`.
- `Map` / `Point` / `MovablePoint` for grid puzzles (`getValue`, `getPointsAround`,
  `getOrthogonalPointsAround`, `walkMap`, `Point::north()` etc.).
- Stubs: `src/Puzzle/Stubs/{solver,test}.stub` with `{{YEAR}}`, `{{DAY}}` (padded),
  `{{DAY_NUMBER}}`, `{{URL}}`. The old `src/yYYYY/template/` folders are no longer used.

### Tests

- Pest: `vendor/bin/pest`. Suites in `phpunit.xml`: `Framework` (`tests/Framework`) and
  `Yearly Tests` (`tests/YearYYYY/DayDDTest.php`, datasets in `tests/YearYYYY/Datasets.php`).
  `printResult()` helper is in `tests/Pest.php`.
- `solver(Solver::class)` (in `tests/Pest.php`) returns a shared `Solution` instance per class (`fresh: true` for a new one). With `vendor/bin/pest --solver-debug`
  it sends `$this->debug()` output to STDERR. The flag is a local Pest plugin
  (`tests/Support/SolverDebugPlugin.php`, registered under `extra.pest.plugins` in `composer.json`;
  run `composer dump-autoload` after changing it). PHPUnit already uses `--debug`.
- Pest 5. Known baseline: 2024 Day04 and Day06 tests fail (unfinished puzzles). Not regressions.
- Command tests use `Tempest\Console\Testing\ConsoleTester` with a container from `Tempest::boot()`
  (see `tests/Framework/ConsoleCommandsTest.php`, which also restores PHPUnit's error handlers).

## TypeScript (`ts/`)

- Run with Bun: `bun ts/index.ts solve [day] [year] [-t] [-d]` (commander). Currently all solvers
  live in the `daySolvers` object in `ts/index.ts` and print their own output.
- Reads the same `input/YYYY/DD/` files as PHP. Use `bin/aoc` for downloading/scaffolding input.
- Utilities in `ts/utils/` (`map.ts` grid class). Note `index.ts` imports it as `Map`, which shadows
  the built-in `Map` in that file.

## JS (`js/`)

Legacy 2020 oclif v1 project with its own `data/` directory. Treat as frozen.

## Input files

- Layout: `input/YYYY/DD/input.txt` (gitignored — AoC asks that inputs not be published) and
  `test.txt` (example input, committed). Never commit real puzzle inputs.
- AoC unlocks puzzles at midnight US Eastern; 2025 onward has 12 days instead of 25.
- When making automated requests to adventofcode.com, keep them minimal and cached, per AoC's
  automation guidelines.
