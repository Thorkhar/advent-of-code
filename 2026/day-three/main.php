<?php
require("./day-three/Map.php");
require("./day-three/MapWithRotations.php");
$input = trim(file_get_contents("./day-three/input.txt"));
$map = new Map($input);
echo 'Total number of squares: ' . $map->count_squares() . PHP_EOL;

echo 'Now for rotated squares included.' . PHP_EOL;
$rotation_map = new MapWithRotations($input);
echo 'Total number of squares: ' . $rotation_map->count_squares() . PHP_EOL;
