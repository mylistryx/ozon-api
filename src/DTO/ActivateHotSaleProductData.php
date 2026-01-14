<?php

namespace mylistryx\OzonApi\DTO;

class ActivateHotSaleProductData
{
    /**
     * @param int $actionPrice
     * @param int $productId
     * @param int $stock
     */
    public function __construct(
        private readonly int $actionPrice,
        private readonly int $productId,
        private readonly int $stock,
    ) {
    }

    /**
     * @return int
     */
    public function getActionPrice(): int
    {
        return $this->actionPrice;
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
    public function getStock(): int
    {
        return $this->stock;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'action_price' => $this->getActionPrice(),
            'product_id' => $this->getProductId(),
            'stock' => $this->getStock(),
        ];
    }
}
