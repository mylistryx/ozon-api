<?php

namespace mylistryx\OzonApi\DTO;

class SortByMetricsData
{
    /**
     * @param string $key - Название метрики
     * @param string $order - Сортировка [ASC|DESK]
     */
    public function __construct(
        private string $key,
        private string $order,
    ) {
    }

    /**
     * @return string
     */
    public function getKey(): string
    {
        return $this->key;
    }

    /**
     * @return string
     */
    public function getOrder(): string
    {
        return $this->order;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'key' => $this->getKey(),
            'order' => $this->getOrder(),
        ];
    }
}
