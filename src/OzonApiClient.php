<?php

namespace mylistryx\OzonApi;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class OzonApiClient
{
    /**
     * Неверный параметр
     */
    private const BAD_REQUEST = 400;

    /**
     * Доступ запрещен
     */
    private const FORBIDDEN = 403;

    /**
     * Ответ не найден
     */
    private const NOT_FOUND = 404;

    /**
     * Конфликт запроса
     */
    private const CONFLICT = 409;

    /**
     * Внутренняя ошибка сервера
     */
    private const INTERNAL_SERVER = 500;

    /**
     * @param string $clientId
     * @param string $apiKey
     * @param string $host
     */
    public function __construct(
        private string $clientId,
        private string $apiKey,
        private string $host,
    ) {

    }

    /**
     * @param string $url
     * @param array  $query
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
    public function get(string $url, array $query = []): array
    {
        $response = $this->getClient()->get($url, ['query' => $query]);

        return $this->getResponse($response);
    }

    /**
     * @param string       $url
     * @param array | null $body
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
    public function post(string $url, ?array $body = null): array
    {
        $response = $this->getClient()->post($url, ['json' => $body]);

        return $this->getResponse($response);
    }

    /**
     * @param string $filePath
     *
     * @return string
     *
     * @throws GuzzleException
     */
    public function getFileContent(string $filePath): string
    {
        return $this->getClient(false)->get($filePath)->getBody()->getContents();
    }

    /**
     * @param bool $isJson
     *
     * @return Client
     */
    public function getClient(bool $isJson = true): Client
    {
        $headers = [
            'Client-Id' => $this->clientId,
            'Api-Key' => $this->apiKey,
        ];

        if ($isJson) {
            $headers['Accept'] = 'application/json';
            $headers['Content-Type'] = 'application/json';
        }

        return new Client([
            'base_uri' => $this->host,
            'http_errors' => false,
            'headers' => $headers,
            'verify' => false
        ]);
    }

    /**
     * @param ResponseInterface $response
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws NotFoundException
     * @throws InternalServerException
     */
    private function getResponse(ResponseInterface $response): array
    {
        $content = json_decode((string)$response->getBody()?->getContents(), true);

        $responseCode = $response->getStatusCode();

        return match ($responseCode) {
            self::BAD_REQUEST => throw new BadRequestException($content['message'], $content['code']),
            self::FORBIDDEN => throw new ForbiddenException($content['message'], $content['code']),
            self::NOT_FOUND => throw new NotFoundException($content['message'], $content['code']),
            self::CONFLICT => throw new ConflictException($content['message'], $content['code']),
            self::INTERNAL_SERVER => throw new InternalServerException($content['message'], $content['code']),
            default => $content ?? [],
        };
    }
}
