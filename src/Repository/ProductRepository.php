<?php
namespace Starbug\Products\Repository;

use Starbug\Db\DatabaseInterface;

class ProductRepository {
  public function __construct(private DatabaseInterface $db) {
  }

  public function findOne(array $criteria): ?array {
    return $this->db->query("products")->conditions($criteria)->one() ?: null;
  }

  public function findMany(array $criteria): array {
    return $this->db->query("products")->conditions($criteria)->all();
  }

  public function findOptions(array $criteria): array {
    return $this->db->query("product_options")->conditions($criteria)->all();
  }

  public function findPhotos(array $productIds, array $locations = []): array {
    if ($productIds === []) {
      return [];
    }
    $query = $this->db->query("products_photos")
      ->innerJoin("files")->on("files.id=products_photos.photos_id")
      ->select(["products_id"], "products_photos")
      ->select(["id", "filename", "caption", "location"], "files")
      ->condition("products_photos.products_id", $productIds)
      ->sort("products_photos.position");
    if ($locations !== []) {
      $query->condition("files.location", $locations);
    }
    return $query->all();
  }
}
