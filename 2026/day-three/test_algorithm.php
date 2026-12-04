<?php
// Too lazy to use a decent testing library
require("./Map.php");

function expect_count(string $raw_map, int $expected)
{
  $map = new Map(trim($raw_map));

  return ($map->count_squares() === $expected);
}

$tests = [
  expect_count(
    <<<'TEXT'
#.###
.##.#
##.##
.#.#.
.##.#
TEXT,
    1
  ),
  expect_count(
    <<<'TEXT'
#...#..
.......
..#...#
.......
#...#..
.......
..#...#
TEXT,
    2
  ),
  expect_count(
    <<<'TEXT'
#.#.#
.....
#.#.#
.....
#.#.#
TEXT,
    5
  ),
  expect_count(
    <<<'TEXT'
#####
#####
#####
#####
#####
TEXT,
    30
  ),
];

if (!in_array(FALSE, $tests)) {
  exit("Tests passed :)" . PHP_EOL);
} else {
  exit("Tests failed :(" . PHP_EOL);
}