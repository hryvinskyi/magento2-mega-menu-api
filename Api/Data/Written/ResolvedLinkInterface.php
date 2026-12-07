<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * What a reference of the tree turned out to be in one store view
 *
 * @api
 */
interface ResolvedLinkInterface
{
    /**
     * Whether the thing the reference names is there for visitors of the store view
     *
     * @return bool False when it is disabled, not in the store view, or gone
     */
    public function isAvailable(): bool;

    /**
     * Get where the reference leads
     *
     * @return WrittenLinkInterface|null Null for "no link"
     */
    public function getLink(): ?WrittenLinkInterface;

    /**
     * Get the thing's own name in the store view
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get the id of the category the reference names
     *
     * @return int|null Null when it names no category
     */
    public function getCategoryId(): ?int;
}
