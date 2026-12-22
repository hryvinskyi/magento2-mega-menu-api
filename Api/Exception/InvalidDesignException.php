<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Exception;

use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * A stored, imported or sent Design holds something a menu's Design does not have
 *
 * Carries the place of the fault inside the Design, so whoever wrote it can find it. The message is the thrower's.
 *
 * @api
 */
class InvalidDesignException extends LocalizedException
{
    /**
     * @param Phrase $phrase What is wrong
     * @param string $path The place of the fault inside the Design, such as `from.a`; '' for the Design as a whole
     * @param \Exception|null $cause
     * @param int $code
     */
    public function __construct(
        Phrase $phrase,
        private readonly string $path,
        ?\Exception $cause = null,
        int $code = 0
    ) {
        parent::__construct($phrase, $cause, $code);
    }

    /**
     * Get the place of the fault inside the Design, such as `from.a`
     *
     * @return string '' when the fault is the Design as a whole
     */
    public function getPath(): string
    {
        return $this->path;
    }
}
