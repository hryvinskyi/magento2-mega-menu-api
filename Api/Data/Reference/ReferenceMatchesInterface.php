<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Reference;

/**
 * One page of what a search found, and whether more follow it
 *
 * A search answers a page at a time, and says whether another one follows rather than how many things there are in
 * all: counting the catalogue costs a query of its own, and a screen that offers "more" needs no count.
 *
 * @api
 */
interface ReferenceMatchesInterface
{
    /**
     * Get the matches of this page, in the order a screen shows them
     *
     * @return list<ReferenceMatchInterface>
     */
    public function getMatches(): array;

    /**
     * Whether a page follows this one
     *
     * @return bool
     */
    public function hasMore(): bool;
}
