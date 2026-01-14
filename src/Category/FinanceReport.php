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

class FinanceReport extends AbstractCategory
{
    /**
     * Отчёт о реализации товаров
     */
    private const REALIZATION = '/v1/finance/realization';

    /**
     * Список транзакций (версия 3)
     */
    private const TRANSACTION_LIST = '/v3/finance/transaction/list';

    /**
     * Суммы транзакций
     */
    private const TRANSACTION_TOTALS = '/v3/finance/transaction/totals';

    /**
     * POST https://api-seller.ozon.ru/v1/finance/realization
     * @deprecated 27 мая 2024 года метод будет отключён. Переключитесь на /v2/finance/realization
     * @see https://docs.ozon.ru/api/seller/#operation/FinanceAPI_GetRealizationReportV2
     * Отчёт о реализации доставленных и возвращённых товаров за месяц. Отмены и невыкупы не включаются.
     * Отчёт придёт не позднее 5-го числа следующего месяца.
     *
     * @param string $date - Формат yyyy-mm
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
    public function realization(string $date): array
    {
        $body = [
            'date' => $date,
        ];

        return $this->client->post(self::REALIZATION, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v3/finance/transaction/list
     *
     * Возвращает подробную информацию по всем начислениям.
     * Максимальный период, за который можно получить информацию в одном запросе — 1 месяц1.
     * - Если в запросе не указывать ***posting_number***,
     * то в ответе будут все отправления за указанный период или отправления определённого типа.
     * Используйте метод с последовательной отправкой запросов.
     * @see https://docs.ozon.ru/api/seller/#operation/FinanceAPI_FinanceTransactionListV3
     *
     * @param DateTimeImmutable $dateFrom
     * @param DateTimeImmutable $dateTo
     * @param array             $operationType
     * @param string            $postingNumber
     * @param string            $transactionType
     * @param int               $page
     * @param int               $pageSize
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
    public function getTransactionList(
        DateTimeImmutable $dateFrom,
        DateTimeImmutable $dateTo,
        array $operationType,
        string $postingNumber = '',
        string $transactionType = 'all',
        int $page = 1,
        int $pageSize = 1000
    ): array {
        $body = [
            'filter' => [
                'date' => [
                    'from' => $dateFrom->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
                    'to' => $dateTo->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
                ],
                'operation_type' => $operationType,
                'posting_number' => $postingNumber,
                'transaction_type' => strtolower($transactionType),
            ],
            'page' => $page,
            'page_size' => $pageSize,
        ];

        return $this->client->post(self::TRANSACTION_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v3/finance/transaction/totals
     *
     * Возвращает итоговые суммы по транзакциям за указанный период.
     * @see https://docs.ozon.ru/api/seller/#operation/FinanceAPI_FinanceTransactionTotalV3
     *
     * @param DateTimeImmutable $dateFrom
     * @param DateTimeImmutable $dateTo
     * @param string            $postingNumber
     * @param string            $transactionType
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
    public function getTransactionsTotal(
        DateTimeImmutable $dateFrom,
        DateTimeImmutable $dateTo,
        string $postingNumber = '',
        string $transactionType = 'all'
    ): array {
        $body = [
            'date' => [
                'from' => $dateFrom->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
                'to' => $dateTo->setTimezone(new DateTimeZone('UTC'))->format(DateTimeInterface::ATOM),
            ],
            'posting_number' => $postingNumber,
            'transaction_type' => strtolower($transactionType),
        ];

        return $this->client->post(self::TRANSACTION_TOTALS, $body);
    }
}
