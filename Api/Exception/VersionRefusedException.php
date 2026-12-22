<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Exception;

use Hryvinskyi\MegaMenuApi\Api\VersionRefusal;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * A change to a menu's versions was refused for a reason the admin can act on; nothing was stored
 *
 * Carries the reason as a closed code, so whatever shows the refusal words it in its own way. The message is the
 * thrower's.
 *
 * @api
 */
class VersionRefusedException extends LocalizedException
{
    /**
     * @param Phrase $phrase What was refused and why, for a log or a console
     * @param VersionRefusal $reason Why it was refused
     * @param \Exception|null $cause
     * @param int $code
     */
    public function __construct(
        Phrase $phrase,
        private readonly VersionRefusal $reason,
        ?\Exception $cause = null,
        int $code = 0
    ) {
        parent::__construct($phrase, $cause, $code);
    }

    /**
     * Get why the change was refused
     *
     * @return VersionRefusal
     */
    public function getReason(): VersionRefusal
    {
        return $this->reason;
    }
}
