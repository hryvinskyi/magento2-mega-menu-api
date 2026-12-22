<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Click;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenMenuInterface;

/**
 * Destinations of a written menu. The bar key and destination key together identify a navigation.
 *
 * @api
 * @phpstan-type Destination array{top:string,link:string,title:string,barTitle:string,where:string}
 */
interface ClickLinksInterface
{
    /**
     * Use the written key of the anchor's entry, tab or banner, preserving case, member and tab.
     * A bar destination repeats its own key. A product appends ':p' and its ID to the block key.
     * The parent path below the bar is for display only.
     *
     * @param WrittenMenuInterface $menu
     * @return list<array{top:string,link:string,title:string,barTitle:string,where:string}>
     */
    public function of(WrittenMenuInterface $menu): array;
}
