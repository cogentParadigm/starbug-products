<?php
namespace Starbug\Products\Pricing\Strategy;

use Starbug\Products\Pricing\StrategyInterface;

class Fixed implements StrategyInterface {
  public function calculate(array $product, int $quantity): array {
    return ["price" => (int) $product["price"], "total" => null];
  }
}
