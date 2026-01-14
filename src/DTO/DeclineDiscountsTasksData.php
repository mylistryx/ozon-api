<?php

namespace mylistryx\OzonApi\DTO;

class DeclineDiscountsTasksData
{
    /**
     * @param int    $id
     * @param string $sellerComment
     */
    public function __construct(
        private readonly int $id,
        private readonly string $sellerComment,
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
     * @return string
     */
    public function getSellerComment(): string
    {
        return $this->sellerComment;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->getId(),
            'seller_comment' => $this->getSellerComment(),
        ];
    }
}
