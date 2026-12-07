<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * One tab of a tabbed submenu, with the columns of its panel
 *
 * @api
 */
interface WrittenTabInterface
{
    /**
     * Get the tab's key: unique within the menu and stable from write to write
     *
     * @return string
     */
    public function getKey(): string;

    /**
     * Get the identifier of the part of the tree the tab came from
     *
     * @return string
     */
    public function getPartId(): string;

    /**
     * Get the title, in the store view's language
     *
     * @return string
     */
    public function getTitle(): string;

    /**
     * Get where the tab's title leads
     *
     * @return WrittenLinkInterface|null Null when it leads nowhere
     */
    public function getLink(): ?WrittenLinkInterface;

    /**
     * Get the number of products shown beside the title
     *
     * @return int|null Null when no number is shown
     */
    public function getCount(): ?int;

    /**
     * Get the columns of the tab's panel
     *
     * @return list<WrittenColumnInterface>
     */
    public function getColumns(): array;
}
