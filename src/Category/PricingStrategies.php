<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\CompetitorsData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class PricingStrategies extends AbstractCategory
{
    /**
     * Список конкурентов
     */
    private const COMPETITORS_LIST = '/v1/pricing-strategy/competitors/list';

    /**
     * Список стратегий
     */
    private const PRICING_STRATEGIES_LIST = '/v1/pricing-strategy/list';

    /**
     * Создать стратегию
     */
    private const PRICING_STRATEGY_CREATE = '/v1/pricing-strategy/create';

    /**
     * Информация о стратегии
     */
    private const PRICING_STRATEGY_INFO = '/v1/pricing-strategy/info';

    /**
     * Обновить стратегию
     */
    private const PRICING_STRATEGY_UPDATE = '/v1/pricing-strategy/update';

    /**
     * Добавить товары в стратегию
     */
    private const PRICING_STRATEGY_ADD = '/v1/pricing-strategy/products/add';

    /**
     * Список идентификаторов стратегий
     */
    private const PRICING_STRATEGY_ID_BY_PRODUCT_ID = '/v1/pricing-strategy/strategy-ids-by-product-ids';

    /**
     * Список товаров в стратегии
     */
    private const PRICING_STRATEGY_PRODUCT_LIST = '/v1/pricing-strategy/products/list';

    /**
     * Цена товара у конкурента
     */
    private const PRICING_STRATEGY_PRODUCT_INFO = '/v1/pricing-strategy/product/info';

    /**
     * Удалить товары из стратегии
     */
    private const PRICING_STRATEGY_PRODUCTS_DELETE = '/v1/pricing-strategy/products/delete';

    /**
     * Изменить статус стратегии
     */
    private const PRICING_STRATEGY_STATUS = '/v1/pricing-strategy/status';

    /**
     * Удалить стратегию
     */
    private const PRICING_STRATEGY_DELETE = '/v1/pricing-strategy/delete';

    /**
     * Список конкурентов
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/competitors/list
     *
     * Метод для получения списка конкурентов — продавцов с похожими товарами в других интернет-магазинах и маркетплейсах.
     *
     * @param int $page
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
    public function competitorsList(int $page = 1, int $limit = 50): array
    {
        $body = [
            'page' => $page,
            'limit' => $limit,
        ];

        return $this->client->post(self::COMPETITORS_LIST, $body);
    }

    /**
     * Список стратегий
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/list
     *
     * @param int $page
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
    public function pricingStrategyList(int $page = 1, int $limit = 50): array
    {
        $body = [
            'page' => $page,
            'limit' => $limit,
        ];

        return $this->client->post(self::PRICING_STRATEGIES_LIST, $body);
    }

    /**
     * Создать стратегию
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/create
     *
     * @param string            $strategyName
     * @param CompetitorsData[] $competitors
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
    public function pricingStrategyCreate(string $strategyName, array $competitors): array
    {
        $competitorsArray = [];

        foreach ($competitors as $competitor) {
            if (($competitor instanceof CompetitorsData) === false) {
                throw new BadRequestException(
                    'Для создания стратегии необходимо передавать массив объектов ' . CompetitorsData::class,
                    400
                );
            }

            $competitorsArray[] = $competitor->toArray();
        }

        $body = [
            'strategy_name' => $strategyName,
            'competitors' => $competitorsArray,
        ];

        return $this->client->post(self::PRICING_STRATEGY_CREATE, $body);
    }

    /**
     * Информация о стратегии
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/info
     *
     * @param string $strategyId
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
    public function pricingStrategyInfo(string $strategyId): array
    {
        $body = [
            'strategy_id' => $strategyId,
        ];

        return $this->client->post(self::PRICING_STRATEGY_INFO, $body);
    }

    /**
     * Обновить стратегию
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/update
     *
     * Можно обновить все стратегии кроме системной.
     *
     * @param string            $strategyName
     * @param string            $strategyId
     * @param CompetitorsData[] $competitors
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
    public function pricingStrategyUpdate(string $strategyName, string $strategyId, array $competitors): array
    {
        $competitorsArray = [];

        foreach ($competitors as $competitor) {
            if (($competitor instanceof CompetitorsData) === false) {
                throw new BadRequestException(
                    'Для обновления стратегии необходимо передавать массив объектов ' . CompetitorsData::class,
                    400
                );
            }

            $competitorsArray[] = $competitor->toArray();
        }

        $body = [
            'strategy_name' => $strategyName,
            'strategy_id' => $strategyId,
            'competitors' => $competitorsArray,
        ];

        return $this->client->post(self::PRICING_STRATEGY_UPDATE, $body);
    }

    /**
     * Добавить товары в стратегию
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/products/add
     *
     * @param string $strategyId
     * @param array  $productIds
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
    public function pricingStrategyAddProducts(string $strategyId, array $productIds): array
    {
        $body = [
            'strategy_id' => $strategyId,
            'product_id' => $productIds,
        ];

        return $this->client->post(self::PRICING_STRATEGY_ADD, $body);
    }

    /**
     * Список идентификаторов стратегий
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/strategy-ids-by-product-ids
     *
     * @param array $productIds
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
    public function pricingStrategyIdsByProductIds(array $productIds): array
    {
        $body = [
            'product_id' => $productIds,
        ];

        return $this->client->post(self::PRICING_STRATEGY_ID_BY_PRODUCT_ID, $body);
    }

    /**
     * Список товаров в стратегии
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/products/list
     *
     * @param string $strategyId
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
    public function pricingStrategyProductList(string $strategyId): array
    {
        $body = [
            'strategy_id' => $strategyId,
        ];

        return $this->client->post(self::PRICING_STRATEGY_PRODUCT_LIST, $body);
    }

    /**
     * Цена товара у конкурента
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/product/info
     *
     * @param int $productId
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
    public function pricingStrategyProductInfo(int $productId): array
    {
        $body = [
            'product_id' => $productId,
        ];

        return $this->client->post(self::PRICING_STRATEGY_PRODUCT_INFO, $body);
    }

    /**
     * Удалить товары из стратегии
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/products/delete
     *
     * @param array $productIds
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
    public function pricingStrategyProductsDelete(array $productIds): array
    {
        $body = [
            'product_id' => $productIds,
        ];

        return $this->client->post(self::PRICING_STRATEGY_PRODUCTS_DELETE, $body);
    }

    /**
     * Изменить статус стратегии
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/status
     *
     * Можно изменить статус любой стратегии кроме системной.
     *
     * @param string $strategyId
     * @param bool   $enabled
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
    public function pricingStrategyStatus(string $strategyId, bool $enabled): array
    {
        $body = [
            'strategy_id' => $strategyId,
            'enabled' => $enabled,
        ];

        return $this->client->post(self::PRICING_STRATEGY_STATUS, $body);
    }

    /**
     * Удалить стратегию
     *
     * POST https://api-seller.ozon.ru/v1/pricing-strategy/delete
     *
     * Можно удалить любую стратегию кроме системной.
     *
     * @param string $strategyId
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
    public function pricingStrategyDelete(string $strategyId): array
    {
        $body = [
            'strategy_id' => $strategyId,
        ];

        return $this->client->post(self::PRICING_STRATEGY_DELETE, $body);
    }
}
