<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * Why publishing a menu's draft, now or at a set time, was refused
 *
 * The set is closed, so whatever shows the refusal can word each reason. The values are stable codes and never
 * change.
 *
 * @api
 */
enum PublishRefusal: string
{
    /**
     * The time a publish is set for is not after now
     */
    case TimeNotAhead = 'time_not_ahead';

    /**
     * The draft makes no change: its tree and its Design are the regular version's in effect, and it places the menu
     * where it is now
     */
    case NothingToPublish = 'nothing_to_publish';
}
