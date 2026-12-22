<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Exception;

use Hryvinskyi\MegaMenuApi\Api\PublishRefusal;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * Publishing a menu's draft, now or at a set time, was refused for a reason the admin can act on
 *
 * Carries the reason as a closed code, so whatever shows the refusal words it in its own way. The message is the
 * thrower's.
 *
 * @api
 */
class PublishRefusedException extends LocalizedException
{
    /**
     * @param Phrase $phrase What was refused and why, for a log or a console
     * @param PublishRefusal $reason Why it was refused
     * @param \Exception|null $cause
     * @param int $code
     */
    public function __construct(
        Phrase $phrase,
        private readonly PublishRefusal $reason,
        ?\Exception $cause = null,
        int $code = 0
    ) {
        parent::__construct($phrase, $cause, $code);
    }

    /**
     * Get why publishing was refused
     *
     * @return PublishRefusal
     */
    public function getReason(): PublishRefusal
    {
        return $this->reason;
    }
}
