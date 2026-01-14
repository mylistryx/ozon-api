<?php

namespace mylistryx\OzonApi\DTO;

class UpdateAttributeItemValueData
{
    /**
     * @param int    $dictionaryValueId
     * @param string $value
     */
    public function __construct(
        private readonly int $dictionaryValueId,
        private readonly string $value,
    ) {
    }

    /**
     * @return int
     */
    public function getDictionaryValueId(): int
    {
        return $this->dictionaryValueId;
    }

    /**
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'dictionary_value_id' => $this->getDictionaryValueId(),
            'value' => $this->getValue(),
        ];
    }
}
