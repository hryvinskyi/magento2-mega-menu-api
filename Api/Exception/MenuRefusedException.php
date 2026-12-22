<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Exception;

use Hryvinskyi\MegaMenuApi\Api\MenuRefusal;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Phrase;

/**
 * Creating, renaming or placing a menu was refused for a reason the admin can act on
 *
 * Carries the reason as a closed code, so whatever shows the refusal words it in its own way, the identifier that
 * is taken when that is the reason, and the path of the refused value, so a screen can show the refusal where that
 * value is edited. The message is the thrower's.
 *
 * @api
 */
class MenuRefusedException extends LocalizedException
{
    /**
     * @param Phrase $phrase What was refused and why, for a log or a console
     * @param MenuRefusal $reason Why it was refused
     * @param string $identifier The identifier that is taken; '' for any other reason
     * @param \Exception|null $cause
     * @param int $code
     * @param string $path The refused value's path, `placement.place` or `placement.stores`; '' when the refusal
     *     names no value
     */
    public function __construct(
        Phrase $phrase,
        private readonly MenuRefusal $reason,
        private readonly string $identifier = '',
        ?\Exception $cause = null,
        int $code = 0,
        private readonly string $path = ''
    ) {
        parent::__construct($phrase, $cause, $code);
    }

    /**
     * Get why the menu was refused
     *
     * @return MenuRefusal
     */
    public function getReason(): MenuRefusal
    {
        return $this->reason;
    }

    /**
     * Get the identifier that is taken
     *
     * @return string '' when the reason is another
     */
    public function getIdentifier(): string
    {
        return $this->identifier;
    }

    /**
     * Get the path of the refused value
     *
     * @return string `placement.place` or `placement.stores`; '' when the refusal names no value
     */
    public function getPath(): string
    {
        return $this->path;
    }
}
