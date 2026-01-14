<?php

namespace mylistryx\OzonApi\DTO;

class ReturnsFbsFilterData
{
    /**
     * @param AcceptedFromCustomerMomentData|null $acceptedFromCustomerMoment
     * @param LastFreeWaitingDayData|null         $lastFreeWaitingDay
     * @param int|null                            $orderId
     * @param array|null                          $postingNumber
     * @param string|null                         $productName
     * @param string|null                         $productOfferId
     * @param string|null                         $status
     */
    public function __construct(
        private readonly AcceptedFromCustomerMomentData|null $acceptedFromCustomerMoment,
        private readonly LastFreeWaitingDayData|null $lastFreeWaitingDay,
        private readonly int|null $orderId,
        private readonly array|null $postingNumber,
        private readonly string|null $productName,
        private readonly string|null $productOfferId,
        private readonly string|null $status,
    ) {
    }

    /**
     * @return AcceptedFromCustomerMomentData|null
     */
    public function getAcceptedFromCustomerMoment(): ?AcceptedFromCustomerMomentData
    {
        return $this->acceptedFromCustomerMoment;
    }

    /**
     * @return LastFreeWaitingDayData|null
     */
    public function getLastFreeWaitingDay(): ?LastFreeWaitingDayData
    {
        return $this->lastFreeWaitingDay;
    }

    /**
     * @return int|null
     */
    public function getOrderId(): ?int
    {
        return $this->orderId;
    }

    /**
     * @return array|null
     */
    public function getPostingNumber(): ?array
    {
        return $this->postingNumber;
    }

    /**
     * @return string|null
     */
    public function getProductName(): ?string
    {
        return $this->productName;
    }

    /**
     * @return string|null
     */
    public function getProductOfferId(): ?string
    {
        return $this->productOfferId;
    }

    /**
     * @return string|null
     */
    public function getStatus(): ?string
    {
        return $this->status;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'accepted_from_customer_moment' => $this->getAcceptedFromCustomerMoment()?->toArray(),
            'last_free_waiting_day' => $this->getLastFreeWaitingDay()?->toArray(),
            'order_id' => $this->getOrderId(),
            'posting_number' => $this->postingNumber,
            'product_name' => $this->getProductName(),
            'product_offer_id' => $this->getProductOfferId(),
            'status' => $this->getStatus(),
        ];
    }
}
