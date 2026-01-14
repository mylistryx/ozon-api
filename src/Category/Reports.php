<?php

namespace mylistryx\OzonApi\Category;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class Reports extends AbstractCategory
{
    /**
     * Информация об отчёте
     */
    private const REPORT_INFO = '/v1/report/info';

    /**
     * Список отчётов
     */
    private const REPORT_LIST = '/v1/report/list';

    /**
     * Создать отчет по товарам
     */
    private const CREATE_PRODUCTS_REPORT = '/v1/report/products/create';

    /**
     * Создать отчёт об остатках
     */
    private const CREATE_STOCK_REPORT = '/v1/report/stock/create';

    /**
     * Создать отчёт о перемещении товаров
     */
    private const CREATE_PRODUCT_MOVEMENT_REPORT = '/v1/report/products/movement/create';

    /**
     * Создать отчёт о возвратах
     */
    private const CREATE_RETURNS_REPORT = '/v1/report/returns/create';

    /**
     * Создать отчёт об отправлениях
     */
    private const CREATE_POSTING_REPORT = '/v1/report/postings/create';

    /**
     * Создать отчёт о финансах
     */
    private const CREATE_FINANCE_REPORT = '/v1/finance/cash-flow-statement/list';

    /**
     * Выпуск отчёта об уценённых товарах
     */
    private const CREATE_DISCOUNTED_PRODUCTS_REPORT = '/v1/report/discounted/create';

    /**
     * Список отчётов об уценённых товарах
     */
    private const DISCOUNTED_PRODUCTS_REPORT_LIST = '/v1/report/discounted/list';

    /**
     * Отчёт об остатках на складе
     */
    private const WAREHOUSE_STOCK = '/v1/report/warehouse/stock';

    /**
     * POST https://api-seller.ozon.ru/v1/report/info
     *
     * Информация об отчёте
     * - Возвращает информацию о созданном ранее отчёте по его идентификатору.
     *
     * @param string $code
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
    public function reportInfo(string $code): array
    {
        $body = ['code' => $code];

        return $this->client->post(self::REPORT_INFO, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/report/list
     *
     * Список отчетов
     *
     * @param int    $pageSize
     * @param int    $page
     * @param string $reportType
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
    public function reportList(int $pageSize = 1000, int $page = 0, string $reportType = 'ALL'): array
    {
        $body = [
            'page_size' => $pageSize,
            'page' => $page,
            'report_type' => strtoupper($reportType),
        ];

        return $this->client->post(self::REPORT_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/report/products/create
     *
     * Метод для получения отчёта с данными о товарах. Например, Ozon ID, количества товаров, цен, статуса.
     *
     * @param string $language
     * @param array  $offerId
     * @param string $search
     * @param array  $sku
     * @param string $visibility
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
    public function createProductsReport(
        string $language = 'RU',
        array $offerId = [],
        string $search = '',
        array $sku = [],
        string $visibility = 'ALL'
    ): array {
        $body = [
            'language' => strtoupper($language),
            'offer_id' => $offerId,
            'search' => $search,
            'sku' => $sku,
            'visibility' => strtoupper($visibility),
        ];

        return $this->client->post(self::CREATE_PRODUCTS_REPORT, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/report/stock/create
     *
     * Отчёт с информацией о количестве доступных и зарезервированных единиц товара на складе.
     *
     * @param string $language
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
    public function createStockReport(string $language = 'RU'): array
    {
        $body = ['language' => strtoupper($language)];

        return $this->client->post(self::CREATE_STOCK_REPORT, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/report/products/movement/create
     *
     * Отчёт с полной информацией по товарам, а также количество единиц товара со статусами:
     * - товары с браком или на инвентаризации
     * - товары в перемещении между фулфилмент-центрами
     * - товары в доставке
     * - товары, подлежащие реализации
     *
     * @param DateTimeImmutable $dateFrom
     * @param DateTimeImmutable $dateTo
     * @param string            $language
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
    public function createProductMovementReport(
        DateTimeImmutable $dateFrom,
        DateTimeImmutable $dateTo,
        string $language = 'RU',
    ): array {
        $body = [
            'language' => $language,
            'date_from' => $dateFrom->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
            'date_to' => $dateTo->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
        ];

        return $this->client->post(self::CREATE_PRODUCT_MOVEMENT_REPORT, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/report/returns/create
     *
     * Отчёт содержит информацию о возвращённых товарах, которые приняты от покупателя,
     * готовы к получению или переданы продавцу.
     * - Метод подходит только для заказов, которые отправлены со склада продавца.
     *
     * @param int    $orderId
     * @param string $deliverySchema
     * @param string $status
     * @param string $language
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
    public function createReturnsReport(
        int $orderId,
        string $deliverySchema = 'fbs',
        string $status = '',
        string $language = 'RU'
    ): array {
        $body = [
            'filter' => [
                'delivery_schema' => strtolower($deliverySchema),
                'order_id' => $orderId,
                'status' => $status,
            ],
            'language' => strtoupper($language),
        ];

        return $this->client->post(self::CREATE_RETURNS_REPORT, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/report/postings/create
     *
     * Отчёт об отправлениях с информацией по заказам:
     * - статусы заказов
     * - дата начала обработки
     * - номера заказов
     * - номера отправлений
     * - стоимость отправлений
     * - содержимое отправлений
     *
     * @param array             $deliverySchema
     * @param string            $offerId
     * @param array             $statusAlias
     * @param array             $statuses
     * @param array             $sku
     * @param array             $cancelReasonId
     * @param string            $title
     * @param DateTimeImmutable $processedAtFrom
     * @param DateTimeImmutable $processedAtTo
     * @param string            $language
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
    public function createPostingsReport(
        array $deliverySchema,
        string $offerId,
        array $statusAlias,
        array $statuses,
        array $sku,
        array $cancelReasonId,
        string $title,
        DateTimeImmutable $processedAtFrom,
        DateTimeImmutable $processedAtTo,
        string $language = 'RU',
    ): array {
        $body = [
            'filter' => [
                'processed_at_from' => $processedAtFrom->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
                'processed_at_to' => $processedAtTo->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
                'delivery_schema' => $deliverySchema,
                'sku' => $sku,
                'cancel_reason_id' => $cancelReasonId,
                'offer_id' => $offerId,
                'status_alias' => $statusAlias,
                'statuses' => $statuses,
                'title' => $title,
            ],
            'language' => strtoupper($language),
        ];

        return $this->client->post(self::CREATE_POSTING_REPORT, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/finance/cash-flow-statement/list
     *
     * Финансовый отчёт
     *
     * @param DateTimeImmutable $from
     * @param DateTimeImmutable $to
     * @param int               $page
     * @param int               $limit
     * @param bool              $withDetails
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
    public function createFinanceReport(
        DateTimeImmutable $from,
        DateTimeImmutable $to,
        int $page = 1,
        int $limit = 1000,
        bool $withDetails = true,
    ): array {
        $body = [
            'date' => [
                'from' => $from->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
                'to' => $to->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
            ],
            'with_details' => $withDetails,
            'page' => $page,
            'page_size' => $limit
        ];

        return $this->client->post(self::CREATE_FINANCE_REPORT, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/report/discounted/create
     *
     * Запускает генерацию отчёта по уценённым товарам на складе Ozon.
     * Ozon может сам уценить товар, например, при повреждении.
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
    public function createDiscountedReport(): array
    {
        return $this->client->post(self::CREATE_DISCOUNTED_PRODUCTS_REPORT);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/report/discounted/list
     *
     * Возвращает список отчётов, которые были сформированы раньше.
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
    public function discountedProductsReportList(): array
    {
        return $this->client->post(self::DISCOUNTED_PRODUCTS_REPORT_LIST);
    }

    /**
     * Отчёт об остатках на складе
     *
     * POST https://api-seller.ozon.ru/v1/report/warehouse/stock
     *
     * Отчёт с информацией о количестве доступных и зарезервированных единиц товара на складе.
     *
     * В результате запроса будет не сам отчёт, а его уникальный идентификатор.
     * Чтобы получить отчёт, отправьте идентификатор в запросе метода /v1/report/info.
     *
     * @param array  $warehouseId
     * @param string $language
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
    public function warehouseStock(
        array $warehouseId,
        string $language = 'RU',
    ): array
    {
        $body = [
            'language' => strtoupper($language),
            'warehouseId' => $warehouseId,
        ];

        return $this->client->post(self::WAREHOUSE_STOCK, $body);
    }
}
