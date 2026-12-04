<?php
require("./day-three/Map.php");
$input = trim(file_get_contents("./day-three/input.txt"));

$map = new Map($input);
echo 'Total number of squares: ' . $map->count_squares() . PHP_EOL;
