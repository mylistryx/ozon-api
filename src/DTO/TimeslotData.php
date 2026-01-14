<?php

namespace mylistryx\OzonApi\DTO;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

class TimeslotData
{
    /**
     * @param DateTimeImmutable $from
     * @param DateTimeImmutable $to
     */
    public function __construct(
        private readonly DateTimeImmutable $from,
        private readonly DateTimeImmutable $to,
    ) {
    }

    /**
     * @return DateTimeImmutable
     */
    public function getFrom(): DateTimeImmutable
    {
        return $this->from;
    }

    /**
     * @return DateTimeImmutable
     */
    public function getTo(): DateTimeImmutable
    {
        return $this->to;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'from' => $this->getFrom()->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
            'to' => $this->getTo()->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
        ];
    }
}
