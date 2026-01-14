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

class Invoice extends AbstractCategory
{
    /**
     * Создать или изменить ссылку на счёт-фактуру
     */
    private const CREATE_OR_UPDATE = '/v1/invoice/create-or-update';

    /**
     * Получить ссылку на счёт-фактуру
     */
    private const GET = '/v1/invoice/get';

    /**
     * Удалить ссылку на счёт-фактуру
     */
    private const DELETE = '/v1/invoice/delete';

    /**
     * Создать или изменить ссылку на счёт-фактуру
     *
     * POST https://api-seller.ozon.ru/v1/invoice/create-or-update
     *
     * Создание или изменение ссылки на таможенный счёт-фактуру для возврата НДС продавцам из Турции.
     *
     * @param string            $shCode
     * @param DateTimeInterface $date
     * @param string            $number
     * @param string            $postingNumber
     * @param int               $price
     * @param string            $priceCurrency
     * @param string            $url
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws InternalServerException
     * @throws NotFoundException
     */
    public function createOrUpdate(
        string $shCode,
        DateTimeInterface $date,
        string $number,
        string $postingNumber,
        int $price,
        string $priceCurrency,
        string $url
    ): array {
        $body = [
            'HS_code' => $shCode,
            'date' => $date->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
            'number' => $number,
            'posting_number' => $postingNumber,
            'price' => $price,
            'price_currency' => $priceCurrency,
            'url' => $url,
        ];

        return $this->client->post(self::CREATE_OR_UPDATE, $body);
    }

    /**
     * Получить ссылку на счёт-фактуру
     *
     * POST https://api-seller.ozon.ru/v1/invoice/get
     *
     * @param string $postingNumber
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws InternalServerException
     * @throws NotFoundException
     */
    public function get(
        string $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::GET, $body);
    }

    /**
     * Удалить ссылку на счёт-фактуру
     *
     * POST https://api-seller.ozon.ru/v1/invoice/delete
     *
     * @param string $postingNumber
     *
     * @return array
     *
     * @throws GuzzleException
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws InternalServerException
     * @throws NotFoundException
     */
    public function delete(
        string $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::DELETE, $body);
    }
}
