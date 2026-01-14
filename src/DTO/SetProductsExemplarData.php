<?php

namespace mylistryx\OzonApi\DTO;

class SetProductsExemplarData
{
    /**
     * @param SetProductsExemplarsItemData[] $exemplars
     * @param int                            $productId
     */
    public function __construct(
        private readonly array $exemplars,
        private readonly int $productId,
    ) {
    }

    /**
     * @return SetProductsExemplarsItemData[]
     */
    public function getExemplars(): array
    {
        return $this->exemplars;
    }

    /**
     * @return int
     */
    public function getProductId(): int
    {
        return $this->productId;
    }

    /**
     * @return array
     */
    private function getExemplarsInArray(): array
    {
        return array_map(
            fn (SetProductsExemplarsItemData $exemplar) => $exemplar->toArray(),
            $this->getExemplars()
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'exemplars' => $this->getExemplarsInArray(),
            'product_id' => $this->getProductId(),
        ];
    }
}
