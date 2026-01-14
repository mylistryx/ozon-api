<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\ProductsExemplarData;
use mylistryx\OzonApi\DTO\SetProductsExemplarData;
use mylistryx\OzonApi\DTO\ShipPackagesData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class FbsAndRfbsMarkingCodeManagement extends AbstractCategory
{
    /**
     * Валидация кодов маркировки
     */
    private const FBS_POSTING_PRODUCT_EXEMPLAR_VALIDATE = '/v4/fbs/posting/product/exemplar/validate';

    /**
     * Проверить и сохранить данные экземпляров
     */
    private const FBS_POSTING_PRODUCT_EXEMPLAR_SET = '/v4/fbs/posting/product/exemplar/set';

    /**
     * Получить статус проверки экземпляров
     */
    private const FBS_POSTING_PRODUCT_EXEMPLAR_STATUS = '/v4/fbs/posting/product/exemplar/status';

    /**
     * Собрать заказ (версия 4)
     */
    private const FBS_POSTING_FBS_SHIP = '/v4/posting/fbs/ship';

    /**
     * Валидация кодов маркировки
     *
     * POST https://api-seller.ozon.ru/v4/fbs/posting/product/exemplar/validate
     *
     * Метод для проверки кодов на соответствие требованиям системы «Честный ЗНАК» по количеству и составу символов.
     *
     * Если у вас нет номера грузовой таможенной декларации (ГТД), вы можете его не указывать.
     *
     * @param string $postingNumber
     * @param array  $products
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
    public function fbsPostingProductExemplarValidate(
        string $postingNumber,
        array $products,
    ): array {
        $productsArray = [];

        foreach ($products as $product) {
            if (!$product instanceof ProductsExemplarData) {
                throw new BadRequestException(
                    '
                        Для валидации кодов маркировки необходимо передавать массив объектов 
                    ' . ProductsExemplarData::class,
                    400
                );
            }

            $productsArray[] = $product->toArray();
        }

        $body = [
            'posting_number' => $postingNumber,
            'products' => $productsArray,
        ];

        return $this->client->post(self::FBS_POSTING_PRODUCT_EXEMPLAR_VALIDATE, $body);
    }

    /**
     * Проверить и сохранить данные экземпляров
     *
     * POST https://api-seller.ozon.ru/v4/fbs/posting/product/exemplar/set
     *
     * Асинхронный метод:
     *
     * для проверки наличия экземпляров в обороте в системе «Честный ЗНАК»;
     * для сохранения данных экземпляров.
     * Чтобы получить результаты проверок, используйте метод `/v4/fbs/posting/product/exemplar/status`.
     *
     * При необходимости укажите номер грузовой таможенной декларации в параметре gtd.
     * Если его нет, передайте значение `is_gtd_absent = true`.
     *
     * Если у вас несколько одинаковых товаров в отправлении,
     * укажите один `product_id` и массив `exemplars` для каждого товара из отправления.
     *
     * Всегда передавайте полный набор данных по экземплярам и продуктам.
     *
     * Например, в вашей системе 10 экземпляров. Вы передали их для проверки и сохранения.
     * Потом добавили в своей системе ещё 60 экземпляров.
     * При повторной передаче экземпляров для проверки и сохранения укажите все экземпляры:
     * и старые, и только что добавленные.
     *
     * @param string $postingNumber
     * @param array  $products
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
    public function fbsPostingProductExemplarSet(
        string $postingNumber,
        array $products,
    ): array {
        $productsArray = [];

        foreach ($products as $product) {
            if (!$product instanceof SetProductsExemplarData) {
                throw new BadRequestException(
                    '
                        Для созранения данных экземпляров необходимо передавать массив объектов 
                    ' . SetProductsExemplarData::class,
                    400
                );
            }

            $productsArray[] = $product->toArray();
        }

        $body = [
            'posting_number' => $postingNumber,
            'products' => $productsArray,
        ];

        return $this->client->post(self::FBS_POSTING_PRODUCT_EXEMPLAR_SET, $body);
    }

    /**
     * Получить статус проверки экземпляров
     *
     * POST https://api-seller.ozon.ru/v4/fbs/posting/product/exemplar/status
     *
     * Метод для получения статусов проверки экземпляров, переданных в методе `/v4/fbs/posting/product/exemplar/set`.
     * Также возвращает данные по этим экземплярам.
     *
     * @param string $postingNumber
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
    public function fbsPostingProductExemplarStatus(
        string $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_POSTING_PRODUCT_EXEMPLAR_STATUS, $body);
    }

    /**
     * Собрать заказ (версия 4)
     *
     * POST https://api-seller.ozon.ru/v4/posting/fbs/ship
     *
     * Делит заказ на отправления и переводит его в статус `awaiting_deliver.`
     *
     * Каждый элемент в `packages` может содержать несколько элементов products или отправлений.
     * Каждый элемент в `products` — это товар, включённый в данное отправление.
     *
     * Разделить заказ нужно, если:
     *
     * товары не помещаются в одну упаковку,
     * товары нельзя сложить в одну упаковку.
     * Отличается от `/v3/posting/fbs/ship` отсутствием передачи информации по экземплярам в запросе.
     *
     * @param string $postingNumber
     * @param array  $packages
     * @param bool   $additionalData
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
    public function fbsPostingShip(
        string $postingNumber,
        array $packages,
        bool $additionalData = true
    ): array {
        $packagesArray = [];

        foreach ($packages as $package) {
            if (!$package instanceof ShipPackagesData) {
                throw new BadRequestException(
                    '
                        Для сбора заказа необходимо передавать массив объектов 
                    ' . ShipPackagesData::class,
                    400
                );
            }

            $packagesArray[] = $package->toArray();
        }

        $body = [
            'posting_number' => $postingNumber,
            'packages' => $packagesArray,
            'with' => [
                'additional_data' => $additionalData,
            ]
        ];

        return $this->client->post(self::FBS_POSTING_FBS_SHIP, $body);
    }
}
