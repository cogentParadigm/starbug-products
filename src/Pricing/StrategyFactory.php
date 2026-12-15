<?php
namespace Starbug\Products\Pricing;

use InvalidArgumentException;
use Psr\Container\ContainerInterface;

class StrategyFactory implements StrategyFactoryInterface {
  /**
   * Create a factory for the registered pricing strategies.
   *
   * @param array<string, class-string<StrategyInterface>> $strategies
   */
  public function __construct(
    protected ContainerInterface $container,
    protected array $strategies
  ) {
  }

  public function get(string $strategy): StrategyInterface {
    if (!isset($this->strategies[$strategy])) {
      throw new InvalidArgumentException("Unknown product pricing strategy: ".$strategy);
    }

    return $this->container->get($this->strategies[$strategy]);
  }
}
