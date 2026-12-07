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
 * A menu export file has a fault: a member missing, of the wrong type or out of bounds, or a tree that does not parse
 *
 * Carries the place of the fault in the file. Nothing of the file was written. The message is the thrower's.
 *
 * @api
 */
class InvalidExportException extends LocalizedException
{
    /**
     * @param Phrase $phrase What is wrong
     * @param string $path The place of the fault in the file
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
     * Get the place of the fault in the file
     *
     * @return string
     */
    public function getPath(): string
    {
        return $this->path;
    }
}
