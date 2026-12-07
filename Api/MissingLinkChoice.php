<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * What an import does with a link to a thing this shop does not have
 *
 * The values are stable codes and never change.
 *
 * @api
 */
enum MissingLinkChoice: string
{
    /**
     * The link is left out; a block that cannot work without it is left out with it
     */
    case LeaveOut = 'leave_out';

    /**
     * The link becomes an address: the one the missing link offers
     */
    case KeepAddress = 'keep_address';
}
