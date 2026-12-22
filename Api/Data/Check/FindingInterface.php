<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Check;

/**
 * One thing a check says about a menu's draft
 *
 * It carries values, never wording: a screen words a finding from its code, its tone and its facts, in the language
 * of the person reading it.
 *
 * @api
 */
interface FindingInterface
{
    /**
     * Get the code of the check that made the finding
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get how much the finding matters
     *
     * @return FindingTone
     */
    public function getTone(): FindingTone;

    /**
     * Get the identifier of the part the finding is about
     *
     * @return string|null Null for a finding about the whole menu
     */
    public function getPartId(): ?string;

    /**
     * Get the store view the finding holds for
     *
     * @return int|null Null when it holds for every store view checked
     */
    public function getStoreId(): ?int;

    /**
     * Get the stored values a screen words the finding with, such as an address or a count
     *
     * @return array<string, string|int|bool|null>
     */
    public function getFacts(): array;
}
