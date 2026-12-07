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
 * Publishing was refused: the draft does not differ from the regular version in effect
 *
 * A menu never published is never refused for this. The message is the thrower's.
 *
 * @api
 */
class NothingToPublishException extends LocalizedException
{
}
