<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Storefront;

/**
 * The contrast of two colours as the web's accessibility guidelines measure it
 *
 * Text of an ordinary size needs READABLE to be read by everybody who can see it.
 *
 * @api
 */
interface ContrastInterface
{
    /** The least ratio text the size of a menu's titles is read at */
    public const READABLE = 4.5;

    /**
     * Get the contrast ratio of two colours, whichever is the lighter
     *
     * @param string $one `#rrggbb`
     * @param string $other `#rrggbb`
     * @return float From 1 (the same colour) to 21 (black on white)
     * @throws \InvalidArgumentException When a colour is not `#rrggbb`
     */
    public function ratio(string $one, string $other): float;

    /**
     * Get the one of two text colours that contrasts more with a background; the first when they contrast alike
     *
     * @param string $background `#rrggbb`
     * @param string $first `#rrggbb`
     * @param string $second `#rrggbb`
     * @return string The colour chosen, as given
     * @throws \InvalidArgumentException When a colour is not `#rrggbb`
     */
    public function best(string $background, string $first, string $second): string;
}
