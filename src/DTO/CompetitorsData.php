<?php

namespace mylistryx\OzonApi\DTO;

class CompetitorsData
{
    /**
     * @param int $competitorId
     * @param int $coefficient
     */
    public function __construct(
        private readonly int $competitorId,
        private readonly int $coefficient,
    ) {
    }

    /**
     * @return int
     */
    public function getCompetitorId(): int
    {
        return $this->competitorId;
    }

    /**
     * @return int
     */
    public function getCoefficient(): int
    {
        return $this->coefficient;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'competitor_id' => $this->getCompetitorId(),
            'coefficient' => $this->getCoefficient(),
        ];
    }
}
