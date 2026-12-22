<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Suggestion;

/**
 * Where suggestions wait for an answer
 *
 * @api
 */
interface WaitingSuggestionsInterface
{
    /**
     * Count the current suggestions of every menu and eligible store view in a single read
     *
     * @return array<int,array<int,int>> By menu, then by store view; one where nothing waits is left out
     */
    public function byStoreView(): array;
}
