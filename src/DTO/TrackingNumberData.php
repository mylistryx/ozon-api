<?php

namespace mylistryx\OzonApi\DTO;

class TrackingNumberData
{
    /**
     * @param string $trackingNumber
     * @param string $postingNumber
     */
    public function __construct(
        private string $trackingNumber,
        private string $postingNumber,
    ) {}

    /**
     * @return string
     */
    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }

    /**
     * @return string
     */
    public function getPostingNumber(): string
    {
        return $this->postingNumber;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'posting_number' => $this->getPostingNumber(),
            'tracking_number' => $this->getTrackingNumber(),
        ];
    }
}
