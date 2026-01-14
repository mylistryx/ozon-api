<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class CertificateOfQuality extends AbstractCategory
{
    /**
     * Список типов соответствия требованиям (версия 1)
     */
    private const ACCORDANCE_TYPES = '/v1/product/certificate/accordance-types';

    /**
     * Список типов соответствия требованиям (версия 2)
     */
    private const ACCORDANCE_TYPES_LIST = '/v1/product/certificate/accordance-types';

    /**
     * Справочник типов документов
     */
    private const TYPES = '/v1/product/certificate/types';

    /**
     * Список сертифицируемых категорий
     */
    private const CERTIFICATION_LIST = '/v1/product/certification/list';


    /**
     * Привязать сертификат к товару
     */
    private const CERTIFICATE_BIND = '/v1/product/certificate/bind';

    /**
     * Удалить сертификат
     */
    private const CERTIFICATE_DELETE = '/v1/product/certificate/delete';

    /**
     * Информация о сертификате
     */
    private const CERTIFICATE_INFO = '/v1/product/certificate/info';

    /**
     * Список сертификатов
     */
    private const CERTIFICATE_LIST = '/v1/product/certificate/list';

    /**
     * Список возможных статусов товаров
     */
    private const CERTIFICATE_PRODUCT_STATUS_LIST = '/v1/product/certificate/product_status/list';

    /**
     *
     */
    private const CERTIFICATE_UNBIND = '/v1/product/certificate/product_status/list';

    /**
     * Список товаров, привязанных к сертификату
     */
    private const CERTIFICATE_PRODUCT_LIST = '/v1/product/certificate/unbind';

    /**
     *Возможные причины отклонения сертификата
     */
    private const CERTIFICATE_PRODUCT_REJECTIONS_REASONS_LIST = '/v1/product/certificate/rejection_reasons/list';

    /**
     * Возможные статусы сертификатов
     */
    private const CERTIFICATE_STATUS_LIST = '/v1/product/certificate/status/list';

    /**
     * Список типов соответствия требованиям (версия 1)
     *
     * GET https://api-seller.ozon.ru/v1/product/certificate/accordance-types
     *
     * Справочник типов соответствия требованиям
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
    public function certificateAccordanceTypes(): array
    {
        return $this->client->get(self::ACCORDANCE_TYPES);
    }

    /**
     * Список типов соответствия требованиям (версия 2)
     *
     * GET https://api-seller.ozon.ru/v2/product/certificate/accordance-types/list
     *
     * Справочник типов соответствия требованиям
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
    public function certificateAccordanceTypesList(): array
    {
        return $this->client->get(self::ACCORDANCE_TYPES_LIST);
    }

    /**
     * Справочник типов документов
     *
     * GET https://api-seller.ozon.ru/v1/product/certificate/types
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
    public function certificateTypes(): array
    {
        return $this->client->get(self::TYPES);
    }



    /**
     * POST https://api-seller.ozon.ru/v1/product/certification/list
     *
     * Список сертифицируемых категорий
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
    public function certificationList(int $page = 1, int $pageSize = 1000): array
    {
        $body = [
            'page' => $page,
            'page_size' => $pageSize,
        ];

        return $this->client->post(self::CERTIFICATION_LIST, $body);
    }

    /**
     * Привязать сертификат к товару
     *
     * POST https://api-seller.ozon.ru/v1/product/certificate/bind
     *
     * @param int   $certificateId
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
    public function certificateBind(int $certificateId, array $productIds = []): array
    {
        $body = [
            'certificate_id' => $certificateId,
            'product_id' => $productIds,
        ];

        return $this->client->post(self::CERTIFICATE_BIND, $body);
    }

    /**
     * Удалить сертификат
     *
     * POST https://api-seller.ozon.ru/v1/product/certificate/delete
     *
     * @param int $certificateId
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
    public function certificateDelete(int $certificateId): array
    {
        $body = [
            'certificate_id' => $certificateId,
        ];

        return $this->client->post(self::CERTIFICATE_DELETE, $body);
    }

    /**
     * Информация о сертификате
     *
     * POST https://api-seller.ozon.ru/v1/product/certificate/info
     *
     * @param string $certificateNumber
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
    public function certificateInfo(string $certificateNumber): array
    {
        $body = [
            'certificate_number' => $certificateNumber,
        ];

        return $this->client->post(self::CERTIFICATE_INFO, $body);
    }

    /**
     * Список сертификатов
     *
     * POST https://api-seller.ozon.ru/v1/product/certificate/list
     *
     * @param string $offerId
     * @param string $status
     * @param string $type
     * @param int    $page
     * @param int    $pageSize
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
    public function certificateList(
        string $offerId,
        string $status,
        string $type,
        int $page = 1,
        int $pageSize = 1000
    ): array {
        $body = [
            'offer_id' => $offerId,
            'status' => $status,
            'type' => $type,
            'page' => $page,
            'page_size' => $pageSize,
        ];

        return $this->client->post(self::CERTIFICATE_LIST, $body);
    }

    /**
     * Список возможных статусов товаров
     *
     * POST https://api-seller.ozon.ru/v1/product/certificate/product_status/list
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
    public function certificateProductStatusList(): array
    {
        return $this->client->post(self::CERTIFICATE_PRODUCT_STATUS_LIST);
    }

    /**
     * Список товаров, привязанных к сертификату
     *
     * POST https://api-seller.ozon.ru/v1/product/certificate/products/list
     *
     * @param int    $certificateId
     * @param string $productStatusCode
     * @param int    $page
     * @param int    $pageSize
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
    public function certificateProductList(
        int $certificateId,
        string $productStatusCode,
        int $page = 1,
        int $pageSize = 1000
    ): array {
        $body = [
            'certificate_id' => $certificateId,
            'product_status_code' => $productStatusCode,
            'page' => $page,
            'page_size' => $pageSize,
        ];

        return $this->client->post(self::CERTIFICATE_PRODUCT_LIST, $body);
    }

    /**
     * Отвязать товар от сертификата
     * POST https://api-seller.ozon.ru/v1/product/certificate/unbind
     *
     * @param int   $certificateId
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
    public function certificateUnbind(int $certificateId, array $productIds = []): array
    {
        $body = [
            'certificate_id' => $certificateId,
            'product_id' => $productIds,
        ];

        return $this->client->post(self::CERTIFICATE_UNBIND, $body);
    }

    /**
     * Возможные причины отклонения сертификата
     *
     * POST https://api-seller.ozon.ru/v1/product/certificate/rejection_reasons/list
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
    public function certificateProductRejectionReasonsList(): array
    {
        return $this->client->post(self::CERTIFICATE_PRODUCT_REJECTIONS_REASONS_LIST);
    }

    /**
     * Возможные статусы сертификатов
     *
     * POST https://api-seller.ozon.ru/v1/product/certificate/status/list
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
    public function certificateStatusList(): array
    {
        return $this->client->post(self::CERTIFICATE_STATUS_LIST);
    }
}
