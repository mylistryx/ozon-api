<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\AddBarcodeData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class ProductBarcodes extends AbstractCategory
{
    /**
     * Привязать штрихкод к товару
     */
    private const ADD_BARCODE = '/v1/barcode/add';

    /**
     * Создать штрихкод для товара
     */
    private const CREATE_BARCODE = '/v1/barcode/generate';

    /**
     * Привязать штрихкод к товару
     *
     * POST https://api-seller.ozon.ru/v1/barcode/add
     *
     * Если у товара есть штрихкод, который не указан в системе Ozon,
     * привяжите его с помощью этого метода. Если штрихкода нет,
     * вы можете создать его через метод `/v1/barcode/generate`.
     *
     * За один запрос вы можете назначить штрихкод не больше чем на 100 товаров.
     * На одном товаре может быть до 100 штрихкодов. Метод можно использовать не больше 20 раз в минуту.
     *
     * @param array $barcodes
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
    public function addBarcode(array $barcodes): array
    {
        $data = [];

        foreach ($barcodes as $barcodeData) {
            if (!$barcodeData instanceof AddBarcodeData) {
                throw new BadRequestException(
                    'Для обновления атрибутов необходимо передавать массив объектов \mylistryx\OzonApi\DTO\AddBarcodeData',
                    400
                );
            }

            $data[] = $barcodeData->toArray();
        }

        $body = [
            'barcodes' => $data,
        ];

        return $this->client->post(self::ADD_BARCODE, $body);
    }

    /**
     * Создать штрихкод для товара
     *
     * POST https://api-seller.ozon.ru/v1/barcode/generate
     *
     * Если у товара нет штрихкода, вы можете создать его с помощью этого метода. Если штрихкод уже есть,
     * но он не указан в системе Ozon, вы можете привязать его через метод `/v1/barcode/add`.
     *
     * За один запрос вы можете создать штрихкоды не больше чем для 100 товаров.
     * Метод можно использовать не больше 20 раз в минуту.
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
    public function createBarcode(array $productIds): array
    {
        return $this->client->post(self::ADD_BARCODE, ['product_ids' => $productIds]);
    }
}
