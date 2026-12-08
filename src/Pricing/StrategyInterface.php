<?php
namespace Starbug\Products\Pricing;

interface StrategyInterface {
  /** Returns the line total in minor currency units. */
  public function getTotal(array $product, int $quantity): int;
}
