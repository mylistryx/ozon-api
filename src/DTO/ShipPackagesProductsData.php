<?php

namespace mylistryx\OzonApi\DTO;

class ShipPackagesProductsData
{
    /**
     * @param int $productId
     * @param int $quantity
     */
    public function __construct(
        private readonly int $productId,
        private readonly int $quantity,
    ) {
    }

    /**
     * @return int
     */
    public function getProductId(): int
    {
        return $this->productId;
    }

    /**
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'product_id' => $this->getProductId(),
            'quantity' => $this->getQuantity(),
        ];
    }
}
