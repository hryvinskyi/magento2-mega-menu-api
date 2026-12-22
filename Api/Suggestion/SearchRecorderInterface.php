<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Suggestion;

/**
 * Counts what visitors search for, by store view and local day
 *
 * How often a term was searched for and in which category the search began are kept, never who searched. A search
 * that may name a person or an order is not kept at all.
 *
 * @api
 */
interface SearchRecorderInterface
{
    /**
     * Count one search
     *
     * The caller has asked for the visitor's consent where the shop needs it.
     *
     * @param int $storeId The store view it was made in
     * @param string $term What was searched for, as it was typed
     * @param string $from The path of the page the search began on, '' when it is not known
     * @return bool Whether it was counted
     */
    public function record(int $storeId, string $term, string $from): bool;
}
