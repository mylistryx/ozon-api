<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\ActionProductData;
use mylistryx\OzonApi\DTO\ActivateHotSaleProductData;
use mylistryx\OzonApi\DTO\ApproveDiscountsTasksData;
use mylistryx\OzonApi\DTO\DeclineDiscountsTasksData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class Actions extends AbstractCategory
{
    /**
     * Список акций
     */
    private const ACTIONS = '/v1/actions';

    /**
     * Список доступных для акции товаров
     */
    private const ACTIONS_CANDIDATES = '/v1/actions/candidates';

    /**
     * Список участвующих в акции товаров
     */
    private const ACTIONS_PRODUCTS = '/v1/actions/products';

    /**
     * Добавить товар в акцию
     */
    private const ACTIONS_PRODUCTS_ACTIVATE = '/v1/actions/products/activate';

    /**
     * Удалить товары из акции
     */
    private const ACTIONS_PRODUCTS_DEACTIVATE = '/v1/actions/products/deactivate';

    /**
     * Список доступных акций Hot Sale
     */
    private const HOT_SALES_LIST = '/v1/actions/hotsales/list';

    /**
     * Список товаров, которые участвуют в акции Hot Sale
     */
    private const HOT_SALES_PRODUCTS = '/v1/actions/hotsales/products';

    /**
     * Добавить товары в акцию Hot Sale
     */
    private const HOT_SALES_ACTIVATE = '/v1/actions/hotsales/activate';

    /**
     * Удалить товары из акции Hot Sale
     */
    private const HOT_SALES_DEACTIVATE = '/v1/actions/hotsales/deactivate';

    /**
     * Список заявок на скидку
     */
    private const DISCOUNTS_TASK_LIST = '/v1/actions/discounts-task/list';

    /**
     * Согласовать заявку на скидку
     */
    private const APPROVE_DISCOUNTS_TASK = '/v1/actions/discounts-task/approve';

    /**
     * Отклонить заявку на скидку
     */
    private const DECLINE_DISCOUNTS_TASK = '/v1/actions/discounts-task/decline';

    /**
     * GET https://api-seller.ozon.ru/v1/actions
     *
     * Метод для получения списка акций, в которых можно участвовать.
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
    public function getActions(): array
    {
        return $this->client->get(self::ACTIONS);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/actions/candidates
     *
     * Список доступных для акции товаров
     *
     * @param int $actionId
     * @param int $limit
     * @param int $offset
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
    public function getActionCandidates(int $actionId, int $limit = 1000, int $offset = 0): array
    {
        $body = [
            'action_id' => $actionId,
            'limit' => $limit,
            'offset' => $offset,
        ];

        return $this->client->post(self::ACTIONS_CANDIDATES, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/actions/products
     *
     * Список участвующих в акции товаров
     *
     * @param int $actionId
     * @param int $limit
     * @param int $offset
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
    public function getActionProducts(int $actionId, int $limit = 1000, int $offset = 0): array
    {
        $body = [
            'action_id' => $actionId,
            'limit' => $limit,
            'offset' => $offset,
        ];

        return $this->client->post(self::ACTIONS_PRODUCTS, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/actions/products/activate
     *
     * Метод для добавления товаров в доступную акцию.
     *
     * @param int                         $actionId
     * @param array | ActionProductData[] $productsData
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
    public function getActionProductsActivate(int $actionId, array $productsData): array
    {
        $products = [];

        foreach ($productsData as $productData) {
            if (!$productData instanceof ActionProductData) {
                throw new BadRequestException(
                    'Для добавления продуктов озон в акцию необходимо передавать массив объектов \mylistryx\OzonApi\DTO\ActionProductData',
                    400
                );
            }

            $products[] = $productData->toArray();
        }

        $body = [
            'action_id' => $actionId,
            'products' => $products,
        ];

        return $this->client->post(self::ACTIONS_PRODUCTS_ACTIVATE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/actions/products/deactivate
     *
     * Метод для удаления товаров из акции.
     *
     * @param int   $actionId
     * @param array $productsIds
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
    public function getActionProductsDeactivate(int $actionId, array $productsIds): array
    {
        $body = [
            'action_id' => $actionId,
            'product_ids' => $productsIds,
        ];

        return $this->client->post(self::ACTIONS_PRODUCTS_DEACTIVATE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/actions/hotsales/list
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
    public function hotSalesList(): array
    {
        return $this->client->post(self::HOT_SALES_LIST);
    }

    /**
     * Список товаров, которые участвуют в акции Hot Sale
     *
     * POST https://api-seller.ozon.ru/v1/actions/hotsales/products
     *
     * Метод для получения списка товаров, которые могут участвовать или уже участвуют в акции Hot Sale.
     *
     * @param int $hotSaleId
     * @param int $limit
     * @param int $offset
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
    public function hotSaleProducts(int $hotSaleId, int $limit = 100, int $offset = 0): array
    {
        $body = [
            'hotsale_id' => $hotSaleId,
            'limit' => $limit,
            'offset' => $offset
        ];

        return $this->client->post(self::HOT_SALES_PRODUCTS, $body);
    }

    /**
     * Добавить товары в акцию Hot Sale
     *
     * POST https://api-seller.ozon.ru/v1/actions/hotsales/activate
     *
     * @param int                          $hotSaleId
     * @param ActivateHotSaleProductData[] $products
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
    public function activateHotSale(int $hotSaleId, array $products): array
    {
        $productsArray = [];

        foreach ($products as $product) {
            if (($product instanceof ActivateHotSaleProductData) === false) {
                throw new BadRequestException(
                    'Для активации акции необходимо передавать массив объектов ' . ActivateHotSaleProductData::class,
                    400
                );
            }

            $productsArray[] = $product->toArray();
        }

        $body = [
            'hotsale_id' => $hotSaleId,
            'products' => $productsArray,
        ];

        return $this->client->post(self::HOT_SALES_ACTIVATE, $body);
    }

    /**
     * Удалить товары из акции Hot Sale
     *
     * POST https://api-seller.ozon.ru/v1/actions/hotsales/deactivate
     *
     * @param int $hotSaleId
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
    public function deactivateHotSale(int $hotSaleId, array $productIds): array
    {
        $body = [
            'hotsale_id' => $hotSaleId,
            'product_ids' => $productIds,
        ];

        return $this->client->post(self::HOT_SALES_DEACTIVATE, $body);
    }

    /**
     * Список заявок на скидку
     *
     * POST https://api-seller.ozon.ru/v1/actions/discounts-task/list
     *
     * Метод для получения списка товаров, которые покупатели хотят купить со скидкой.
     *
     * @param string $status
     * @param int $limit
     * @param int $page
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
    public function discountsTaskList(string $status = 'UNKNOWN', int $limit = 1000, int $page = 0): array
    {
        $body = [
            'status' => $status,
            'page' => $page,
            'limit' => $limit,
        ];

        return $this->client->post(self::DISCOUNTS_TASK_LIST, $body);
    }

    /**
     * Согласовать заявку на скидку
     *
     * POST https://api-seller.ozon.ru/v1/actions/discounts-task/approve
     *
     * Вы можете согласовывать заявки в статусах: NEW — новые, SEEN — просмотренные.
     *
     * @param ApproveDiscountsTasksData[] $tasks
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
    public function approveDiscountsTask(array $tasks): array
    {
        $taskData = [];

        foreach ($tasks as $task) {
            if (($task instanceof ApproveDiscountsTasksData) === false) {
                throw new BadRequestException(
                    'Для согласования необходимо передавать массив объектов ' . ApproveDiscountsTasksData::class,
                    400
                );
            }

            $taskData[] = $task->toArray();
        }

        $body = [
            'tasks' => $taskData,
        ];

        return $this->client->post(self::APPROVE_DISCOUNTS_TASK, $body);
    }

    /**
     * Отклонить заявку на скидку
     *
     * https://api-seller.ozon.ru/v1/actions/discounts-task/decline
     *
     * Вы можете отклонить заявки в статусах: NEW — новые, SEEN — просмотренные.
     *
     * @param DeclineDiscountsTasksData[] $tasks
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
    public function declineDiscountsTask(array $tasks): array
    {
        $taskData = [];

        foreach ($tasks as $task) {
            if (($task instanceof DeclineDiscountsTasksData) === false) {
                throw new BadRequestException(
                    'Для отмены необходимо передавать массив объектов ' . DeclineDiscountsTasksData::class,
                    400
                );
            }

            $taskData[] = $task->toArray();
        }

        $body = [
            'tasks' => $taskData,
        ];

        return $this->client->post(self::DECLINE_DISCOUNTS_TASK, $body);
    }
}
