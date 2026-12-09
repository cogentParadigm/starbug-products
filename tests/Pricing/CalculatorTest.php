<?php
namespace Starbug\Products\Tests\Pricing;

use DI\ContainerBuilder;
use DomainException;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use Starbug\Products\Pricing\Calculator;
use Starbug\Products\Pricing\StrategyInterface;

use function DI\add;
use function DI\value;

class CalculatorTest extends TestCase {
  public function testMissingStrategyUsesCatalogUnitPrice(): void {
    $calculator = $this->calculator();

    $product = ["sku" => "PRODUCT-1", "price" => 599];

    $this->assertSame(["price" => 599, "total" => null], $calculator->calculate($product, 2));
    $this->assertSame(1198, $calculator->getTotal($product, 2));
  }

  public function testRegisteredStrategyReceivesEffectiveOptions(): void {
    $product = [
      "sku" => "PRODUCT-2",
      "price" => 0,
      "pricing_method" => "custom",
      "options" => ["color" => "blue"]
    ];
    $strategy = $this->createMock(StrategyInterface::class);
    $amounts = ["price" => null, "total" => 1750];
    $strategy->expects($this->exactly(2))->method("calculate")->with($product, 3)->willReturn($amounts);

    $calculator = $this->calculator($strategy);
    $this->assertSame($amounts, $calculator->calculate($product, 3));
    $this->assertSame(1750, $calculator->getTotal($product, 3));
  }

  public function testUnknownStrategyDoesNotFallBackToCatalogPrice(): void {
    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage("Unknown product pricing strategy: missing");
    $this->calculator()->getTotal(["price" => 599, "pricing_method" => "missing"], 100);
  }

  public function testStrategyFailureDoesNotFallBackToCatalogPrice(): void {
    $strategy = $this->createMock(StrategyInterface::class);
    $strategy->method("calculate")->willThrowException(new DomainException("Cannot price this configuration"));

    $this->expectException(DomainException::class);
    $this->expectExceptionMessage("Cannot price this configuration");
    $this->calculator($strategy)->getTotal(["price" => 599, "pricing_method" => "custom"], 3);
  }

  private function calculator(?StrategyInterface $strategy = null): Calculator {
    $builder = new ContainerBuilder();
    $builder->addDefinitions(__DIR__."/../../etc/di.php");
    if ($strategy !== null) {
      $builder->addDefinitions([
        "products.pricing.strategies" => add(["custom" => $strategy::class]),
        $strategy::class => value($strategy)
      ]);
    }

    return $builder->build()->get(Calculator::class);
  }
}
