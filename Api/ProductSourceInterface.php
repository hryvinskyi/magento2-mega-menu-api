<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WriteContextInterface;

/**
 * A way of choosing the products a products block shows, such as the newest or those on sale
 *
 * An extension point: a module contributes a source to the pool of product sources as an item keyed by the source's
 * code.
 *
 * @api
 */
interface ProductSourceInterface
{
    /**
     * Get the source's code, as a products block names it
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the source's name as an admin reads it, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Choose products the category's page lists, and those of the pages below it when it lists only its own
     *
     * @param WriteContextInterface $context
     * @param int $categoryId
     * @param int $limit The most products to choose
     * @return list<int> Product ids, best first; fewer when fewer match
     */
    public function productIds(WriteContextInterface $context, int $categoryId, int $limit): array;
}
