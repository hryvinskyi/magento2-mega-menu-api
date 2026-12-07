<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Transfer;

/**
 * What an export file holds, read before anything of it is written
 *
 * @api
 */
interface ImportPreviewInterface
{
    /**
     * Get the menus of the file
     *
     * @return list<ImportedMenuInterface> In the order of the file
     */
    public function getMenus(): array;

    /**
     * Get the links of the file to things this shop does not have
     *
     * @return list<MissingLinkInterface>
     */
    public function getMissingLinks(): array;

    /**
     * Get the host of the shop the file was exported from
     *
     * Passed on only when the file names a plain host name: letters, digits, dots and hyphens, at most as long as a
     * host name can be.
     *
     * @return string '' when the file names none it can be trusted with
     */
    public function getShop(): string;

    /**
     * Get the instant the file was exported, in UTC, written `Y-m-d H:i:s` as the file writes it
     *
     * @return string '' when the file names none in that form
     */
    public function getExportedAt(): string;
}
