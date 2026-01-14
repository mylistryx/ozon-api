<?php

namespace mylistryx\OzonApi\DTO;

class UpdateAttributeItemData
{
    /**
     * @param int                            $complexId
     * @param int                            $id
     * @param UpdateAttributeItemValueData[] $values
     */
    public function __construct(
        private readonly int $complexId,
        private readonly int $id,
        private readonly array $values,
    ) {
    }

    /**
     * @return int
     */
    public function getComplexId(): int
    {
        return $this->complexId;
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return UpdateAttributeItemValueData[]
     */
    public function getValues(): array
    {
        return $this->values;
    }

    /**
     * @return array
     */
    private function getValuesInArray(): array
    {
        return array_map(
            fn (UpdateAttributeItemValueData $value) => $value->toArray(),
            $this->getValues()
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'complex_id' => $this->getComplexId(),
            'id' => $this->id,
            'values' => $this->getValuesInArray(),
        ];
    }
}
