<?php

namespace mylistryx\OzonApi\Category;

use DateTimeInterface;
use DateTimeZone;
use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class Rating extends AbstractCategory
{
    /**
     * Получить информацию о текущих рейтингах продавца
     */
    private const SUMMARY = '/v1/rating/summary';

    /**
     * Получить информацию о рейтингах продавца за период
     */
    private const HISTORY = '/v1/rating/history';

    public function summary(): array
    {
        return $this->client->post(self::SUMMARY);
    }

    /**
     * Получить информацию о рейтингах продавца за период
     *
     * POST https://api-seller.ozon.ru/v1/rating/history
     *
     * @param DateTimeInterface $dateFrom
     * @param DateTimeInterface $dateTo
     * @param string $ratings
     *
     * @param bool $withPremiumScores
     *
     * @return array
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws InternalServerException
     * @throws NotFoundException
     */
    public function history(
        DateTimeInterface $dateFrom,
        DateTimeInterface $dateTo,
        string $ratings,
        bool $withPremiumScores = true,
    ): array {
        $body = [
            'date_from' => $dateFrom->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
            'date_to' => $dateTo->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
            'ratings' => $ratings,
            'with_premium_scores' => $withPremiumScores,
        ];

        return $this->client->post(self::HISTORY, $body);
    }
}