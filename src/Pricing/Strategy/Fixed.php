<?php
namespace Starbug\Products\Pricing\Strategy;

use Starbug\Products\Pricing\StrategyInterface;

class Fixed implements StrategyInterface {
  public function getTotal(array $product, int $quantity): int {
    return $product["price"] * $quantity;
  }
}
