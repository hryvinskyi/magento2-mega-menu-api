<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Product;

use Hryvinskyi\MegaMenuApi\Api\Product\RightNowRefusal;

/**
 * What a products block would show today: its products, or why there are none to give
 *
 * @api
 */
interface RightNowInterface
{
    /**
     * Get the products, best first
     *
     * @return list<ProductGlimpseInterface> Fewer than were asked for when fewer match; none with a refusal
     */
    public function getProducts(): array;

    /**
     * Get why the products could not be chosen
     *
     * @return RightNowRefusal|null Null when they were
     */
    public function getRefusal(): ?RightNowRefusal;
}
