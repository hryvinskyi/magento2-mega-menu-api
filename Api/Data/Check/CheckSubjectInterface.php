<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Check;

use Hryvinskyi\MegaMenuApi\Api\Data\Version\DraftContentInterface;

/**
 * What the checks of a menu look at: a draft of the menu that a screen kept for the preview, already read and
 * checked, the token it is kept under, and the store views it serves
 *
 * One subject is handed to every check of one run, so whatever a check reads of it is read once per run. A check
 * that needs the draft written for its store views is a check of the written menu (`Check\WrittenMenuCheckInterface`):
 * those menus are written once for the run, from the draft kept under this token.
 *
 * @api
 */
interface CheckSubjectInterface
{
    /**
     * Get the identifier of the menu the draft belongs to
     *
     * @return int
     */
    public function getMenuId(): int;

    /**
     * Get the draft: its tree and its Design
     *
     * @return DraftContentInterface
     */
    public function getContent(): DraftContentInterface;

    /**
     * Get the token the draft is kept under for the preview
     *
     * @return string
     */
    public function getDraftToken(): string;

    /**
     * Get the store views the draft is checked for
     *
     * @return list<int> In ascending order, each once
     */
    public function getStoreIds(): array;
}
