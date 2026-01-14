<?php

namespace mylistryx\OzonApi\DTO;

class DeleteFromArchiveData
{
    /**
     * @param string $offerId
     */
    public function __construct(private string $offerId) {}

    /**
     * @return string
     */
    public function getOfferId(): string
    {
        return $this->offerId;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'offer_id' => $this->getOfferId(),
        ];
    }
}
