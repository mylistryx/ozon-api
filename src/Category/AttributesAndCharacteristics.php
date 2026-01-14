<?php

namespace mylistryx\OzonApi\Category;

use GuzzleHttp\Exception\GuzzleException;
use mylistryx\OzonApi\Exception\BadRequestException;
use mylistryx\OzonApi\Exception\ConflictException;
use mylistryx\OzonApi\Exception\ForbiddenException;
use mylistryx\OzonApi\Exception\InternalServerException;
use mylistryx\OzonApi\Exception\NotFoundException;

class AttributesAndCharacteristics extends AbstractCategory
{
    /**
     * Дерево категорий и типов товаров (версия 2)
     */
    private const PRODUCTS_CATEGORY_TREE_V2_URL = '/v1/description-category/tree';

    /**
     * Дерево категории товаров
     */
    private const PRODUCTS_CATEGORY_TREE_URL = '/v2/category/tree';

    /**
     * Список характеристик категории (версия 2)
     */
    private const CATEGORY_CHARACTERISTICS_V2_URL = '/v1/description-category/attribute';
    /**
     * Список характеристик категории
     */
    private const CATEGORY_CHARACTERISTICS_URL = '/v3/category/attribute';

    /**
     * Справочник значений характеристики (версия 2)
     */
    private const CATEGORY_ATTRIBUTE_VALUES_V2_URL = '/v1/description-category/attribute/values';

    /**
     * Справочник значений характеристики
     */
    private const CATEGORY_ATTRIBUTE_VALUES_URL = '/v2/category/attribute/values';

    /**
     * Дерево категорий и типов товаров (версия 2)
     *
     * POST https://api-seller.ozon.ru/v1/description-category/tree
     *
     * Возвращает категории и типы для товаров в виде дерева.
     *
     * Создание товаров доступно только в категориях последнего уровня,
     * сравните именно их с категориями на своей площадке. Категории не создаются по запросу пользователя.
     *
     * `Внимательно выбирайте категорию для товара: для разных категорий применяется разный размер комиссии.`
     *
     * @param string $language [DEFAULT, EN, RU, TR, ZH_HANS]
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws NotFoundException
     * @throws InternalServerException
     */
    public function treeV2(string $language = 'RU'): array
    {
        $body = [
            'language' => strtoupper($language),
        ];

        return $this->client->post(self::PRODUCTS_CATEGORY_TREE_V2_URL, $body);
    }

    /**
     * Дерево категории товаров
     *
     * В будущем метод будет отключён. Переключитесь на /v1/description-category/tree
     *
     * POST https://api-seller.ozon.ru/v2/category/tree
     *
     * Возвращает категории для товаров в виде дерева.
     * - Создание товаров доступно только в категориях последнего уровня,
     * сравните именно эти категории с категориями своей площадки.
     * - Категории не создаются по запросу пользователя.
     * - Выберите корректную категорию для товара, так как для разных категорий применяется разный размер комиссии на продаваемый товар.
     * - Категории в тестовой и рабочей среде отличаются. Используйте категории из тестовой среды только в отладочных целях.
     *
     * @param int | null $categoryId
     * @param string     $language [DEFAULT, EN, RU, TR, ZH_HANS]
     *
     * @return array
     *
     * @throws BadRequestException
     * @throws ConflictException
     * @throws ForbiddenException
     * @throws GuzzleException
     * @throws NotFoundException
     * @throws InternalServerException
     */
    public function tree(int $categoryId = null, string $language = 'RU'): array
    {
        $body = [
            'category_id' => $categoryId,
            'language' => strtoupper($language),
        ];

        return $this->client->post(self::PRODUCTS_CATEGORY_TREE_URL, $body);
    }

    /**
     * Список характеристик категории (версия 2)
     *
     * POST https://api-seller.ozon.ru/v1/description-category/attribute
     * Получение характеристик для указанных категории и типа товара.
     *
     * Если у dictionary_id значение 0, у атрибута нет вложенных справочников. Если значение другое,
     * то справочники есть. Запросите их методом /v1/description-category/attribute/values.
     *
     * @param int    $categoryId
     * @param int    $attributeTypeId
     * @param string $language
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
    public function attributesV2(int $categoryId, int $attributeTypeId, string $language = 'RU'): array
    {
        $body = [
            'type_id' => $attributeTypeId,
            'description_category_id' => $categoryId,
            'language' => strtoupper($language),
        ];

        return $this->client->post(self::CATEGORY_CHARACTERISTICS_V2_URL, $body);
    }

    /**
     * Список характеристик категории
     *
     * В будущем метод будет отключён. Переключитесь на /v1/description-category/attribute.
     *
     * POST https://api-seller.ozon.ru/v3/category/attribute
     * Получение характеристик для указанной категории товаров.
     * - Передавайте не более 20 идентификаторов категорий в списке category_id.
     * - Узнать, есть ли у атрибута вложенный справочник, можно по параметру dictionary_id.
     * Если значение 0 — справочника нет. Если значение другое, то справочники есть.
     * Их нужно запрашивать методом /v2/category/attribute/values.
     *
     * @param array<int>  $categoryId
     * @param string      $attributeType [ALL, REQUIRED, OPTIONAL]
     * @param string      $language [DEFAULT, RU, EN, TR]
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
    public function attributes(array $categoryId, string $attributeType = 'ALL', string $language = 'RU'): array
    {
        $body = [
            'attribute_type' => $attributeType,
            'category_id' => $categoryId,
            'language' => strtoupper($language),
        ];

        return $this->client->post(self::CATEGORY_CHARACTERISTICS_URL, $body);
    }

    /**
     * Справочник значений характеристики (версия 2)
     *
     * POST https://api-seller.ozon.ru/v1/description-category/attribute/values
     *
     * Возвращает справочник значений характеристики.
     *
     * Узнать, есть ли вложенный справочник, можно через метод `/v1/description-category/attribute`.
     *
     * @param int    $categoryId
     * @param int    $attributeId
     * @param int    $typeId
     * @param string $language [DEFAULT, EN, RU, TR, ZH_HANS]
     * @param int    $lastValueId
     * @param int    $limit min=1 max=5000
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
    public function attributeValuesV2(
        int $categoryId,
        int $attributeId,
        int $typeId,
        string $language = 'RU',
        int $lastValueId = 0,
        int $limit = 1000
    ): array {
        $body = [
            'attribute_id' => $attributeId,
            'description_category_id'  => $categoryId,
            'language' => strtoupper($language),
            'last_value_id' => $lastValueId,
            'limit' => $limit,
            'type_id' => $typeId,
        ];

        return $this->client->post(self::CATEGORY_ATTRIBUTE_VALUES_V2_URL, $body);
    }

    /**
     * POST https://api-seller.ozon.ru/v2/category/attribute/values
     *
     * Узнать, есть ли у атрибута вложенный справочник, можно через метод /v3/category/attribute. Если справочники есть,
     * их нужно запрашивать этим методом.
     *
     * @param int    $categoryId
     * @param int    $attributeId
     * @param string $language [DEFAULT, EN, RU]
     * @param int    $lastValueId
     * @param int    $limit min=1 max=5000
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
    public function attributeValues(
        int $categoryId,
        int $attributeId,
        string $language = 'RU',
        int $lastValueId = 0,
        int $limit = 1000
    ): array {
        $body = [
            'attribute_id' => $attributeId,
            'category_id' => $categoryId,
            'language' => strtoupper($language),
            'last_value_id' => $lastValueId,
            'limit' => $limit,
        ];

        return $this->client->post(self::CATEGORY_ATTRIBUTE_VALUES_URL, $body);
    }
}
