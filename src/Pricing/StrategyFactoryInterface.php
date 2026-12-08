<?php
namespace Starbug\Products\Pricing;

interface StrategyFactoryInterface {
  public function get(string $strategy): StrategyInterface;
}
