<?php

namespace mylistryx\OzonApi\DTO;

class ImportPriceData
{
    /**
     * @param int | null    $productId
     * @param string | null $price
     * @param string | null $minPrice
     * @param string | null $offer_id
     * @param string | null $autoActionEnabled
     * @param string | null $currencyCode
     * @param string | null $oldPrice
     * @param string | null $priceStrategyEnabled
     */
    public function __construct(
        private readonly ?int $productId,
        private readonly ?string $price,
        private readonly ?string $minPrice,
        private readonly ?string $offer_id,
        private readonly ?string $autoActionEnabled = 'UNKNOWN',
        private readonly ?string $currencyCode = 'RUB',
        private readonly ?string $oldPrice = '0',
        private readonly ?string $priceStrategyEnabled = 'UNKNOWN',
    ) {}

    /**
     * @return int|null
     */
    public function getProductId(): ?int
    {
        return $this->productId;
    }

    /**
     * @return string|null
     */
    public function getPrice(): ?string
    {
        return $this->price;
    }

    /**
     * @return string|null
     */
    public function getMinPrice(): ?string
    {
        return $this->minPrice;
    }

    /**
     * @return string|null
     */
    public function getOfferId(): ?string
    {
        return $this->offer_id;
    }

    /**
     * @return string|null
     */
    public function getAutoActionEnabled(): ?string
    {
        return $this->autoActionEnabled;
    }

    /**
     * @return string|null
     */
    public function getCurrencyCode(): ?string
    {
        return $this->currencyCode;
    }

    /**
     * @return string|null
     */
    public function getOldPrice(): ?string
    {
        return $this->oldPrice;
    }

    /**
     * @return string|null
     */
    public function getPriceStrategyEnabled(): ?string
    {
        return $this->priceStrategyEnabled;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            "auto_action_enabled" => $this->getAutoActionEnabled(),
            "currency_code" => $this->getCurrencyCode(),
            "min_price" => $this->getMinPrice(),
            "offer_id" => $this->getOfferId(),
            "old_price" => $this->getOldPrice(),
            "price" => $this->getPrice(),
            "price_strategy_enabled" => $this->getPriceStrategyEnabled(),
            "product_id" => $this->getProductId()
        ];
    }
}
