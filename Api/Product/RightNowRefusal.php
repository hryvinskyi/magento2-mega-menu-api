<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Product;

/**
 * Why no products are given for what a products block would show today
 *
 * The set is closed, so whatever shows the refusal can word each reason. The values are stable codes and never
 * change.
 *
 * @api
 */
enum RightNowRefusal: string
{
    /**
     * No product source has the code asked for
     */
    case UnknownSource = 'unknown_source';
}
