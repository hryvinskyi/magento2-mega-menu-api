<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data;

/**
 * What a menu is asked to be created as, before anything checked it
 *
 * Carries the request as given; the menu management contract refuses what does not hold.
 *
 * @api
 */
interface NewMenuInterface
{
    /**
     * Get the name the menu is to have
     *
     * @return string
     */
    public function getName(): string;

    /**
     * Get where the menu is to be placed: one of MenuInterface's PLACE_* constants
     *
     * @return string
     */
    public function getPlace(): string;

    /**
     * Get the store views the menu is to serve
     *
     * @return list<int> Store view ids
     */
    public function getStoreIds(): array;

    /**
     * Get the code of the seed the menu's draft starts from
     *
     * @return string
     */
    public function getSeed(): string;

    /**
     * Get the id of the menu to copy, for a seed that copies one
     *
     * @return int|null Null when no menu is named
     */
    public function getCopyOf(): ?int;
}
