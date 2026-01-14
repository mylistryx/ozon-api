<?php

namespace mylistryx\OzonApi\Category;

use DateTimeImmutable;
use DateTimeZone;
use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\DTO\OzonCancelItemsData;
use mylistryx\OzonApi\DTO\ProductChangeItemData;
use mylistryx\OzonApi\DTO\TimeslotData;
use mylistryx\OzonApi\DTO\TrackingNumberData;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class SchemaFBSAndrFBS extends AbstractCategory
{
    /**
     * Список необработанных отправлений (версия 3)
     */
    private const FBS_UNFULFILLED_LIST = '/v3/posting/fbs/unfulfilled/list';

    /**
     * Список отправлений (версия 3)
     */
    private const FBS_LIST = '/v3/posting/fbs/list';

    /**
     * Получить информацию об отправлении по идентификатору
     */
    private const FBS_GET = '/v3/posting/fbs/get';

    /**
     * Получить информацию об отправлении по штрихкоду
     */
    private const FBS_GET_BY_BARCODE = '/v2/posting/fbs/get-by-barcode';

    /**
     * Штрихкод для отгрузки отправления
     */
    private const FBS_ACT_GET_BARCODE = '/v2/posting/fbs/act/get-barcode';

    /**
     * Значение штрихкода для отгрузки отправления
     */
    private const FBS_ACT_GET_BARCODE_TEXT = '/v2/posting/fbs/act/get-barcode/text';

    /**
     * Список доступных стран-изготовителей
     */
    private const FBS_PRODUCT_COUNTRY_LIST = '/v2/posting/fbs/product/country/list';

    /**
     * Добавить информацию о стране-изготовителе товара
     */
    private const FBS_PRODUCT_COUNTRY_SET = '/v2/posting/fbs/product/country/set';

    /**
     * Указать количество коробок для многокоробочных отправлений
     */
    private const FBS_MULTIBOX_QTY_SET = '/v3/posting/multiboxqty/set';

    /**
     * Получить ограничения пункта приёма
     */
    private const FBS_RESTRICTIONS = '/v1/posting/fbs/restrictions';

    /**
     * Частичная сборка отправления
     */
    private const FBS_SHIP_PACKAGE = '/v3/posting/fbs/ship/package';

    /**
     * Создать акт и накладную
     */
    private const FBS_ACT_CREATE = '/v2/posting/fbs/act/create';

    /**
     * Статус акта и накладной
     */
    private const FBS_ACT_CHECK_STATUS = '/v2/posting/fbs/act/check-status';

    /**
     * Список доступных перевозок
     */
    private const CARRIAGE_AVAILABLE_LIST = '/v1/posting/carriage-available/list';

    /**
     * Получить акт и накладную
     */
    private const FBS_ACT_GET_PDF = '/v2/posting/fbs/act/get-pdf';

    /**
     * Статус формирования накладной
     */
    private const FBS_DIGITAL_ACT_CHECK_STATUS = '/v2/posting/fbs/digital/act/check-status';

    /**
     * Получить лист отгрузки по перевозке
     */
    private const FBS_DIGITAL_ACT_GET_PDF = '/v2/posting/fbs/digital/act/get-pdf';

    /**
     * Напечатать этикетку
     */
    private const FBS_PACKAGE_LABEL = '/v2/posting/fbs/package-label';

    /**
     * Создать задание на выгрузку этикеток
     */
    private const FBS_PACKAGE_LABEL_CREATE = '/v1/posting/fbs/package-label/create';

    /**
     * Получить файл с этикетками
     */
    private const FBS_PACKAGE_LABEL_GET = '/v1/posting/fbs/package-label/get';

    /**
     * Этикетки для грузового места
     */
    private const FBS_ACT_GET_CONTAINER_LABELS = '/v2/posting/fbs/act/get-container-labels';

    /**
     * Открыть спор по отправлению
     */
    private const FBS_ARBITRATION = '/v2/posting/fbs/arbitration';

    /**
     * Передать отправление к отгрузке
     */
    private const FBS_AWAITING_DELIVERY = '/v2/posting/fbs/awaiting-delivery';

    /**
     * Причины отмены отправления
     */
    private const FBS_CANCEL_REASON = '/v1/posting/fbs/cancel-reason';

    /**
     * Причины отмены отправлений
     */
    private const FBS_CANCEL_REASON_LIST = '/v2/posting/fbs/cancel-reason/list';

    /**
     * Отменить отправление
     */
    private const FBS_CANCEL = '/v2/posting/fbs/cancel';

    /**
     * Добавить вес для весовых товаров в отправлении
     */
    private const FBS_PRODUCT_CHANGE = '/v2/posting/fbs/product/change';

    /**
     * Отменить отправку некоторых товаров в отправлении
     */
    private const FBS_PRODUCT_CANCEL = '/v2/posting/fbs/product/cancel';

    /**
     * Список перевозок
     */
    private const FBS_ACT_LIST = '/v2/posting/fbs/act/list';

    /**
     * Подписать документы по отгрузке
     */
    private const FBS_DIGITAL_ACT_DOCUMENT_SIGN = '/v2/posting/fbs/digital/act/document-sign';

    /**
     * Список отправлений в акте
     */
    private const FBS_ACT_GET_POSTINGS = '/v2/posting/fbs/act/get-postings';

    /**
     * Изменить статус на «Доставляется»
     */
    private const FBS_POSTING_DELIVERING = '/v2/fbs/posting/delivering';

    /**
     * Добавить трек-номера
     */
    private const FBS_POSTING_TRACKING_NUMBER_SET = '/v2/fbs/posting/tracking-number/set';

    /**
     * Изменить статус на «Последняя миля»
     */
    private const FBS_POSTING_LAST_MILE = '/v2/fbs/posting/last-mile';

    /**
     * Изменить статус на «Доставлено»
     */
    private const FBS_POSTING_DELIVERED = '/v2/fbs/posting/delivered';

    /**
     * Изменить статус на «Отправлено продавцом»
     */
    private const FBS_POSTING_SEND_BY_SELLER = '/v2/fbs/posting/sent-by-seller';

    /**
     * Доступные даты для переноса доставки
     */
    private const FBS_POSTING_TIMESLOT_CHANGE_RESTRICTIONS = '/v1/posting/fbs/timeslot/change-restrictions';

    /**
     * Перенести дату доставки
     */
    private const FBS_POSTING_TIMESLOT_SET = '/v1/posting/fbs/timeslot/set';

    /**
     * Таможенные декларации ETGB
     */
    private const FBS_POSTING_GLOBAL_ETGB = '/v1/posting/global/etgb';

    /**
     * POST https://api-seller.ozon.ru/v3/posting/fbs/unfulfilled/list
     * 
     * Возвращает список необработанных отправлений cо статусами:
     * - awaiting_packaging — готов к сборке,
     * - not_accepted — не принято,
     * - awaiting_deliver — готов к отгрузке.
     *
     * @param string            $status
     * @param string            $dir
     * @param DateTimeImmutable $cutoffFrom
     * @param DateTimeImmutable $cutoffTo
     * @param array             $warehouseId
     * @param array             $providerId
     * @param array             $deliveryMethodId
     * @param bool              $translit
     * @param bool              $analyticsData
     * @param bool              $financialData
     * @param bool              $barcodes
     * @param int               $limit
     * @param int               $offset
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
    public function fbsUnfulfilledList(
        string $status,
        string $dir,
        DateTimeImmutable $cutoffFrom,
        DateTimeImmutable $cutoffTo,
        array $warehouseId = [],
        array $providerId = [],
        array $deliveryMethodId = [],
        bool $translit = true,
        bool $analyticsData = true,
        bool $financialData = true,
        bool $barcodes = true,
        int $limit = 1000,
        int $offset = 0
    ): array {
        $body = [
            'filter' => [
                'cutoff_from' => $cutoffFrom->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
                'cutoff_to' => $cutoffTo->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
                'delivery_method_id' => $deliveryMethodId,
                'provider_id' => $providerId,
                'status' => $status,
                'warehouse_id' => $warehouseId,
            ],
            'with' => [
                'analytics_data' => $analyticsData,
                'financial_data' => $financialData,
                'barcodes' => $barcodes,
                'translit' => $translit,
            ],
            'offset' => $offset,
            'limit' => $limit,
            'dir' => $dir,
        ];

        return $this->client->post(self::FBS_UNFULFILLED_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v3/posting/fbs/list
     *
     * Возвращает список отправлений за указанный период времени.
     * Дополнительно можно отфильтровать отправления по их статусу.
     * - has_next = true в ответе может значить, что вернули не весь массив отправлений.
     * - Чтобы получить информацию об остальных отправлениях, сделайте новый запрос с другим значением offset.
     *
     * @param string            $status
     * @param string            $dir
     * @param DateTimeImmutable $since
     * @param DateTimeImmutable $to
     * @param bool              $translit
     * @param bool              $analyticsData
     * @param bool              $financialData
     * @param int               $limit
     * @param int               $offset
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
    public function fbsList(
        string $status,
        string $dir,
        DateTimeImmutable $since,
        DateTimeImmutable $to,
        bool $translit = true,
        bool $analyticsData = true,
        bool $financialData = true,
        int $limit = 1000,
        int $offset = 0
    ): array {
        $body = [
            'filter' => [
                'since' => $since->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
                'to' => $to->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
                'status' => $status,
            ],
            'with' => [
                'analytics_data' => $analyticsData,
                'financial_data' => $financialData,
            ],
            'offset' => $offset,
            'limit' => $limit,
            'translit' => $translit,
            'dir' => $dir,
        ];

        return $this->client->post(self::FBS_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v3/posting/fbs/get
     *
     * Получить информацию об отправлении по идентификатору
     *
     * @param string $postingNumber
     * @param bool   $translit
     * @param bool   $analyticsData
     * @param bool   $financialData
     * @param bool   $barcodes
     * @param bool   $productExemplars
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
    public function fbsGet(
        string $postingNumber,
        bool $translit = true,
        bool $analyticsData = true,
        bool $financialData = true,
        bool $barcodes = true,
        bool $productExemplars = true
    ): array {
        $body = [
            'posting_number' => $postingNumber,
            'with' => [
                'analytics_data' => $analyticsData,
                'financial_data' => $financialData,
                'product_exemplars' => $productExemplars,
                'barcodes' => $barcodes,
                'translit' => $translit,
            ],
        ];

        return $this->client->post(self::FBS_GET, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/get-by-barcode
     *
     * Получить информацию об отправлении по штрихкоду
     *
     * @param string $barcode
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
    public function fbsGetByBarcode(
        string $barcode
    ): array {
        $body = [
            'barcode' => $barcode,
        ];

        return $this->client->post(self::FBS_GET_BY_BARCODE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/product/country/list
     *
     * Метод для получения списка доступных стран-изготовителей и их ISO кодов.
     *
     * @param string $nameSearch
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
    public function fbsCountryList(
        string $nameSearch
    ): array {
        $body = [
            'name_search' => $nameSearch,
        ];

        return $this->client->post(self::FBS_PRODUCT_COUNTRY_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/product/country/set
     *
     * Метод для добавления на продукт атрибута «Страна-изготовитель», если он не был указан.
     *
     * @param string $countryIsoCode
     * @param string $postingNumber
     * @param int    $productId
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
    public function fbsCountrySet(
        string $countryIsoCode,
        string $postingNumber,
        int $productId,
    ): array {
        $body = [
            'country_iso_code' => $countryIsoCode,
            'posting_number' => $postingNumber,
            'product_id' => $productId,
        ];

        return $this->client->post(self::FBS_PRODUCT_COUNTRY_SET, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/posting/fbs/restrictions
     *
     * Метод для получения габаритных, весовых и прочих ограничений пункта приёма по номеру отправления.
     * - Метод применим только для работы по схеме FBS.
     *
     * @param string $postingNumber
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
    public function fbsRestrictions(
        string $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_RESTRICTIONS, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v3/posting/fbs/ship/package
     *
     * Если в запросе передать часть продуктов из отправления,
     * то в результате обработки запроса первичное отправление разделится на две части.
     * В первичном несобранном отправлении останется часть продуктов, которую не передали в запросе.
     * - Статус изначального отправления изменится только после изменения статуса отправлений, на которые он разделился.
     *
     * @param array  $products
     * @param string $postingNumber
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
    public function fbsShipPackage(
        array $products,
        string $postingNumber
    ): array {
        $body = [
            'products' => $products,
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_SHIP_PACKAGE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/act/create
     *
     * Запускает формирование передаточных документов: акта приёма-передачи и транспортной накладной.
     * - Чтобы сформировать и получить передаточные документы, переведите отправление в статус awaiting_deliver.
     *
     * @param int               $containersCount
     * @param int               $deliveryMethodId
     * @param DateTimeImmutable $departureDate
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
    public function fbsActCreate(
        int $containersCount,
        int $deliveryMethodId,
        DateTimeImmutable $departureDate
    ): array {
        $body = [
            'containers_count' => $containersCount,
            'delivery_method_id' => $deliveryMethodId,
            'departure_date' => $departureDate->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
        ];

        return $this->client->post(self::FBS_ACT_CREATE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/act/check-status
     *
     * Если вы не подключены к электронному документообороту (ЭДО),
     * в ответе вернётся статус формирования акта приёма-передачи и транспортной накладной.
     * - Если вы подключены к ЭДО, в ответе вернётся только статус формирования транспортной накладной.
     *
     * @param int $id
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
    public function fbsActCheck(
        int $id,
    ): array {
        $body = [
            'id' => $id,
        ];

        return $this->client->post(self::FBS_ACT_CHECK_STATUS, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/posting/carriage-available/list
     *
     * Метод для получения перевозок, для которых нужно распечатать акт приёма-передачи и транспортную накладную.
     *
     * @param int               $deliveryMethodId
     * @param DateTimeImmutable $departureDate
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
    public function carriageAvailableList(
        int $deliveryMethodId,
        DateTimeImmutable $departureDate
    ): array {
        $body = [
            'delivery_method_id' => $deliveryMethodId,
            'departure_date' => $departureDate->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
        ];

        return $this->client->post(self::CARRIAGE_AVAILABLE_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/act/get-pdf
     *
     * Получить сформированные передаточные документы в формате PDF: акт приёма-передачи и транспортную накладную.
     * - Если вы не подключены к электронному документообороту (ЭДО),
     * в ответе вернутся акт приёма-передачи и транспортная накладная.
     * - Если вы подключены к ЭДО, в ответе вернётся только транспортная накладная.
     *
     * @param int $id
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
    public function fbsActGetPdf(
        int $id,
    ): array {
        $body = [
            'id' => $id,
        ];

        return $this->client->post(self::FBS_ACT_GET_PDF, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/package-label
     *
     * Генерирует PDF-файл с этикетками для указанных отправлений.
     * В одном запросе можно передать не больше 20 идентификаторов.
     * Если хотя бы для одного отправления возникнет ошибка,
     * этикетки не будут подготовлены для всех отправлений в запросе.
     * - Рекомендуем запрашивать этикетки через 45–60 секунд после сборки заказа.
     * - Ошибка The next postings aren't ready означает, что этикетки ещё не готовы, повторите запрос позднее.
     *
     * @param array $postingNumber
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
    public function fbsPackageLabel(
        array $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_PACKAGE_LABEL, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/act/get-container-labels
     *
     * Метод создает этикетки для грузового места.
     *
     * @param int $id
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
    public function fbsGetContainerLabels(
        int $id,
    ): array {
        $body = [
            'id' => $id,
        ];

        return $this->client->post(self::FBS_ACT_GET_CONTAINER_LABELS, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/arbitration
     *
     * Если отправление передано в доставку, но не просканировано в сортировочном центре, можно открыть спор.
     * Открытый спор переведёт отправление в статус arbitration.
     *
     * @param array $postingNumber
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
    public function fbsArbitration(
        array $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_ARBITRATION, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/awaiting-delivery
     *
     * Передает спорные заказы к отгрузке. Статус отправления изменится на awaiting_deliver.
     *
     * @param array $postingNumber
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
    public function fbsAwaitingDelivery(
        array $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_AWAITING_DELIVERY, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/cancel-reason/list
     *
     * Причины отмены отправлений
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
    public function fbsCancelReasonList(): array
    {
        return $this->client->post(self::FBS_CANCEL_REASON_LIST);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/cancel
     * Меняет статус отправления на cancelled.
     * Если вы используете схему rFBS, у вас доступны следующие идентификаторы причин отмены — cancel_reason_id:
     * - 352 — товара нет в наличии;
     * - 400 — остался только бракованный товар;
     * - 401 — отмена из арбитража;
     * - 402 — другая причина;
     * - 665 — покупатель не забрал заказ;
     * - 666 — отсутствует доставка в данный регион;
     * - 667 — заказ утерян службой доставки.
     * Для условно-доставленных заказов доступны только 3 последние причины.
     * Если значение параметра cancel_reason_id — 402, заполните поле cancel_reason_message.
     *
     * @param int    $cancelReasonId
     * @param string $cancelReasonMessage
     * @param string $postingNumber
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
    public function fbsCancel(
        int $cancelReasonId,
        string $cancelReasonMessage,
        string $postingNumber,
    ): array {
        $body = [
            'cancel_reason_id' => $cancelReasonId,
            'cancel_reason_message' => $cancelReasonMessage,
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_CANCEL, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/product/change
     * Добавить вес для весовых товаров в отправлении
     *
     * @param string                          $postingNumber
     * @param array | ProductChangeItemData[] $productsChangeData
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
    public function fbsChange(string $postingNumber, array $productsChangeData): array
    {
        $changes = [];

        foreach ($productsChangeData as $productChangeData) {
            if (!$productChangeData instanceof ProductChangeItemData) {
                throw new BadRequestException(
                    'Для добавления веса продуктов озон необходимо передавать массив объектов \mylistryx\OzonApi\DTO\ProductChangeItemData',
                    400
                );
            }

            $changes[] = $productChangeData->toArray();
        }

        $body = [
            'items' => $changes,
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_PRODUCT_CHANGE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/product/cancel
     *
     * Используйте метод, если вы не можете отправить часть продуктов из отправления.
     * Идентификаторы причин отмены cancel_reason_id при работе по схеме rFBS:
     * - 352 — товара нет в наличии;
     * - 400 — остался только бракованный товар;
     * - 401 — отмена из арбитража;
     * - 402 — другая причина;
     * - 665 — покупатель не забрал заказ;
     * - 666 — нет доставки в этот регион;
     * - 667 — заказ утерян службой доставки.
     *
     * @param int                           $cancelReasonId
     * @param string                        $cancelReasonMessage
     * @param string                        $postingNumber
     * @param array | OzonCancelItemsData[] $items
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
    public function fbsProductCancel(
        int $cancelReasonId,
        string $cancelReasonMessage,
        string $postingNumber,
        array $items
    ): array
    {
        $cancels = [];

        foreach ($items as $item) {
            if (!$item instanceof OzonCancelItemsData) {
                throw new BadRequestException(
                    'Для добавления веса продуктов озон необходимо передавать массив объектов \mylistryx\OzonApi\DTO\OzonCancelItemsData',
                    400
                );
            }

            $cancels[] = $item->toArray();
        }

        $body = [
            'cancel_reason_id' => $cancelReasonId,
            'cancel_reason_message' => $cancelReasonMessage,
            'posting_number' => $postingNumber,
            'items' => $cancels,
        ];

        return $this->client->post(self::FBS_PRODUCT_CANCEL, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/posting/fbs/act/list
     *
     * Метод для получения перевозок, для которых нужно распечатать акт приёма-передачи и транспортную накладную.
     *
     * @param DateTimeImmutable $dateFrom
     * @param DateTimeImmutable $dateTo
     * @param array             $status
     * @param string            $integrationType
     * @param int               $limit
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
    public function fbsActList(
        DateTimeImmutable $dateFrom,
        DateTimeImmutable $dateTo,
        array $status,
        string $integrationType = 'ozon',
        int $limit = 1000,
    ): array {
        $body = [
            'filters' => [
                'date_from' => $dateFrom->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
                'date_to' => $dateTo->setTimezone(new DateTimeZone('utc'))->format(DATE_ATOM),
                'integration_type' => $integrationType,
                'status' => $status,
            ],
            'limit' => $limit
        ];

        return $this->client->post(self::FBS_ACT_LIST, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/fbs/posting/delivering
     *
     * Перевести отправление в статус «Доставляется», если используется сторонняя служба доставки.
     *
     * @param array $postingNumber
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
    public function fbsPostingDelivering(
        array $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_POSTING_DELIVERING, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/fbs/posting/tracking-number/set
     *
     * Добавить трек-номера к отправлениям.
     *
     * @param array | TrackingNumberData[] $trackingNumbers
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
    public function fbsSetTrackingNumbers(
        array $trackingNumbers,
    ): array {
        $trackings = [];

        foreach ($trackingNumbers as $trackingNumber) {
            if (!$trackingNumber instanceof TrackingNumberData) {
                throw new BadRequestException(
                    'Для добавления веса продуктов озон необходимо передавать массив объектов \mylistryx\OzonApi\DTO\TrackingNumberData',
                    400
                );
            }

            $trackings[] = $trackingNumber->toArray();
        }
        $body = [
            'tracking_numbers' => $trackings,
        ];

        return $this->client->post(self::FBS_POSTING_TRACKING_NUMBER_SET, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/fbs/posting/last-mile
     *
     * Перевести отправление в статус «Последняя миля», если используется сторонняя служба доставки.
     *
     * @param array $postingNumber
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
    public function fbsPostingLastMile(
        array $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_POSTING_LAST_MILE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/fbs/posting/delivered
     *
     * Перевести отправление в статус «Доставлено», если используется сторонняя служба доставки.
     *
     * @param array $postingNumber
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
    public function fbsDelivered(
        array $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_POSTING_DELIVERED, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/fbs/posting/sent-by-seller
     *
     * Перевести отправление в статус «Отправлено продавцом».
     * Статус доступен только продавцам с первой милей, продающим из-за рубежа.
     *
     * @param array $postingNumber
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
    public function fbsSentBySeller(
        array $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_POSTING_SEND_BY_SELLER, $body);
    }

    /**
     * Штрихкод для отгрузки отправления
     *
     * POST https://api-seller.ozon.ru/v2/posting/fbs/act/get-barcode
     *
     * Метод для получения штрихкода, который нужно показать в пункте выдачи или сортировочном центре при отгрузке отправления.
     *
     * @param string $id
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
    public function fbsActGetBarcode(
        string $id,
    ): array {
        $body = [
            'id' => $id,
        ];

        return $this->client->post(self::FBS_ACT_GET_BARCODE, $body);
    }

    /**
     * Значение штрихкода для отгрузки отправления
     *
     * POST https://api-seller.ozon.ru/v2/posting/fbs/act/get-barcode/text
     *
     *Используйте этот метод, чтобы получить штрихкод из ответа /v2/posting/fbs/act/get-barcode в текстовом виде.
     *
     * @param string $id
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
    public function fbsActGetBarcodeText(
        string $id,
    ): array {
        $body = [
            'id' => $id,
        ];

        return $this->client->post(self::FBS_ACT_GET_BARCODE_TEXT, $body);
    }

    /**
     * Указать количество коробок для многокоробочных отправлений
     *
     * POST https://api-seller.ozon.ru/v3/posting/multiboxqty/set
     *
     * Метод для передачи количества коробок для отправлений, в которых есть многокоробочные товары.
     *
     * Используйте метод при работе по схеме rFBS Агрегатор — c доставкой партнёрами Ozon.
     *
     * @param string $postingNumber
     * @param int $multiBoxQty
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
    public function fbsMultiBoxQtySet(
        string $postingNumber,
        int $multiBoxQty,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
            'multi_box_qty' => $multiBoxQty,
        ];

        return $this->client->post(self::FBS_MULTIBOX_QTY_SET, $body);
    }

    /**
     * Статус формирования накладной
     *
     * POST https://api-seller.ozon.ru/v2/posting/fbs/digital/act/check-status
     *
     * @param int $id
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
    public function fbsDigitalActCheck(
        int $id,
    ): array {
        $body = [
            'id' => $id,
        ];

        return $this->client->post(self::FBS_DIGITAL_ACT_CHECK_STATUS, $body);
    }

    /**
     * Получить лист отгрузки по перевозке
     *
     * POST https://api-seller.ozon.ru/v2/posting/fbs/digital/act/get-pdf
     *
     * Вы можете получить документы, если в ответе метода /v2/posting/fbs/digital/act/check-status был один из статусов:
     *
     * FORMED — перевозка сформирована успешно,
     * CONFIRMED — перевозка подтверждена Ozon,
     * CONFIRMED_WITH_MISMATCH — перевозка принята Ozon с расхождениями.
     *
     * @param int    $id
     * @param string $docType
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
    public function fbsDigitalActGetPdf(
        int $id,
        string $docType,
    ): array {
        $body = [
            'id' => $id,
            'doc_type' => $docType,
        ];

        return $this->client->post(self::FBS_DIGITAL_ACT_GET_PDF, $body);
    }

    /**
     * Создать задание на выгрузку этикеток
     *
     * POST https://api-seller.ozon.ru/v1/posting/fbs/package-label/create
     *
     * Метод для создания задания на асинхронное формирование этикеток.
     *
     * Для получения этикеток, созданных в результате вызова метода, используйте `/v1/posting/fbs/package-label/get`.
     *
     * @param array $postingNumber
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
    public function fbsPackageLabelCreate(
        array $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_PACKAGE_LABEL_CREATE, $body);
    }

    /**
     * Получить файл с этикетками
     *
     * POST https://api-seller.ozon.ru/v1/posting/fbs/package-label/get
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
    public function fbsPackageLabelGet(
        int $taskId,
    ): array {
        $body = [
            'task_id' => $taskId,
        ];

        return $this->client->post(self::FBS_PACKAGE_LABEL_GET, $body);
    }

    /**
     * Причины отмены отправления
     *
     * POST https://api-seller.ozon.ru/v1/posting/fbs/cancel-reason
     *
     * Возвращает список причин отмены для конкретных отправлений.
     *
     * @param array $relatedPostingNumbers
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
    public function fbsCancelReason(
        array $relatedPostingNumbers,
    ): array {
        $body = [
            'related_posting_numbers' => $relatedPostingNumbers,
        ];

        return $this->client->post(self::FBS_CANCEL_REASON, $body);
    }

    /**
     * Подписать документы по отгрузке
     *
     * POST https://api-seller.ozon.ru/v2/posting/fbs/digital/act/document-sign
     *
     * Подписывает документы по отгрузке в системе электронных документов Ozon логистики.
     *
     * @param int    $id
     * @param string $docType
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
    public function fbsDigitalActDocumentSign(
        int $id,
        string $docType,
    ): array {
        $body = [
            'id' => $id,
            'doc_type' => $docType,
        ];

        return $this->client->post(self::FBS_DIGITAL_ACT_DOCUMENT_SIGN, $body);
    }

    /**
     * Список отправлений в акте
     *
     * POST https://api-seller.ozon.ru/v2/posting/fbs/act/get-postings
     *
     * Возвращает список отправлений в акте по его идентификатору.
     *
     * @param int $id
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
    public function fbsActGetPostings(
        int $id,
    ): array {
        $body = [
            'id' => $id,
        ];

        return $this->client->post(self::FBS_ACT_GET_POSTINGS, $body);
    }

    /**
     * Доступные даты для переноса доставки
     *
     * POST https://api-seller.ozon.ru/v1/posting/fbs/timeslot/change-restrictions
     *
     * Метод для получения доступных дат для переноса доставки и количества доступных переносов.
     *
     * @param string $postingNumber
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
    public function fbsPostingTimeslotChangeRestrictions(
        string $postingNumber,
    ): array {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_POSTING_TIMESLOT_CHANGE_RESTRICTIONS, $body);
    }

    /**
     * Перенести дату доставки
     *
     * POST https://api-seller.ozon.ru/v1/posting/fbs/timeslot/set
     *
     * Вы можете изменить дату доставки отправления не больше двух раз.
     *
     * @param TimeslotData $newTimeslot
     * @param string       $postingNumber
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
    public function fbsPostingTimeslotSet(
        TimeslotData $newTimeslot,
        string $postingNumber,
    ): array {
        $body = [
            'new_timeslot' => $newTimeslot->toArray(),
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::FBS_POSTING_TIMESLOT_SET, $body);
    }

    /**
     * Таможенные декларации ETGB
     *
     * POST https://api-seller.ozon.ru/v1/posting/global/etgb
     *
     * Метод для получения таможенных деклараций Elektronik Ticaret Gümrük Beyannamesi (ETGB) для продавцов из Турции.
     *
     * @param TimeslotData $newTimeslot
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
    public function fbsPostingGlobalEtgb(
        TimeslotData $newTimeslot,
    ): array {
        $body = [
            'date' => $newTimeslot->toArray(),
        ];

        return $this->client->post(self::FBS_POSTING_GLOBAL_ETGB, $body);
    }
}
