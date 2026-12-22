<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\FilterValueInterface;

/**
 * What a filter links block can offer in one store view
 *
 * @api
 */
interface FilterValuesInterface
{
    /** Attribute codes accepted by a filter links block */
    public const ATTRIBUTE_PATTERN = '/^[a-z][a-z0-9_]{0,59}$/D';

    /**
     * The options that listed products have, in the attribute's order
     *
     * @param int $storeId
     * @param int $categoryId
     * @param string $attribute
     * @return list<FilterValueInterface> Empty for a selection unavailable in this store view
     */
    public function of(int $storeId, int $categoryId, string $attribute): array;
}
