<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\ReturnsFbsFilterData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class Returns extends AbstractCategory
{
    /**
     * Получить информацию о возвратах FBO
     */
    private const RETURNS_FBO_V3 = '/v3/returns/company/fbo';

    /**
     * Получить информацию о возвратах FBS
     */
    private const RETURNS_FBS = '/v3/returns/company/fbs';

    /**
     * Получить информацию о возвратах FBO
     *
     * POST https://api-seller.ozon.ru/v3/returns/company/fbo
     *
     * Метод для получения информации о возвращённых товарах, которые продаются со склада Ozon.
     *
     * @param string $postingNumber
     * @param array $status
     * @param int $lastId
     * @param int $limit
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
    public function getProductsReturnsFboV3(
        int    $lastId = 0,
        int    $limit = 1000,
        string $postingNumber = '',
        array  $status = [],
    ): array
    {
        $body = [
            'last_id' => $lastId,
            'limit' => $limit,
        ];

        if (empty($status) === false && (bool)$postingNumber === true) {
            $body['filter'] = [
                'posting_number' => $postingNumber,
                'status' => $status,
            ];
        }


        return $this->client->post(self::RETURNS_FBO_V3, $body);
    }

    /**
     * Получить информацию о возвратах FBS
     *
     * POST https://api-seller.ozon.ru/v2/returns/company/fbs
     *
     * Метод для получения информации о возвращённых товарах, которые продаются со склада продавца.
     *
     * @param ReturnsFbsFilterData|null $filter
     * @param int $offset
     * @param int $limit
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws InternalServerException
     * @throws NotFoundException
     */
    public function getProductsReturnsFbs(
        ReturnsFbsFilterData|null $filter = null,
        int    $offset = 0,
        int    $limit = 1000
    ): array
    {
        $body = [
            'offset' => $offset,
            'limit' => $limit,
        ];

        if (is_null($filter) === false) {
            $body['filter'] = $filter->toArray();
        }

        return $this->client->post(self::RETURNS_FBS, $body);
    }
}
