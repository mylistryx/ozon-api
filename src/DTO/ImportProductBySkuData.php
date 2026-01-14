<?php

namespace mylistryx\OzonApi\DTO;

class ImportProductBySkuData
{
    /**
     * @param int    $sku
     * @param string $name
     * @param string $offerId
     * @param string $currencyCode
     * @param string $oldPrice
     * @param string $price
     * @param string $premiumPrice
     * @param string $vat
     */
    public function __construct(
        private int $sku,
        private string $name,
        private string $offerId,
        private string $currencyCode,
        private string $oldPrice,
        private string $price,
        private string $premiumPrice,
        private string $vat
    ) {}

    /**
     * @return int
     */
    public function getSku(): int
    {
        return $this->sku;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @return string
     */
    public function getOfferId(): string
    {
        return $this->offerId;
    }

    /**
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }

    /**
     * @return string
     */
    public function getOldPrice(): string
    {
        return $this->oldPrice;
    }

    /**
     * @return string
     */
    public function getPrice(): string
    {
        return $this->price;
    }

    /**
     * @return string
     */
    public function getPremiumPrice(): string
    {
        return $this->premiumPrice;
    }

    /**
     * @return string
     */
    public function getVat(): string
    {
        return $this->vat;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'sku' => $this->getSku(),
            'name' => $this->getName(),
            'offer_id' => $this->getOfferId(),
            'currency_code' => $this->getCurrencyCode(),
            'old_price' => $this->getOldPrice(),
            'price' => $this->getPrice(),
            'premium_price' => $this->getPremiumPrice(),
            'vat' => $this->getVat(),
        ];
    }
}