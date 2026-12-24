<?php
namespace Starbug\Products\Repository;

use Starbug\Db\DatabaseInterface;

class ProductRepository {
  public function __construct(private DatabaseInterface $db) {
  }

  public function find(array $criteria): ?array {
    return $this->db->query("products")->conditions($criteria)->one() ?: null;
  }

  public function photos(int $productId, array $locations = []): array {
    $query = $this->db->query("products_photos")
      ->innerJoin("files")->on("files.id=products_photos.photos_id")
      ->select(["id", "filename", "caption", "location"], "files")
      ->condition("products_photos.products_id", $productId)
      ->sort("products_photos.position");
    if ($locations !== []) {
      $query->condition("files.location", $locations);
    }
    return $query->all();
  }
}
