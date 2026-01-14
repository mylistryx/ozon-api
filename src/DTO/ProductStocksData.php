<?php

namespace mylistryx\OzonApi\DTO;

class ProductStocksData extends ImportStockData
{
    /**
     * @param string $offerId
     * @param int    $productId
     * @param int    $stock
     * @param string $warehouseId
     */
    public function __construct(
        string $offerId,
        int $productId,
        int $stock,
        private string $warehouseId
    ) {
        parent::__construct(
            $offerId,
            $productId,
            $stock
        );
    }

    /**
     * @return string
     */
    public function getWarehouseId(): string
    {
        return $this->warehouseId;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return array_merge(parent::toArray(), ['warehouse_id' => $this->getWarehouseId()]);
    }
}
