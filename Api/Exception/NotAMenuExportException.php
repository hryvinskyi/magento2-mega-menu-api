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
 * A file given to the import is not a menu export
 *
 * Carries the name of the member the file starts with, so the admin can tell what they chose. Nothing of the file
 * was written. The message is the thrower's.
 *
 * @api
 */
class NotAMenuExportException extends LocalizedException
{
    /**
     * @param Phrase $phrase What is wrong
     * @param string $firstMember The name of the member the file starts with; '' when the file is not a JSON object
     * @param \Exception|null $cause
     * @param int $code
     */
    public function __construct(
        Phrase $phrase,
        private readonly string $firstMember,
        ?\Exception $cause = null,
        int $code = 0
    ) {
        parent::__construct($phrase, $cause, $code);
    }

    /**
     * Get the name of the member the file starts with
     *
     * @return string '' when the file is not a JSON object
     */
    public function getFirstMember(): string
    {
        return $this->firstMember;
    }
}
