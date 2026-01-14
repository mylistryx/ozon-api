<?php

namespace mylistryx\OzonApi\DTO;

class ImportStockData
{
    /**
     * @param string $offerId
     * @param int    $productId
     * @param int    $stock
     */
    public function __construct(
        private string $offerId,
        private int $productId,
        private int $stock
    ) {

    }

    /**
     * @return string
     */
    public function getOfferId(): string
    {
        return $this->offerId;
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
            'offer_id' => $this->getOfferId(),
            'product_id' => $this->getProductId(),
            'stock' => $this->getStock()
        ];
    }
}
