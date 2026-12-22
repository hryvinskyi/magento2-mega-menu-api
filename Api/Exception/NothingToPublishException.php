<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Exception;

use Hryvinskyi\MegaMenuApi\Api\PublishRefusal;
use Magento\Framework\Phrase;

/**
 * Publishing was refused: the draft does not differ from the regular version in effect
 *
 * A menu never published is never refused for this. Its reason is always `nothing_to_publish`. The message is the
 * thrower's.
 *
 * @api
 */
class NothingToPublishException extends PublishRefusedException
{
    /**
     * @param Phrase $phrase
     * @param \Exception|null $cause
     * @param int $code
     */
    public function __construct(Phrase $phrase, ?\Exception $cause = null, int $code = 0)
    {
        parent::__construct($phrase, PublishRefusal::NothingToPublish, $cause, $code);
    }
}
