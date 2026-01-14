<?php

namespace mylistryx\OzonApi\DTO;

class UpdateOfferIdData
{
    /**
     * @param string $newOfferId
     * @param string $offerId
     */
    public function __construct(
        private string $newOfferId,
        private string $offerId
    ) {}

    /**
     * @return string
     */
    public function getNewOfferId(): string
    {
        return $this->newOfferId;
    }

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
            'new_offer_id' => $this->getNewOfferId(),
            'offer_id' => $this->getOfferId(),
        ];
    }
}
