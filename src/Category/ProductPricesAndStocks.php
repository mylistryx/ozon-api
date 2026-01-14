<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\ImportPriceData;
use mylistryx\OzonApi\DTO\ImportStockData;
use mylistryx\OzonApi\DTO\ProductStocksData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class ProductPricesAndStocks extends AbstractCategory
{
    /**
     * Обновить остатки
     */
    private const IMPORT_STOCKS = '/v1/product/import/stocks';

    /**
     * Обновить количество товаров на складах
     */
    private const UPDATE_PRODUCT_STOCKS = '/v2/products/stocks';

    /**
     * Информация о количестве товаров
     */
    private const INFO_STOCKS = '/v3/product/info/stocks';

    /**
     * Информация об остатках на складах продавца (FBS и rFBS)
     */
    private const STOCKS_BY_WAREHOUSE_FBS = '/v1/product/info/stocks-by-warehouse/fbs';

    /**
     * Обновить цену
     */
    private const IMPORT_PRICES = '/v1/product/import/prices';

    /**
     * Получить информацию о цене товара
     */
    private const INFO_PRICES = '/v4/product/info/prices';

    /**
     * Узнать информацию об уценке и основном товаре по SKU уценённого товара
     */
    private const INFO_DISCOUNTED = '/v1/product/info/discounted';

    /**
     * Установить скидку на уценённый товар
     */
    private const UPDATE_DISCOUNTED = '/v1/product/update/discounted';

    /**
     * POST https://api-seller.ozon.ru/v1/product/import/stocks
     *
     * Позволяет изменить информацию о количестве товара в наличии. Метод используется только для FBS и rFBS складов.
     * - За один запрос можно изменить наличие для 100 товаров. В минуту можно отправить до 80 запросов.
     * - Задать наличие товара возможно только после того, как его статус сменится на processed.
     *
     * @param array | ImportStockData[] $stocksData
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
    public function importStocks(array $stocksData): array
    {
        $stocks = [];

        foreach ($stocksData as $importStockData) {
            if (!$importStockData instanceof ImportStockData) {
                throw new BadRequestException(
                    'Для обновления остатков озон FBS необходимо передавать массив объектов \mylistryx\OzonApi\DTO\ImportStockData',
                    400
                );
            }

            $stocks[] = $importStockData->toArray();
        }

        $body = [
            'stocks' => $stocks,
        ];

        return $this->client->post(self::IMPORT_STOCKS, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/products/stocks
     *
     * Позволяет изменить информацию о количестве товара в наличии.
     * - За один запрос можно изменить наличие для ***100*** товаров. В минуту можно отправить до ***80*** запросов.
     * `Обновлять остатки товара на одном складе можно только 1 раз в 2 минуты, иначе в ответе будет ошибка TOO_MANY_REQUESTS.`
     * - Задать наличие товара возможно только после того, как его статус сменится на ***processed***.
     * - Остатки крупногабаритных товаров можно обновлять только на предназначенных для них складах.
     *
     * @param array | ProductStocksData[] $productStocksData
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
    public function productsStock(array $productStocksData): array
    {
        $stocks = [];

        foreach ($productStocksData as $stockData) {
            if (!$stockData instanceof ProductStocksData) {
                throw new BadRequestException(
                    'Для обновления количества товаров озон FBS необходимо передавать массив объектов \mylistryx\OzonApi\DTO\ProductStocksData',
                    400
                );
            }

            $stocks[] = $stockData->toArray();
        }

        $body = [
            'stocks' => $stocks,
        ];

        return $this->client->post(self::UPDATE_PRODUCT_STOCKS, $body);
    }

    /**
     * POST /v3/product/info/stocks
     *
     * Возвращает информацию о ĸоличестве товаров на сĸладах:
     *   - сĸольĸо единиц есть в наличии,
     *   - сĸольĸо зарезервировано поĸупателями.
     *
     * @param array<string>         $offerId
     * @param array<int>         $productId
     * @param string        $visibility
     * @param int           $limit
     * @param string | null $lastId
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
    public function infoStocks(
        array $offerId = [],
        array $productId = [],
        string $visibility = 'ALL',
        int $limit = 1000,
        ?string $lastId = null
    ): array {
        $body = [
            'filter' => [
                'offer_id' => $offerId,
                'product_id' => $productId,
                'visibility' => strtoupper($visibility),
            ],
            'last_id' => $lastId,
            'limit' => $limit
        ];

        return $this->client->post(self::INFO_STOCKS, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/info/stocks-by-warehouse/fbs
     *
     * Информация об остатках на складах продавца (FBS и rFBS)
     *
     * @param array $skus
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
    public function getStockByWarehouseFbs(array $skus): array
    {
        $body = [
            'sku' => $skus,
        ];

        return $this->client->post(self::STOCKS_BY_WAREHOUSE_FBS, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/import/prices
     *
     * Позволяет изменить цену одного или нескольких товаров.
     * - За один запрос можно изменить цены для 1000 товаров.
     * - Чтобы сбросить old_price или premium_price — поставьте 0 у этих параметров.
     * - Новая цена должна отличаться от старой минимум на 5%.
     *
     * @param array | ImportPriceData[] $pricesData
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
    public function updatePrices(array $pricesData): array
    {
        $prices = [];

        foreach ($pricesData as $priceData) {
            if (!$priceData instanceof ImportPriceData) {
                throw new BadRequestException(
                    'Для обновления цен необходимо передавать массив объектов \mylistryx\OzonApi\DTO\ImportPriceData',
                    400
                );
            }

            $prices[] = $priceData->toArray();
        }

        $body = [
            'prices' => $prices,
        ];

        return $this->client->post(self::IMPORT_PRICES, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v4/product/info/prices
     *
     * Получить информацию о цене товара
     *   - В запросе вы можете передать максимум 1000 товаров.
     *
     * @param array  $offerId
     * @param array  $productId
     * @param string $visibility
     * @param int    $limit
     * @param string $lastId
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
    public function getPriceInfo(
        array $offerId = [],
        array $productId = [],
        string $visibility = 'ALL',
        int $limit = 1000,
        string $lastId = ''
    ): array {
        $body = [
            'filter' => [
                'offer_id' => $offerId,
                'product_id' => $productId,
                'visibility' => strtoupper($visibility),
            ],
            'last_id' => $lastId,
            'limit' => $limit
        ];

        return $this->client->post(self::INFO_PRICES, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/info/discounted
     *
     * Метод для получения информации о состоянии и дефектах уценённого товара по его SKU.
     * Также метод возвращает SKU основного товара.
     *
     * @param array $discountedSkus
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
    public function getDiscountedProducts(array $discountedSkus): array
    {
        $body = [
            'discounted_skus' => $discountedSkus,
        ];

        return $this->client->post(self::INFO_DISCOUNTED, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/update/discount
     *
     * Метод для установки размера скидки на уценённые товары, продающиеся по схеме FBS.
     *
     * @param int $discount Размер скидки: от 3 до 99 процентов.
     * @param int $product_id Идентификатор товара.
     * @return array
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws InternalServerException
     * @throws NotFoundException
     * @throws GuzzleException
     */
    public function setDiscountedProducts(int $discount, int $product_id): array
    {
        $body = [
            'discount' => $discount,
            'product_id' => $product_id,
        ];

        return $this->client->post(self::UPDATE_DISCOUNTED, $body);
    }
}
