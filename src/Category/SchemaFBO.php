<?php

namespace mylistryx\OzonApi\Category;

use DateTimeImmutable;
use DateTimeZone;
use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class SchemaFBO extends AbstractCategory
{
    /**
     * Список отправлений
     */
    private const FBO_LIST = '/v2/posting/fbo/list';

    /**
     * Информация об отправлении
     */
    private const FBO_GET = '/v2/posting/fbo/get';

    /**
     * Загруженность складов Ozon
     */
    private const AVAILABLE_WAREHOUSES = '/v1/supplier/available_warehouses';

    /**
     * Список заявок на поставку на склад Ozon
     */
    private const SUPPLY_ORDER_LIST = '/v1/supply-order/list';

    /**
     * Информация о заявке на поставку
     */
    private const SUPPLY_ORDER_GET = '/v1/supply-order/get';

    /**
     * Список товаров в заявке на поставку
     */
    private const SUPPLY_ORDER_ITEMS = '/v1/supply-order/items';

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbo/list
     *
     * Возвращает список отправлений за указанный период времени.
     * Дополнительно можно отфильтровать отправления по их статусу.
     *
     * @param DateTimeImmutable $since
     * @param DateTimeImmutable $to
     * @param string $dir
     * @param string $status
     * @param int $limit
     * @param int $offset
     * @param bool $translit
     * @param bool $analyticsData
     * @param bool $financialData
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
    public function getFboList(
        DateTimeImmutable $since,
        DateTimeImmutable $to,
        string            $dir = 'ASC',
        string            $status = '',
        int               $limit = 1000,
        int               $offset = 0,
        bool              $translit = true,
        bool              $analyticsData = true,
        bool              $financialData = true
    ): array
    {
        $body = [
            'dir' => $dir,
            'filter' => [
                'since' => $since->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
                'to' => $to->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
                'status' => $status,
            ],
            'offset' => $offset,
            'limit' => $limit,
            'translit' => $translit,
            'with' => [
                'analytics_data' => $analyticsData,
                'financial_data' => $financialData,
            ],
        ];

        return $this->client->post(self::FBO_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbo/get
     *
     * Возвращает информацию об отправлении по его идентификатору.
     *
     * @param string $postingNumber
     * @param bool $translit
     * @param bool $analyticsData
     * @param bool $financialData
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
    public function fboGet(
        string $postingNumber,
        bool   $translit = true,
        bool   $analyticsData = true,
        bool   $financialData = true
    ): array
    {
        $body = [
            'with' => [
                'analytics_data' => $analyticsData,
                'financial_data' => $financialData,
            ],
            'posting_number' => $postingNumber,
            'translit' => $translit,
        ];

        return $this->client->post(self::FBO_GET, $body);
    }

    /**
     * GET https://api-seller.ozon.ru/v1/supplier/available_warehouses
     *
     * Метод возвращает список активных складов Ozon с информацией об их средней загруженности на ближайшее время.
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
    public function getAvailableWarehouses(): array
    {
        return $this->client->get(self::AVAILABLE_WAREHOUSES);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/supply-order/list
     *
     * Метод для получения списка заявок на поставку.
     * Учитываются заявки с поставкой на конкретный склад и через виртуальный распределительный центр (вРЦ).
     *
     * @param int   $page Номер страницы, возвращаемой в запросе.
     * @param int   $page_size Количество элементов на странице.
     * @param array $states Фильтр по статусу поставки по заявке.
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
    public function getSupplyOrderList(
        int $page = 1,
        int $page_size = 100,
        array $states = [],
    ): array
    {
        $body = [
            'page' => $page,
            'page_size' => $page_size,
        ];

        if (empty($states) === false) {
            $body['states'] = $states;
        }

        return $this->client->post(self::SUPPLY_ORDER_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/supply-order/get
     *
     * Метод для получения детальной информации по заявке на поставку.
     * Учитываются заявки с поставкой на конкретный склад и через виртуальный распределительный центр (вРЦ).
     *
     * @param int $supply_order_id Идентификатор заявки на поставку.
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
    public function getSupplyOrder(
        int $supply_order_id
    ): array
    {
        $body = [
            'supply_order_id' => $supply_order_id
        ];

        return $this->client->post(self::SUPPLY_ORDER_GET, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/supply-order/items
     *
     * Метод для получения списка товаров в заявке на поставку.
     *
     * @param int $supply_order_id Идентификатор заявки на поставку.
     * @param int $page Номер страницы, возвращаемой в запросе.
     * @param int $page_size Количество элементов на странице(не более 100).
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
    public function getSupplyOrderItems(
        int $supply_order_id,
        int $page = 1,
        int $page_size = 100
    ): array
    {
        $body = [
            'page' => $page,
            'page_size' => $page_size,
            'supply_order_id' => $supply_order_id,
        ];

        return $this->client->post(self::SUPPLY_ORDER_ITEMS, $body);
    }
}
