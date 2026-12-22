<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

/**
 * The menu's own icons, which a screen offers first for a place beside a part's title
 *
 * A part keeps the name of such an icon alone; whoever draws the part draws the glyph the name has in the set the menu
 * is drawn from. An icon taken from an offered icon set is kept with that set's code and drawn from that set, whatever
 * set the menu is drawn from.
 *
 * @api
 */
interface PartIconsInterface
{
    /**
     * Get the names of the icons, in the order a screen offers them
     *
     * @return list<string>
     */
    public function names(): array;
}
