<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Written;

/**
 * What opens under an item of a written menu: a dropdown, a panel or tabs
 *
 * A dropdown holds entries, a panel holds columns, tabs hold tabs; the lists of the other kinds are empty.
 *
 * @api
 */
interface WrittenSubmenuInterface
{
    /**
     * A list of links
     */
    public const DROPDOWN = 'dropdown';

    /**
     * Columns on a twelve-column grid, each holding blocks
     */
    public const PANEL = 'panel';

    /**
     * One tab per subcategory, each with a panel of its own
     */
    public const TABS = 'tabs';

    /**
     * Get the submenu's kind: one of the constants of this interface
     *
     * @return string
     */
    public function getKind(): string;

    /**
     * Whether the submenu spans the full width of the page
     *
     * @return bool
     */
    public function isFullWidth(): bool;

    /**
     * Get the entries of a dropdown
     *
     * @return list<WrittenEntryInterface> Empty for a panel or tabs
     */
    public function getEntries(): array;

    /**
     * Get the columns of a panel
     *
     * @return list<WrittenColumnInterface> Empty for a dropdown or tabs
     */
    public function getColumns(): array;

    /**
     * Get the tabs
     *
     * @return list<WrittenTabInterface> Empty for a dropdown or a panel
     */
    public function getTabs(): array;
}
