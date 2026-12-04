<?php
class Map
{
  private string $string_map;
  public array $encoded_map;
  public array $trees;

  public function __construct(string $map)
  {
    $this->string_map = $map;
    $this->encode_map();
    $this->find_trees();
  }

  private function encode_map(): void
  {
    $map_array = [];
    foreach (explode(PHP_EOL, $this->string_map) as $line) {
      $encoded_line = array_map(
        'intval',
        str_split(
          str_replace(['.', '#'], ['0', '1'], $line)
        )
      );
      array_push($map_array, $encoded_line);
    }

    $this->encoded_map = $map_array;
  }

  private function find_trees(): void
  {
    // A square consists of 4 x-y coordinate pairs
    $tree_coordinates = [];
    $map_height = count($this->encoded_map);
    $map_width = count($this->encoded_map[1]);

    for ($x = 0; $x < $map_width; $x++) {
      for ($y = 0; $y < $map_height; $y++) {
        if ($this->encoded_map[$y][$x] === 1) {
          $tree_coordinates[] = [$x, $y];
        }
      }
    }

    $this->trees = $tree_coordinates;
  }

  public function count_squares(): int
  {
    $count = 0;
    foreach ($this->trees as $tree) {
      $trees_in_hline = array_filter(
        $this->trees,
        fn($t) => $t[1] === $tree[1] && $t[0] !== $tree[0]
      );
      $trees_in_vline = array_filter(
        $this->trees,
        fn($t) => $t[0] === $tree[0] && $t[1] !== $tree[1]
      );

      if (empty($trees_in_hline) || empty($trees_in_vline))
        continue;

      foreach ($trees_in_hline as $h) {
        foreach ($trees_in_vline as $v) {
          if (abs($h[0] - $tree[0]) !== abs($v[1] - $tree[1]))
            continue;

          $completing_tree = array_filter(
            $this->trees,
            fn($t) => $t[0] === $h[0] && $t[1] === $v[1]
          );

          if (!empty($completing_tree))
            $count++;
        }
      }

    }

    return ($count / 4);
  }
}
