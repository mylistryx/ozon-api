<?php

namespace mylistryx\OzonApi\DTO;

class ShipPackagesData
{
    /**
     * @param ShipPackagesProductsData[] $products
     */
    public function __construct(
        private readonly array $products,
    ) {
    }

    /**
     * @return ShipPackagesProductsData[]
     */
    public function getProducts(): array
    {
        return $this->products;
    }

    /**
     * @return array
     */
    private function getProductsInArray(): array
    {
        return array_map(
            fn (ShipPackagesProductsData $product) => $product->toArray(),
            $this->getProducts()
        );
    }

    /**
     * @return array[]
     */
    public function toArray(): array
    {
        return [
            'products' => $this->getProductsInArray(),
        ];
    }
}
