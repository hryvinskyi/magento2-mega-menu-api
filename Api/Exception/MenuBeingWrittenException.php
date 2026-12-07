<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Exception;

use Magento\Framework\Exception\LocalizedException;

/**
 * Something else is writing this menu for this store view
 *
 * One writer at a time writes a menu for a store view, so that of two writes the one which read the newer state of
 * the shop is the one stored. A writer that waited its turn and did not get it stores nothing and throws this: it
 * never overwrites what the other one is about to store. The caller decides what that means — a page serves what it
 * has and the next write of the menu purges it, the scheduled pass keeps the mark it read and comes round again.
 *
 * @api
 */
class MenuBeingWrittenException extends LocalizedException
{
}
