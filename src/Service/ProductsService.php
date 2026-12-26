<?php
namespace Starbug\Products\Service;

use Starbug\Files\Storage\MountManager;
use Starbug\Products\Repository\ProductRepository;

class ProductsService {
  public function __construct(private ProductRepository $products, private MountManager $filesystems) {
  }

  public function findOne(array $criteria): ?array {
    return $this->products->findOne($criteria);
  }

  public function findMany(array $criteria = [], array $options = []): array {
    $products = $this->products->findMany($criteria);
    if (in_array("photos", $options["include"] ?? [], true)) {
      $photos = $this->photosByProduct(array_column($products, "id"));
      foreach ($products as &$product) {
        $product["photos"] = $photos[$product["id"]] ?? [];
      }
    }
    return $products;
  }

  public function findOptions(array $criteria): array {
    return $this->products->findOptions($criteria);
  }

  public function findPhotos(int $productId, array $locations = []): array {
    return $this->photosByProduct([$productId], $locations)[$productId] ?? [];
  }

  private function photosByProduct(array $productIds, array $locations = []): array {
    $photos = [];
    foreach ($this->products->findPhotos($productIds, $locations) as $photo) {
      $productId = $photo["products_id"];
      unset($photo["products_id"]);
      $photo["url"] = (string) $this->filesystems->getFilesystem($photo["location"])
        ->getUrl($photo["id"]."_".$photo["filename"]);
      $photos[$productId][] = $photo;
    }
    return $photos;
  }
}
