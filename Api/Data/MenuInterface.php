<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data;

/**
 * A menu: a named navigation with an identifier, a place, the store views it serves and its Design defaults
 *
 * A read model. A menu changes only through the menu management contract; what it shows lives in its versions.
 *
 * @api
 */
interface MenuInterface
{
    /**
     * The menu is offered for the header of the store views it serves
     */
    public const PLACE_HEADER = 'header';

    /**
     * The menu is printed only where a widget or a layout block names its identifier
     */
    public const PLACE_MANUAL = 'manual';

    /**
     * Get the menu's id
     *
     * @return int
     */
    public function getId(): int;

    /**
     * Get the menu's identifier, such as `main-menu`
     *
     * Worked out from the name when the menu is created and never changed afterwards, so whatever names the menu by
     * it keeps working after a rename.
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the menu's name as the admin typed it
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get where the menu is placed: one of the PLACE_* constants
     *
     * @return string
     */
    public function getPlace(): string;

    /**
     * Get the store views the menu serves
     *
     * @return list<int> Store view ids
     */
    public function getStoreIds(): array;

    /**
     * Get the choices made for the whole menu
     *
     * @return MenuDesignInterface
     */
    public function getDesign(): MenuDesignInterface;

    /**
     * Get when the menu was last changed: an instant in UTC, `Y-m-d H:i:s`
     *
     * @return string
     */
    public function getUpdatedAt(): string;

    /**
     * Get who changed the menu last: an admin's user name, or `console`
     *
     * @return string
     */
    public function getUpdatedBy(): string;
}
