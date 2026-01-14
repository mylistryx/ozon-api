<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\DeleteFromArchiveData;
use mylistryx\OzonApi\DTO\ImportProductBySkuData;
use mylistryx\OzonApi\DTO\UpdateAttributesData;
use mylistryx\OzonApi\DTO\UpdateOfferIdData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class ProductImportAndUpdate extends AbstractCategory
{
    /**
     * Создать или обновить товар
     */
    private const IMPORT_PRODUCT = '/v2/product/import';

    /**
     * Узнать статус добавления товара
     */
    private const IMPORT_PRODUCT_INFO = '/v1/product/import/info';

    /**
     * Создать товар по Ozon ID
     */
    private const IMPORT_BY_SKUS = '/v1/product/import-by-sku';

    /**
     * Загрузить или обновить изображения товара
     */
    private const PICTURES_IMPORT = '/v1/product/pictures/import';

    /**
     * Проверить статус загрузки изображений товара
     */
    private const PICTURES_INFO = '/v1/product/pictures/info';

    /**
     * Список товаров
     */
    private const PRODUCT_LIST = '/v2/product/list';

    /**
     * Информация о товарах
     */
    private const PRODUCT_INFO = '/v2/product/info';

    /**
     * Получить контент-рейтинг товаров по SKU
     */
    private const RATING_BY_SKU = '/v1/product/rating-by-sku';

    /**
     * Обновить характеристики товара
     */
    private const UPDATE_ATTRIBUTES = '/v1/product/attributes/update';

    /**
     * Получить список товаров по идентификаторам
     */
    private const PRODUCT_INFO_LIST = '/v2/product/info/list';

    /**
     * Получить описание характеристик товара
     */
    private const PRODUCT_INFO_ATTRIBUTES = '/v3/products/info/attributes';

    /**
     * Получить описание товара
     */
    private const PRODUCT_INFO_DESCRIPTION = '/v1/product/info/description';

    /**
     * Получить информацию о лимите на загрузку и обновление товаров
     */
    private const PRODUCT_INFO_LIMIT = '/v4/product/info/limit';

    /**
     * Изменить артикулы товаров из системы продавца
     */
    private const PRODUCT_UPDATE_OFFER_ID = '/v1/product/update/offer-id';

    /**
     * Перенести товар в архив
     */
    private const PRODUCT_ARCHIVE = '/v1/product/archive';

    /**
     * Вернуть товар из архива
     */
    private const PRODUCT_UNARCHIVE = '/v1/product/unarchive';

    /**
     * Удалить товар без SKU из архива
     */
    private const PRODUCT_DELETE = '/v2/products/delete';

    /**
     * Получить список геоограничений для услуг
     */
    private const GEO_RESTRICTIONS_CATALOG_BY_FILTER = '/v1/products/geo-restrictions-catalog-by-filter';

    /**
     * Загрузить коды активации для услуг и цифровых товаров
     */
    private const UPLOAD_DIGITAL_CODES = '/v1/product/upload_digital_codes';

    /**
     * Статус загрузки кодов активации
     */
    private const UPLOAD_DIGITAL_CODES_INFO = '/v1/product/upload_digital_codes/info';

    /**
     * Количество подписавшихся на товар пользователей
     */
    private const SUBSCRIPTION = '/v1/product/info/subscription';

    /**
     * Создать или обновить товар
     * POST https://api-seller.ozon.ru/v2/product/import
     * Метод для создания товаров и обновления информации о них.
     * - В сутки можно создать или обновить определённое количество товаров.
     * Чтобы узнать лимит, используйте /v2/product/info/limit.
     * Если количество загрузок и обновлений товаров превысит лимит, появится ошибка item_limit_exceeded.
     * - В одном запросе можно передать до 100 товаров. Каждый товар — это отдельный элемент в массиве items.
     * Укажите всю информацию о товаре: его характеристики, штрихкод, изображения, габариты, цену и валюту цены.
     * - Указанная валюта должна совпадать с той, которая установлена в настройках личного кабинета.
     * По умолчанию передаётся RUB — российский рубль. Например, если у вас установлена валюта юань,
     * передавайте значение CNY, иначе вернётся ошибка.
     * Товар не будет создан или обновлён, если вы заполните неправильно или не укажете:
     *  - Обязательные характеристики: images, name, offer_id, price, vat и другие характеристики,
     * которые зависят от категории товара.
     * Вы можете узнать их в Базе знаний продавца или получить методом /v3/category/attribute.
     * - Реальные объёмно-весовые характеристики: depth, width, height, dimension_unit, weight, weight_unit.
     * Не пропускайте эти параметры в запросе и не указывайте 0.
     * Для некоторых характеристик можно использовать HTML-теги.
     * Каждый товар в запросе — отдельный элемент массива items.
     * Чтобы объединить две карточки, для каждой передайте 9048 в массиве attributes.
     * Все атрибуты в этих карточках, кроме размера или цвета, должны совпадать.
     *
     * @param array $importData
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
    public function importProduct(array $importData): array
    {
        $body = [
            'items' => [$importData],
        ];

        return $this->client->post(self::IMPORT_PRODUCT, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/import/info
     * Позволяет получить статус создания карточки товара.
     *
     * @param int $taskId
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
    public function getProductImportInfo(int $taskId): array
    {
        $body = [
            'task_id' => $taskId,
        ];

        return $this->client->post(self::IMPORT_PRODUCT_INFO, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/import-by-sku
     *
     * Создаёт товар по указанному Ozon ID. Количество товаров не ограничено.
     * - Обновить товар по Ozon ID нельзя.
     *
     * @param array | ImportProductBySkuData[] $importData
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
    public function importProductBySku(array $importData): array
    {
        $data = [];

        foreach ($importData as $importProductData) {
            if (!$importProductData instanceof ImportProductBySkuData) {
                throw new BadRequestException(
                    'Для обновления продуктов озон по sku необходимо передавать массив объектов \mylistryx\OzonApi\DTO\ImportProductBySkuData',
                    400
                );
            }

            $data[] = $importProductData->toArray();
        }

        $body = [
            'items' => $data,
        ];

        return $this->client->post(self::IMPORT_BY_SKUS, $body);
    }

    /**
     * Обновить характеристики товара
     *
     * POST https://api-seller.ozon.ru/v1/product/attributes/update
     *
     * @param UpdateAttributesData[] $updateAttributesData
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
    public function updateAttributes(array $updateAttributesData): array
    {
        $data = [];

        foreach ($updateAttributesData as $attributesData) {
            if (!$attributesData instanceof UpdateAttributesData) {
                throw new BadRequestException(
                    'Для обновления атрибутов необходимо передавать массив объектов \mylistryx\OzonApi\DTO\UpdateAttributesData',
                    400
                );
            }

            $data[] = $attributesData->toArray();
        }

        $body = [
            'items' => $data,
        ];

        return $this->client->post(self::UPDATE_ATTRIBUTES, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/pictures/import
     *
     * Метод для загрузки или обновления изображений товара
     * - При каждом вызове метода передавайте все изображения, которые должны быть на карточке товара.
     * Например, если вы вызвали метод и загрузили 10 изображений,
     * а затем вызвали метод второй раз и загрузили ещё одно, то все 10 предыдущих сотрутся.
     * - Для загрузки передайте адрес ссылки на изображение в общедоступном облачном хранилище.
     * Формат изображения по ссылке — JPG или PNG.
     * - Изображения в массиве images располагайте в соответствии с желаемым порядком на сайте.
     * Главным будет первое изображение в массиве.
     * - Для каждого товара вы можете загрузить до 15 изображений.
     * - Для загрузки изображений 360 используйте поле images360, для загрузки маркетингового цвета — color_image.
     *
     * @param int    $productId
     * @param string $colorImage
     * @param array  $images
     * @param array  $images360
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
    public function importProductImages(
        int $productId,
        string $colorImage,
        array $images = [],
        array $images360 = [],
    ): array {
        $body = [
            'color_image' => $colorImage,
            'images' => $images,
            'images360' => $images360,
            'product_id' => $productId,
        ];

        return $this->client->post(self::PICTURES_IMPORT, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/pictures/info
     *
     * Проверить статус загрузки изображений товара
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
    public function getProductImagesImportInfo(array $productIds): array
    {
        $body = [
            'product_id' => $productIds,
        ];

        return $this->client->post(self::PICTURES_INFO, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/product/list
     *
     * Список товаров
     *
     * @param array  $offerId
     * @param array  $productId
     * @param string $lastId
     * @param string $visibility
     * @param int    $limit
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
    public function getProductList(
        array $offerId = [],
        array $productId = [],
        string $lastId = '',
        string $visibility = 'ALL',
        int $limit = 1000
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

        return $this->client->post(self::PRODUCT_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/product/info
     *
     * @param int        $productId
     * @param string     $offerId
     * @param int | null $sku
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
    public function getProductInfo(int $productId, string $offerId = '', ?int $sku = null): array
    {
        $body = [
            'offer_id' => $offerId,
            'product_id' => $productId,
            'sku' => $sku,
        ];

        return $this->client->post(self::PRODUCT_INFO, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/rating-by-sku
     *
     * Метод для получения контент-рейтинга товаров, а также рекомендаций по его увеличению.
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
    public function getProductRatingBySku(array $skus): array
    {
        $body = [
            'skus' => $skus,
        ];

        return $this->client->post(self::RATING_BY_SKU, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/product/info/list
     *
     * Метод для получения массива товаров по их идентификаторам.
     * - В теле запроса должен быть массив однотипных идентификаторов, в ответе будет массив items.
     * - Для каждого товара внутри массива items поля совпадают с полями из метода /v2/product/info.
     *
     * @param array $offerIds
     * @param array $productIds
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
    public function getProductInfoList(array $offerIds = [], array $productIds = [], array $skus = []): array
    {
        $body = [
            'offer_id' => $offerIds,
            'product_id' => $productIds,
            'skus' => $skus,
        ];

        return $this->client->post(self::PRODUCT_INFO_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v3/products/info/attributes
     *
     * Возвращает описание характеристик товара по его идентификатору.
     *   - Товар можно искать по offer_id или product_id.
     *
     * @param array         $offerId
     * @param array         $productId
     * @param string        $visibility
     * @param int           $limit
     * @param string | null $lastId
     * @param string        $sortDir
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
    public function getProductsInfoAttributes(
        array $offerId = [],
        array $productId = [],
        string $visibility = 'ALL',
        int $limit = 1000,
        string $lastId = null,
        string $sortDir = 'ASC'
    ): array {
        $body = [
            'filter' => [
                'offer_id' => $offerId,
                'product_id' => $productId,
                'visibility' => strtoupper($visibility),
            ],
            'last_id' => $lastId,
            'limit' => $limit,
            'sort_dir' => strtoupper($sortDir),
        ];

        return $this->client->post(self::PRODUCT_INFO_ATTRIBUTES, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/info/description
     *
     * Получить описание товара
     *
     * @param string     $offerId
     * @param int | null $productId
     *
     * @return array
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws InternalServerException
     * @throws NotFoundException
     */
    public function getProductInfoDescription(string $offerId = '', ?int $productId = null): array
    {
        $body = [
            'offer_id' => $offerId,
            'product_id' => $productId,
        ];

        return $this->client->post(self::PRODUCT_INFO_DESCRIPTION, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v4/product/info/limit
     *
     * Получить информацию о лимите на загрузку и обновление товаров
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
    public function getProductInfoLimit(): array
    {
        return $this->client->post(self::PRODUCT_INFO_LIMIT);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/update/offer-id
     *
     * Метод для изменения offer_id, привязанных к товарам. Вы можете изменить несколько offer_id.
     * - Рекомендуем передавать до 250 значений в массиве.
     *
     * @param array | UpdateOfferIdData[] $offerIdData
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
    public function updateProductOfferId(array $offerIdData): array
    {
        $data = [];

        foreach ($offerIdData as $updateOfferIdData) {
            if (!$updateOfferIdData instanceof UpdateOfferIdData) {
                throw new BadRequestException(
                    'Для обновления offerId продуктов озон необходимо передавать массив объектов \mylistryx\OzonApi\DTO\UpdateOfferIdData',
                    400
                );
            }

            $data[] = $updateOfferIdData->toArray();
        }

        $body = [
            'update_offer_id' => $data,
        ];

        return $this->client->post(self::PRODUCT_UPDATE_OFFER_ID, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/archive
     *
     * Перенести товар в архив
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
    public function archiveProduct(array $productIds): array
    {
        $body = [
            'product_id' => $productIds,
        ];

        return $this->client->post(self::PRODUCT_ARCHIVE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/unarchive
     *
     * Вернуть товар из архива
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
    public function unarchiveProduct(array $productIds): array
    {
        $body = [
            'product_id' => $productIds,
        ];

        return $this->client->post(self::PRODUCT_UNARCHIVE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/products/delete
     *
     * Удалить товар без SKU из архива
     * - В одном запросе можно передать до 500 идентификаторов.
     *
     * @param array | DeleteFromArchiveData[] $products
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
    public function deleteProductFromArchive(array $products): array
    {
        $data = [];

        foreach ($products as $deleteFromArchiveData) {
            if (!$deleteFromArchiveData instanceof DeleteFromArchiveData) {
                throw new BadRequestException(
                    'Для обновления offerId продуктов озон необходимо передавать массив объектов \mylistryx\OzonApi\DTO\DeleteFromArchiveData',
                    400
                );
            }

            $data[] = $deleteFromArchiveData->toArray();
        }

        $body = [
            'products' => $data,
        ];

        return $this->client->post(self::PRODUCT_DELETE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/products/geo-restrictions-catalog-by-filter
     *
     * Получить список геоограничений для услуг
     *
     * @param bool  $onlyVisible
     * @param array $names
     * @param int   $lastOrderNumber
     * @param int   $limit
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
    public function getGeoRestrictionsCatalog(
        bool $onlyVisible = true,
        array $names = [],
        int $lastOrderNumber = 0,
        int $limit = 1000
    ): array {
        $body = [
            'filter' => [
                'names' => $names,
                'only_visible' => $onlyVisible,
            ],
            'last_order_number' => $lastOrderNumber,
            'limit' => $limit,
        ];

        return $this->client->post(self::GEO_RESTRICTIONS_CATALOG_BY_FILTER, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/upload_digital_codes
     *
     * Загрузите коды активации, если вы загружаете цифровые товары или услуги.
     * Код активации привязывается к карточке цифрового товара.
     *
     * @param int   $productId
     * @param array $digitalCodes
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
    public function uploadDigitalCodes(int $productId, array $digitalCodes = []): array
    {
        $body = [
            'digital_codes' => $digitalCodes,
            'product_id' => $productId,
        ];

        return $this->client->post(self::UPLOAD_DIGITAL_CODES, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/upload_digital_codes/info
     *
     * Метод для получения статуса загрузки кодов активации для услуг и цифровых товаров.
     *
     * @param int $taskId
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
    public function uploadDigitalCodesInfo(int $taskId): array
    {
        $body = [
            'task_id' => $taskId,
        ];

        return $this->client->post(self::UPLOAD_DIGITAL_CODES_INFO, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/product/info/subscription
     *
     * Метод для получения количества пользователей, которые нажали Узнать о поступлении на странице товара.
     *
     * @param array $skus
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws InternalServerException
     * @throws NotFoundException
     */
    public function getSubscription(array $skus): array
    {
        $body = [
            'skus' => $skus,
        ];

        return $this->client->post(self::SUBSCRIPTION, $body);
    }
}
