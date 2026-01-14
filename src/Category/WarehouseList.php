<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class WarehouseList extends AbstractCategory
{
    /**
     * Список складов
     */
    private const WAREHOUSE_LIST = '/v1/warehouse/list';

    /**
     * Список методов доставки склада
     */
    private const DELIVERY_METHODS_LIST = '/v1/delivery-method/list';

    /**
     * POST https://api-seller.ozon.ru/v1/warehouse/list
     *
     * Список складов
     * - В запросе не нужно указывать параметры. Ваша компания будет определена по Client-ID.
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
    public function getWarehouseList(): array
    {
        return $this->client->post(self::WAREHOUSE_LIST);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/delivery-method/list
     *
     * Список методов доставки склада
     *
     * @param int    $providerId
     * @param string $status
     * @param int    $warehouseId
     * @param int    $limit
     * @param int    $offset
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
    public function getDeliveryMethodsList(
        int $providerId,
        string $status,
        int $warehouseId,
        int $limit = 1000,
        int $offset = 0
    ): array {
        $body = [
            'filter' => [
                'provider_id' => $providerId,
                'status' => $status,
                'warehouse_id' => $warehouseId,
            ],
            'offset' => $offset,
            'limit' => $limit,
        ];

        return $this->client->post(self::WAREHOUSE_LIST, $body);
    }
}
