<?php

namespace mylistryx\OzonApi\DTO;

class WarehouseLocationData
{
    /**
     * @param string $lat
     * @param string $lon
     */
    public function __construct(
        private readonly string $lat,
        private readonly string $lon,
    ) {
    }

    /**
     * @return string
     */
    public function getLat(): string
    {
        return $this->lat;
    }

    /**
     * @return string
     */
    public function getLon(): string
    {
        return $this->lon;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'lat' => $this->getLat(),
            'lon' => $this->getLon(),
        ];
    }
}
