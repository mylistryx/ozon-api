<?php

namespace mylistryx\OzonApi\DTO;

class SetProductsExemplarsItemData
{
    /**
     * @param string $gtd
     * @param bool   $isGtdAbsent
     * @param string $mandatoryMark
     * @param string $jwUin
     */
    public function __construct(
        private readonly string $gtd,
        private readonly bool $isGtdAbsent,
        private readonly string $mandatoryMark,
        private readonly string $jwUin,
    ) {
    }

    /**
     * @return string
     */
    public function getGtd(): string
    {
        return $this->gtd;
    }

    /**
     * @return bool
     */
    public function isGtdAbsent(): bool
    {
        return $this->isGtdAbsent;
    }

    /**
     * @return string
     */
    public function getMandatoryMark(): string
    {
        return $this->mandatoryMark;
    }

    /**
     * @return string
     */
    public function getJwUin(): string
    {
        return $this->jwUin;
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'gtd' => $this->getGtd(),
            'is_gtd_absent' => $this->isGtdAbsent(),
            'mandatory_mark' => $this->getMandatoryMark(),
            'jw_uin' => $this->getJwUin(),
        ];
    }
}
