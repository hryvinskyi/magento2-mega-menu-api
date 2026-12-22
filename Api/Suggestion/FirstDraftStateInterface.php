<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Suggestion;

use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Tells where the proposal asked for as a menu's first draft stands
 *
 * Reading it asks for nothing and changes nothing.
 *
 * @api
 */
interface FirstDraftStateInterface
{
    /** None was asked for, it was reviewed to the end, or the draft was changed since it was asked for */
    public const NONE = 'none';

    /** It is on its way */
    public const ASKED = 'asked';

    /** It waits to be reviewed */
    public const READY = 'ready';

    /** It could not be made, and can be asked for again */
    public const FAILED = 'failed';

    /**
     * Get the state for a menu
     *
     * A draft in several store views has a proposal for each: one still on its way decides over one that waits, and
     * one that waits over one that failed.
     *
     * @param int $menuId
     * @return string One of the constants
     * @throws NoSuchEntityException When the menu does not exist
     */
    public function of(int $menuId): string;
}
