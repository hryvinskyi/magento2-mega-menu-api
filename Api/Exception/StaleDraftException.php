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
 * A save of a menu's draft was made against a revision the draft no longer holds, so nothing was stored
 *
 * Someone else saved the draft between the moment it was read and the moment this save arrived. Whoever saves has
 * the tree they started from and the revision that went with it; what is stored has moved on, and no rule can say
 * which of the two trees is wanted. The save is refused whole, the draft is left as the other save left it, and
 * reading the draft again is the only way on.
 *
 * @api
 */
class StaleDraftException extends LocalizedException
{
}
