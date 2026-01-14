<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\PolygonData;
use mylistryx\OzonApi\DTO\WarehouseLocation;
use mylistryx\OzonApi\DTO\WarehouseLocationData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class Polygon extends AbstractCategory
{
    /**
     * Создайте полигон доставки
     */
    private const CREATE_POLYGON = '/v1/polygon/create';

    /**
     * Свяжите метод доставки с полигоном доставки
     */
    private const BIND_POLYGON = '/v1/polygon/bind';

    /**
     * @param string $coordinates [[[30.149574279785153,59.86550435303646],[30.21205902099609,59.846884387977326],[30.255661010742184,59.86240174913176],[30.149574279785153,59.86550435303646]]]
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
    public function createPolygon(string $coordinates): array
    {
        return $this->client->post(self::CREATE_POLYGON, ['coordinates' => $coordinates]);
    }

    /**
     * Свяжите метод доставки с полигоном доставки
     *
     * POST https://api-seller.ozon.ru/v1/polygon/bind
     *
     * @param int                   $deliveryMethodId
     * @param PolygonData[]         $polygons
     * @param WarehouseLocationData $warehouseLocation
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
    public function bindPolygon(int $deliveryMethodId, array $polygons, WarehouseLocationData $warehouseLocation): array
    {
        $polygonData = [];

        foreach ($polygons as $polygon) {
            if (($polygon instanceof PolygonData) === false) {
                throw new BadRequestException(
                    'Для привязки полигонов необходимо передавать массив объектов ' . PolygonData::class,
                    400
                );
            }

            $polygonData[] = $polygon->toArray();
        }

        $body = [
            'delivery_method_id' => $deliveryMethodId,
            'polygons' => $polygonData,
            'warehouse_location' => $warehouseLocation->toArray(),
        ];

        return $this->client->post(self::BIND_POLYGON, $body);
    }
}
