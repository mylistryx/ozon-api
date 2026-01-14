<?php

namespace mylistryx\OzonApi\DTO;

class PolygonData
{
    /**
     * @param string $polygonId
     * @param string $time
     */
    public function __construct(
        private readonly string $polygonId,
        private readonly string $time,
    ) {
    }

    public function getPolygonId(): string
    {
        return $this->polygonId;
    }

    public function getTime(): string
    {
        return $this->time;
    }

    public function toArray(): array
    {
        return [
            'polygon_id' => $this->getPolygonId(),
            'time' => $this->getTime(),
        ];
    }
}
