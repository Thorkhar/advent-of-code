<?php
class Tree
{
  public int $x;
  public int $y;

  public function __construct(int $x, int $y)
  {
    $this->x = $x;
    $this->y = $y;
  }
}

class TreePair
{
  public Tree $tree0;
  public Tree $tree1;
  public float $distance;
  public array $difference;

  public function __construct(Tree $tree0, Tree $tree1)
  {
    $this->tree0 = $tree0;
    $this->tree1 = $tree1;
    $this->distance = sqrt(
      pow($tree0->x - $tree1->x, 2) +
      pow($tree0->y - $tree1->y, 2)
    );
    $this->difference = [
      'x' => $tree0->x - $tree1->x,
      'y' => $tree0->y - $tree1->y
    ];
  }
}

class MapWithRotations extends Map
{

  public function __construct(string $map)
  {
    parent::__construct($map);
    $this->trees = array_map(
      fn($tree) => new Tree($tree[0], $tree[1]),
      $this->trees
    );
  }

  public function count_squares(): int
  {
    $squares = 0;
    $distance_groups = $this->tree_pairs_by_distance();

    foreach ($distance_groups as $distance_group) {
      for ($i = 0; $i < count($distance_group) - 1; $i++) {
        for ($j = $i + 1; $j < count($distance_group); $j++) {
          // Start with identifying potential squares by checking orthogonality of diagonals
          if ($this->dot_product($distance_group[$i], $distance_group[$j]) != 0)
            continue;

          // Now you have 4 trees which potentially form a square
          // Check if the sides are parallel, that's only possible if it's a square
          $side_one = new TreePair($distance_group[$i]->tree0, $distance_group[$j]->tree0);
          $side_two = new TreePair($distance_group[$i]->tree0, $distance_group[$j]->tree1);
          $side_three = new TreePair($distance_group[$i]->tree1, $distance_group[$j]->tree0);
          $side_four = new TreePair($distance_group[$i]->tree1, $distance_group[$j]->tree1);

          // side one ⊥ side two
          // side three ⊥ side four
          // Check these and if so then it's a square :)
          // Yay linalg
          $is_square = $this->dot_product($side_one, $side_two) == 0 &&
            $this->dot_product($side_three, $side_four) == 0;

          if ($is_square)
            $squares += 1;
        }
      }
    }

    return $squares;
  }

  /**
   * Calculate the Euclidean distance between each distinct tree pair and group
   * TreePair objects by distance. (This is slow AF but could not be bothered
   * to optimize it).
   * @return array{distance: float, "tree_0": int, "tree_1": int[]}
   */
  private function tree_pairs_by_distance(): array
  {
    $distance_groups = [];

    // Loop over all unique tree pairs
    for ($i = 0; $i < count($this->trees) - 1; $i++) {
      for ($j = $i + 1; $j < count($this->trees); $j++) {
        $tree_pair = new TreePair($this->trees[$i], $this->trees[$j]);
        if (!array_key_exists(strval($tree_pair->distance), $distance_groups))
          $distance_groups[strval($tree_pair->distance)] = [];

        $distance_groups[strval($tree_pair->distance)][] = $tree_pair;
      }
    }

    return $distance_groups;
  }

  /**
   * Calculate dot product of the difference vectors of two TreePair objects
   * @param TreePair $a
   * @param TreePair $b
   * @return float|int
   */
  private function dot_product(TreePair $a, TreePair $b): float
  {
    $product = $a->difference["x"] * $b->difference["x"] +
      $a->difference["y"] * $b->difference["y"];

    return $product;
  }
}
