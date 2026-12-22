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
 * A display rule that does not read as one about a visit: a fact no module registers, an operator its fact does not
 * offer, a group of another type
 *
 * Carries the place of the fault inside the rule, so whoever wrote the rule can find it.
 *
 * @api
 */
class InvalidRuleException extends LocalizedException
{
    /**
     * @param Phrase $phrase What is wrong
     * @param string $path The place of the fault in the rule, such as `conditions[1].type`; '' for the rule as a whole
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
     * Get the place of the fault in the rule, such as `conditions[1].type`
     *
     * @return string '' when the fault is the rule as a whole
     */
    public function getPath(): string
    {
        return $this->path;
    }
}
