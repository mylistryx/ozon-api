<?php

namespace mylistryx\OzonApi\DTO;

use DateTimeInterface;
use DateTimeZone;

class AcceptedFromCustomerMomentData
{
    /**
     * @param DateTimeInterface $timeFrom
     * @param DateTimeInterface $timeTo
     */
    public function __construct(
        private readonly DateTimeInterface $timeFrom,
        private readonly DateTimeInterface $timeTo,
    ) {
    }

    /**
     * @return DateTimeInterface
     */
    public function getTimeFrom(): DateTimeInterface
    {
        return $this->timeFrom;
    }

    /**
     * @return DateTimeInterface
     */
    public function getTimeTo(): DateTimeInterface
    {
        return $this->timeTo;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'time_from' => $this->getTimeFrom()->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
            'time_to' => $this->getTimeTo()->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
        ];
    }
}
