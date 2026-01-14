<?php

namespace mylistryx\OzonApi\DTO;

class ApproveDiscountsTasksData
{
    /**
     * @param int $id
     * @param int $approvedPrice
     * @param string $sellerComment
     * @param int $approvedQuantityMin
     * @param int $approvedQuantityMax
     */
    public function __construct(
        private readonly int $id,
        private readonly int $approvedPrice,
        private readonly string $sellerComment,
        private readonly int $approvedQuantityMin,
        private readonly int $approvedQuantityMax,
    ) {
    }

    /**
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * @return int
     */
    public function getApprovedPrice(): int
    {
        return $this->approvedPrice;
    }

    /**
     * @return string
     */
    public function getSellerComment(): string
    {
        return $this->sellerComment;
    }

    /**
     * @return int
     */
    public function getApprovedQuantityMin(): int
    {
        return $this->approvedQuantityMin;
    }

    /**
     * @return int
     */
    public function getApprovedQuantityMax(): int
    {
        return $this->approvedQuantityMax;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'approved_price' => $this->getApprovedPrice(),
            'seller_comment' => $this->getSellerComment(),
            'approved_quantity_min' => $this->getApprovedQuantityMin(),
            'approved_quantity_max' =>$this->getApprovedQuantityMax(),
        ];
    }
}
