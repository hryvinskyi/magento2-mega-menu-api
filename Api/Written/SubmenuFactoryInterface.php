<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Written;

use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenColumnInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenEntryInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenSubmenuInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Written\WrittenTabInterface;

/**
 * Creates what opens under an entry of a written menu: a dropdown, a panel or a tabbed submenu
 *
 * Each method only creates one value from its arguments, and checks nothing.
 *
 * @api
 */
interface SubmenuFactoryInterface
{
    /**
     * Create a dropdown
     *
     * @param list<WrittenEntryInterface> $entries
     * @return WrittenSubmenuInterface
     */
    public function dropdown(array $entries): WrittenSubmenuInterface;

    /**
     * Create a panel
     *
     * @param list<WrittenColumnInterface> $columns
     * @param bool $fullWidth
     * @return WrittenSubmenuInterface
     */
    public function panel(array $columns, bool $fullWidth = false): WrittenSubmenuInterface;

    /**
     * Create a tabbed submenu
     *
     * @param list<WrittenTabInterface> $tabs
     * @param bool $fullWidth
     * @return WrittenSubmenuInterface
     */
    public function tabs(array $tabs, bool $fullWidth = false): WrittenSubmenuInterface;
}
