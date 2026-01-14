<?php

namespace mylistryx\OzonApi\Category;

use DateTimeImmutable;
use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\SortByMetricsData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class AnalyticsReport extends AbstractCategory
{
    /**
     * Данные аналитики
     */
    private const DATA = '/v1/analytics/data';

    /**
     * Отчёт по остаткам и товарам
     */
    private const STOCK_ON_WAREHOUSE = '/v2/analytics/stock_on_warehouses';

    /**
     * POST https://api-seller.ozon.ru/v1/analytics/data
     *
     * Данные аналитики
     * - Укажите период и метрики, которые нужно посчитать — в ответе будет аналитика,
     * сгруппированная по параметру ***dimensions***.
     *
     * @param DateTimeImmutable $dateFrom
     * @param DateTimeImmutable $dateTo
     * @param array             $metrics
     * @param array             $dimension
     * @param array             $filters
     * @param array|null        $sort
     * @param int               $limit
     * @param int               $offset
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws GuzzleException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws InternalServerException
     * @throws NotFoundException
     */
    public function getData(
        DateTimeImmutable $dateFrom,
        DateTimeImmutable $dateTo,
        array $metrics = [],
        array $dimension = [],
        array $filters = [],
        ?array $sort = [],
        int $limit = 1000,
        int $offset = 0
    ): array {
        $data = [];

        if (!empty($sort)) {
            foreach ($sort as $sortData) {
                if (!$sortData instanceof SortByMetricsData) {
                    throw new BadRequestException(
                        'Для сортировки по метрике необходимо передавать массив объектов \mylistryx\OzonApi\DTO\SortByMetricsData',
                        400
                    );
                }

                $data[] = $sortData->toArray();
            }
        }

        $body = [
            'date_from' => $dateFrom->format('Y-m-d'),
            'date_to' => $dateTo->format('Y-m-d'),
            'metrics' => $metrics,
            'dimension' => $dimension,
            'filters' => $filters,
            'sort' => $data,
            'limit' => $limit,
            'offset' => $offset,
        ];

        return $this->client->post(self::DATA, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/analytics/stock_on_warehouses
     *
     * Отчёт по остаткам и товарам в перемещении по складам Ozon.
     * Отчёт находится в режиме тестирования, поэтом данные могут быть неточными.
     *
     * @param int    $limit - Количество ответов на странице. По умолчанию 100.
     * @param int    $offset - Количество элементов, которое будет пропущено в ответе. Например, если offset = 10, то ответ начнётся с 11-го найденного элемента.
     * @param string $warehouseType - Фильтр по типу склада: EXPRESS_DARK_STORE — склады Ozon с доставкой Fresh. NOT_EXPRESS_DARK_STORE — склады Ozon без доставки Fresh. ALL — все склады Ozon.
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
    public function getStockOnWarehouse(int $limit = 1000, int $offset = 0, string $warehouseType = 'ALL'): array
    {
        $body = [
            'limit' => $limit,
            'offset' => $offset,
            'warehouse_type' => strtoupper($warehouseType),
        ];

        return $this->client->post(self::STOCK_ON_WAREHOUSE, $body);
    }
}
