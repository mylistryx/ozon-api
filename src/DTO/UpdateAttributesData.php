<?php

namespace mylistryx\OzonApi\DTO;

class UpdateAttributesData
{
    /**
     * @param UpdateAttributeItemData[] $attributes
     * @param string                    $offer_id
     */
    public function __construct(
        private readonly array $attributes,
        private readonly string $offer_id,
    ) {
    }

    /**
     * @return UpdateAttributeItemData[]
     */
    public function getAttributes(): array
    {
        return $this->attributes;
    }

    /**
     * @return string
     */
    public function getOfferId(): string
    {
        return $this->offer_id;
    }

    /**
     * @return array
     */
    private function getAttributesInArray(): array
    {
        return array_map(
            fn (UpdateAttributeItemData $attribute) => $attribute->toArray(),
            $this->getAttributes(),
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'attributes' => $this->getAttributesInArray(),
            'offer_id' => $this->getOfferId(),
        ];
    }
}