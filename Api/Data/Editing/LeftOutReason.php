<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Editing;

/**
 * Why a category group leaves one of the subcategories it considers out of the menu
 *
 * A group follows the catalogue, so what it prints is decided by rules rather than by a list someone keeps. Each
 * rule reads differently to the person editing the group — one is the catalogue's, one is the shop's stock, two are
 * the group's own — so each is named rather than folded into "not shown".
 *
 * @api
 */
enum LeftOutReason: string
{
    /** The catalogue keeps the category out of menus, and the shop respects that */
    case NotInMenus = 'notInMenus';

    /** Nothing can be bought in the category or below it, and the group leaves such categories out */
    case NothingToBuy = 'nothingToBuy';

    /** The group itself marks the category as left out */
    case LeftOutByHand = 'leftOutByHand';

    /** A part of the bar links to the category, and the group holds the categories the bar does not */
    case HasItemOfItsOwn = 'hasItemOfItsOwn';

    /** The group shows fewer subcategories than it has, and this one falls beyond that number */
    case BeyondTheLimit = 'beyondTheLimit';
}
