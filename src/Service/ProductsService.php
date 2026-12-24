<?php
namespace Starbug\Products\Service;

use Starbug\Files\Storage\MountManager;
use Starbug\Products\Repository\ProductRepository;

class ProductsService {
  public function __construct(private ProductRepository $products, private MountManager $filesystems) {
  }

  public function findProduct(array $criteria): ?array {
    return $this->products->find($criteria);
  }

  public function getProductPhotos(int $productId, array $locations = []): array {
    $photos = $this->products->photos($productId, $locations);
    foreach ($photos as &$photo) {
      $photo["url"] = (string) $this->filesystems->getFilesystem($photo["location"])
        ->getUrl($photo["id"]."_".$photo["filename"]);
    }
    return $photos;
  }
}
