<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class Overhead extends AbstractCategory
{
    /**
     * Список накладных
     */
    private const WAYBILL_ACCEPTANCE_RESULTS = '/v1/supplier/orders/{orderId}/waybill_acceptance_results';

    /**
     * Результаты приёмки
     */
    private const WAYBILL_ACCEPTANCE_RESULTS_BY_WAYBILL_ID = '/v1/supplier/waybill_acceptance_results/{waybillId}';

    /**
     * GET https://api-seller.ozon.ru/v1/supplier/orders/{orderId}/waybill_acceptance_results
     *
     * Метод для получения списка накладных по номеру заявки.
     * - Пример URL с orderId = 354679434: /v1/supplier/orders/354679434/waybill_acceptance_results
     *
     * @param string $orderId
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
    public function waybillAcceptanceResults(string $orderId): array
    {
        $url = str_replace(
            '{orderId}',
            $orderId,
            self::WAYBILL_ACCEPTANCE_RESULTS
        );

        return $this->client->get($url);
    }

    /**
     * GET https://api-seller.ozon.ru/v1/supplier/waybill_acceptance_results/{waybillId}
     *
     * Метод для получения результатов приёмки по номеру накладной.
     * - Пример URL с waybillId = 0: /v1/supplier/waybill_acceptance_results/0
     *
     * @param string $waybillId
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
    public function waybillAcceptanceResultsByWaybillId(string $waybillId): array
    {
        $url = str_replace(
            '{waybillId}',
            $waybillId,
            self::WAYBILL_ACCEPTANCE_RESULTS_BY_WAYBILL_ID
        );

        return $this->client->get($url);
    }
}
