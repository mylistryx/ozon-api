<?php

namespace mylistryx\OzonApi\DTO;

class OzonCancelItemsData
{
    /**
     * @param int $quantity
     * @param int $sku
     */
    public function __construct(
        private int $quantity,
        private int $sku,
    ) {}

    /**
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * @return int
     */
    public function getSku(): int
    {
        return $this->sku;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'quantity' => $this->getQuantity(),
            'sku' => $this->getSku(),
        ];
    }
}
