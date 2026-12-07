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
 * The stored form of a tree, or of a campaign's changes, was refused
 *
 * Carries the place of the fault in the document, so whoever wrote the document can find it. The message is the
 * thrower's.
 *
 * @api
 */
class InvalidTreeException extends LocalizedException
{
    /**
     * @param Phrase $phrase What is wrong
     * @param string $path The place of the fault, such as `kids[2].kids[0].w`; '' for the document as a whole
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
     * Get the place of the fault in the document, such as `kids[2].kids[0].w`
     *
     * @return string '' when the fault is the document as a whole
     */
    public function getPath(): string
    {
        return $this->path;
    }
}
