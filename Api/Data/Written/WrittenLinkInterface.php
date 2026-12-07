<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * Where an entry, a tab or a block of a written menu leads, as answered for one store view
 *
 * @api
 */
interface WrittenLinkInterface
{
    /**
     * The prefix of the target of a link to a category; the category's id follows it
     */
    public const TARGET_CATEGORY = 'c';

    /**
     * The prefix of the target of a link to a CMS page; the page's identifier follows it
     */
    public const TARGET_CMS_PAGE = 'p';

    /**
     * Get the address
     *
     * @return string
     */
    public function getUrl(): string;

    /**
     * Whether the link leads outside the shop
     *
     * @return bool
     */
    public function isExternal(): bool;

    /**
     * Get what the link leads to, so the current page can be marked
     *
     * @return string TARGET_CATEGORY and the category's id, TARGET_CMS_PAGE and the page's identifier, '' for
     *                anything else
     */
    public function getTarget(): string;
}
