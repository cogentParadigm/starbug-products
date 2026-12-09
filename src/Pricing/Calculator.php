<?php
namespace Starbug\Products\Pricing;

class Calculator implements StrategyInterface {
  public function __construct(protected StrategyFactoryInterface $strategies) {
  }

  public function calculate(array $product, int $quantity): array {
    return $this->strategies->get($product["pricing_method"] ?? "fixed")->calculate($product, $quantity);
  }

  public function getTotal(array $product, int $quantity): int {
    $amounts = $this->calculate($product, $quantity);
    return $amounts["total"] ?? $amounts["price"] * $quantity;
  }
}
