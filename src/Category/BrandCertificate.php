<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class BrandCertificate extends AbstractCategory
{
    /**
     * Список сертифицируемых брендов
     */
    private const COMPANY_CERTIFICATION_LIST = '/v1/brand/company-certification/list';

    /**
     * Список сертифицируемых брендов
     *
     * POST https://api-seller.ozon.ru/v1/brand/company-certification/list
     *
     * Метод для получения списка брендов, для которых требуется предоставить сертификат.
     * - Ответ содержит список брендов, товары которых есть в вашем личном кабинете.
     * - Список брендов может изменяться, если Ozon получит требование от бренда предоставлять сертификат.
     *
     * @param int $page
     * @param int $pageSize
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
    public function companyCertificationList(int $page = 1, int $pageSize = 1000): array
    {
        $body = [
            'page' => $page,
            'page_size' => $pageSize,
        ];

        return $this->client->post(self::COMPANY_CERTIFICATION_LIST, $body);
    }
}
