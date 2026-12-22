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
 * The stored draft or campaign changed after it was read. The requested write or publication was refused.
 * Read the current content and its revision together before retrying.
 *
 * @api
 */
class StaleDraftException extends LocalizedException
{
}
