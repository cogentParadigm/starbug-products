<?php
namespace Starbug\Products\Pricing;

class Calculator implements StrategyInterface {
  public function __construct(protected StrategyFactoryInterface $strategies) {
  }

  public function getTotal(array $product, int $quantity): int {
    return $this->strategies->get($product["pricing_method"] ?? "fixed")->getTotal($product, $quantity);
  }
}
