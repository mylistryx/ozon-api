<?php

namespace mylistryx\OzonApi\DTO;

class ProductChangeItemData
{
    /**
     * @param int   $sku
     * @param array $weightReal
     */
    public function __construct(
        private int $sku,
        private array $weightReal
    ) {}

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
    public function getWeightReal(): array
    {
        return $this->weightReal;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'sku' => $this->getSku(),
            'weightReal' => $this->getWeightReal(),
        ];
    }
}