<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class ChatsWithBuyers extends AbstractCategory
{
    /**
     * Список чатов V2
     */
    private const CHAT_LIST_V2 = '/v2/chat/list';

    /**
     * Список чатов V1
     */
    private const CHAT_LIST_V1 = '/v1/chat/list';

    /**
     * Отправить сообщение
     */
    private const SEND_MESSAGE = '/v1/chat/send/message';

    /**
     * Отправить файл
     */
    private const SEND_FILE = '/v1/chat/send/file';

    /**
     * История чата V2
     */
    private const CHAT_HISTORY_V2 = '/v2/chat/history';

    /**
     * История чата V1
     */
    private const CHAT_HISTORY_V1 = '/v1/chat/history';

    /**
     * Обновить чат
     */
    private const CHAT_UPDATE = '/v1/chat/updates';

    /**
     * Создать новый чат
     */
    private const START_CHAT = '/v1/chat/start';

    /**
     * Отметить сообщения как прочитанные
     */
    private const CHAT_READ = '/v2/chat/read';

    /**
     * POST https://api-seller.ozon.ru/v2/chat/list
     *
     * Возвращает информацию о чатах по указанным фильтрам.
     *
     * @param string $chatStatus
     * @param bool   $unreadOnly
     * @param int    $limit
     * @param int    $offset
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
    public function getChatList(
        string $chatStatus,
        bool $unreadOnly = true,
        int $limit = 1000,
        int $offset = 0
    ): array {
        $body = [
            'filter' => [
                'chat_status' => $chatStatus,
                'unread_only' => $unreadOnly,
            ],
            'offset' => $offset,
            'limit' => $limit,
        ];

        return $this->client->post(self::CHAT_LIST_V2, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/chat/list
     *
     * Возвращает информацию о чатах по указанным фильтрам.
     *
     * @param array $chatIdList
     * @param bool  $firstUnreadMessageId
     * @param bool  $unreadCount
     * @param int   $pageSize
     * @param int   $page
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
    public function getChatListV1(
        array $chatIdList,
        bool $firstUnreadMessageId = true,
        bool $unreadCount = true,
        int $pageSize = 1000,
        int $page = 1
    ): array {
        $body = [
            'chat_id_list' => $chatIdList,
            'with' =>[
                'first_unread_message_id' => $firstUnreadMessageId,
                'unread_count' => $unreadCount,
            ],
            'page' => $page,
            'page_size' => $pageSize,
        ];

        return $this->client->post(self::CHAT_LIST_V1, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/chat/send/message
     *
     * Отправляет сообщение в существующий чат по его идентификатору.
     *
     * @param string $chatId
     * @param string $text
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
    public function sendMessageInChat(string $chatId, string $text): array
    {
        $body = [
            'chat_id' => $chatId,
            'text' => $text,
        ];

        return $this->client->post(self::SEND_MESSAGE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/chat/send/file
     *
     * Отправляет файл в существующий чат по его идентификатору.
     *
     * @param string $chatId
     * @param string $base64Content
     * @param string $name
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
    public function sendFileInChat(string $chatId, string $base64Content, string $name): array
    {
        $body = [
            'base64_content' => $base64Content,
            'chat_id' => $chatId,
            'name' => $name,
        ];

        return $this->client->post(self::SEND_FILE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/chat/history
     *
     * История чата
     *
     * @param string $chatId
     * @param string $direction
     * @param int    $fromMessageId
     * @param int    $limit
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
    public function chatHistory(
        string $chatId,
        string $direction,
        int $fromMessageId,
        int $limit = 1000
    ): array{
        $body = [
            'chat_id' => $chatId,
            'direction' => $direction,
            'from_message_id' => $fromMessageId,
            'limit' => $limit,
        ];

        return $this->client->post(self::CHAT_HISTORY_V2, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/chat/history
     *
     * История чата
     *
     * @param string $chatId
     * @param int    $fromMessageId
     * @param int    $limit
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
    public function chatHistoryV1(
        string $chatId,
        int $fromMessageId,
        int $limit = 1000
    ): array{
        $body = [
            'chat_id' => $chatId,
            'from_message_id' => $fromMessageId,
            'limit' => $limit,
        ];

        return $this->client->post(self::CHAT_HISTORY_V1, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/chat/updates
     *
     * Обновить чат
     *
     * @param string $chatId
     * @param int    $fromMessageId
     * @param int    $limit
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
    public function updateChat(
        string $chatId,
        int $fromMessageId,
        int $limit = 1000
    ): array{
        $body = [
            'chat_id' => $chatId,
            'from_message_id' => $fromMessageId,
            'limit' => $limit,
        ];

        return $this->client->post(self::CHAT_UPDATE, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v1/chat/start
     *
     * Создать новый чат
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
    public function createChat(string $postingNumber): array
    {
        $body = [
            'posting_number' => $postingNumber,
        ];

        return $this->client->post(self::START_CHAT, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/chat/read
     *
     * Обновить чат
     *
     * @param string $chatId
     * @param int    $fromMessageId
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
    public function readChat(
        string $chatId,
        int $fromMessageId
    ): array{
        $body = [
            'chat_id' => $chatId,
            'from_message_id' => $fromMessageId,
        ];

        return $this->client->post(self::CHAT_READ, $body);
    }
}
