<?php

namespace mylistryx\OzonApi\DTO;

class AddBarcodeData
{
    /**
     * @param string $barcode
     * @param int    $sku
     */
    public function __construct(
        private readonly string $barcode,
        private readonly int $sku,
    ) {
    }

    /**
     * @return string
     */
    public function getBarcode(): string
    {
        return $this->barcode;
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
        return  [
            'barcode' => $this->getBarcode(),
            'sku' => $this->getSku(),
        ];
    }
}
