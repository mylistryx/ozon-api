<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class Cancellations extends AbstractCategory
{
    /**
     * Получить информацию о заявке на отмену rFBS
     */
    private const GET = '/v1/conditional-cancellation/get';

    /**
     * Получить список заявок на отмену rFBS
     */
    private CONST LIST = '/v1/conditional-cancellation/list';

    /**
     * Подтвердить заявку на отмену rFBS
     */
    private const APPROVE = '/v1/conditional-cancellation/approve';

    /**
     * Отклонить заявку на отмену rFBS
     */
    private const REJECT = '/v1/conditional-cancellation/reject';

    /**
     * POST https://api-seller.ozon.ru/v1/conditional-cancellation/get
     *
     * Метод для получения информации о заявке на отмену rFBS-заказа.
     *
     * @param int $cancellationId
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
    public function conditionalCancellationGet(
        int $cancellationId,
    ): array {
        $body = [
            'cancellation_id' => $cancellationId,
        ];

        return $this->client->post(self::GET, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/conditional-cancellation/list
     *
     * Метод для получения списка заявок на отмену rFBS-заказов.
     *
     * @param array  $cancellationInitiator
     * @param array  $postingNumber
     * @param string $state
     * @param bool   $counters
     * @param int    $limit
     * @param int    $offset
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
    public function conditionalCancellationList(
        array $cancellationInitiator,
        array $postingNumber,
        string $state = 'ALL',
        bool $counters = true,
        int $limit = 1000,
        int $offset = 0
    ): array {
        $body = [
            'filter' => [
                'cancellation_initiator' => $cancellationInitiator,
                'posting_number' => $postingNumber,
                'state' => strtoupper($state),
            ],
            'with' => [
                'counters' => $counters,
            ],
            'offset' => $offset,
            'limit' => $limit,
        ];

        return $this->client->post(self::LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/conditional-cancellation/approve
     *
     * Метод позволяет согласовать заявку на отмену в статусе ON_APPROVAL.
     * Метод применим для rFBS-заказов. Заказ будет отменён, а деньги вернутся покупателю.
     *
     * @param int $cancellationId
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
    public function conditionalCancellationApprove(
        int $cancellationId,
    ): array {
        $body = [
            'cancellation_id' => $cancellationId,
        ];

        return $this->client->post(self::APPROVE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/conditional-cancellation/reject
     *
     * Метод позволяет отклонить заявку на отмену в статусе ON_APPROVAL. Метод применим для rFBS-заказов.
     * Объясните своё решение в параметре comment.
     * Заказ останется в том же статусе, и его нужно будет доставить покупателю.
     *
     * @param int    $cancellationId
     * @param string $comment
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
    public function conditionalCancellationReject(
        int $cancellationId,
        string $comment
    ): array {
        $body = [
            'cancellation_id' => $cancellationId,
            'comment' => $comment,
        ];

        return $this->client->post(self::REJECT, $body);
    }
}
