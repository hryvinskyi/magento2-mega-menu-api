<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * A filter option present among the products listed in a category
 *
 * @api
 */
interface FilterValueInterface
{
    /**
     * Get the option's label in the store view
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Get how many listed products have this option
     *
     * @return int
     */
    public function getCount(): int;
}
