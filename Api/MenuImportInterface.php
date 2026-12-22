<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

use Hryvinskyi\MegaMenuApi\Api\Data\Transfer\ArrivedMenuInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Transfer\ImportPreviewInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidExportException;
use Hryvinskyi\MegaMenuApi\Api\Exception\NotAMenuExportException;

/**
 * Reads an export file and creates its menus in this shop
 *
 * Nothing of the file is trusted for being in it. An imported menu arrives as a draft in no store view, with its
 * versions.
 *
 * @api
 */
interface MenuImportInterface
{
    /**
     * The largest export file read: its text in bytes, measured before it is decoded
     *
     * A larger file is refused as not a menu export, so a caller may refuse it before sending or parsing it.
     */
    public const MAX_BYTES = 2 * 1024 * 1024;

    /**
     * Read what an export file holds; nothing is written
     *
     * @param string $json
     * @return ImportPreviewInterface
     * @throws NotAMenuExportException When the file is not a menu export
     * @throws InvalidExportException When the file is a menu export with a fault
     */
    public function preview(string $json): ImportPreviewInterface;

    /**
     * Create the menus of an export file
     *
     * @param string $json
     * @param array<string,MissingLinkChoice> $choices By the key of each missing link; a missing link without a
     *        choice is left out
     * @param string $actor Who imports it: an admin's user name, or `console`
     * @param bool $withDates Whether a campaign keeps the dates the file gives it. Pass false for a person who may
     *        not publish: a campaign with dates takes over by itself once its menu is live
     * @return list<ArrivedMenuInterface> Each menu created, in the order of the file, with the versions and the links
     *     it arrived with
     * @throws NotAMenuExportException When the file is not a menu export
     * @throws InvalidExportException When the file is a menu export with a fault
     */
    public function import(string $json, array $choices, string $actor, bool $withDates = true): array;
}
