<?php
namespace Starbug\Products;

use Starbug\Products\Pricing\Strategy\Fixed;
use Starbug\Products\Pricing\StrategyFactory;
use Starbug\Products\Pricing\StrategyFactoryInterface;

use function DI\add;
use function DI\autowire;
use function DI\get;

return [
  "products.pricing.strategies" => add(["fixed" => Fixed::class]),
  StrategyFactoryInterface::class => autowire(StrategyFactory::class)
    ->constructorParameter("strategies", get("products.pricing.strategies")),
  "db.schema.migrations" => add([
    get(Migration::class)
  ])
];
