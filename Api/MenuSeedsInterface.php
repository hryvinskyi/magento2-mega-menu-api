<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * The registered seeds, for whoever offers the choice of what a new menu starts from
 *
 * @api
 */
interface MenuSeedsInterface
{
    /**
     * Get every registered seed
     *
     * @return list<MenuSeedInterface> In the order they are offered
     */
    public function all(): array;
}
