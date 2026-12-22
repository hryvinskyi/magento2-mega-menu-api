<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Check;

/**
 * How much a finding of a check matters to the person editing the menu
 *
 * The set is closed: a screen that draws all three draws every finding any check makes.
 *
 * @api
 */
enum FindingTone: string
{
    /** Visitors meet a fault: a dead link, a picture a screen reader cannot name */
    case Error = 'error';

    /** Something to look at that visitors may not notice, or that is not known yet */
    case Warn = 'warn';

    /** The check looked and found nothing wrong */
    case Ok = 'ok';
}
