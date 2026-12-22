<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Reference;

/**
 * Since when a thing of the shop a menu may link to is switched off
 *
 * The shop itself keeps only that a page or a category is off, not since when. The moment is known for a thing
 * switched off by a save of its own; for one switched off before this was kept, or by a direct change of the shop's
 * tables, there is none.
 *
 * @api
 */
interface SwitchedOffInterface
{
    /**
     * Get the moment a thing was switched off in a store view
     *
     * @param string $kind The code of the kind of reference that links to it, such as `cms` or `cat`
     * @param string $reference The identifier such a reference names it by
     * @param int $storeId
     * @return string|null UTC, `Y-m-d H:i:s`; null when the moment is not known
     */
    public function since(string $kind, string $reference, int $storeId): ?string;
}
