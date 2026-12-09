<?php
namespace Starbug\Products\Pricing;

interface StrategyInterface {
  /**
   * @return array{price: int, total: null}|array{price: null, total: int}
   *   The authoritative unit price or line total, in minor currency units.
   */
  public function calculate(array $product, int $quantity): array;
}
