<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Reads the versions of a menu: its draft, its regular versions and its campaigns
 *
 * Instants are in UTC, `Y-m-d H:i:s`.
 *
 * @api
 */
interface MenuVersionsInterface
{
    /**
     * Get a version by its id
     *
     * @param int $versionId
     * @return VersionInterface
     * @throws NoSuchEntityException When no version has that id
     */
    public function get(int $versionId): VersionInterface;

    /**
     * Get the draft of a menu: the working copy of its regular menu; every menu has one
     *
     * @param int $menuId
     * @return VersionInterface
     * @throws NoSuchEntityException When no menu has that id
     */
    public function draftOf(int $menuId): VersionInterface;

    /**
     * Count the changes between what is live and the draft
     *
     * Each change of the tree counts, and the Design and the placement count one each when the draft's differs from
     * the live version's Design and from where the menu is now.
     *
     * @param int $menuId
     * @return int 0 for a menu never published
     */
    public function unpublishedChanges(int $menuId): int;

    /**
     * Get the regular version a menu shows now
     *
     * @param int $menuId
     * @return VersionInterface|null The regular version that went live last; a publish set for a later time is not
     *     in effect before that time. Null for a menu with none live yet
     */
    public function regularInEffect(int $menuId): ?VersionInterface;

    /**
     * Identify the exact version and tree a campaign was opened against, without reading the menu again.
     *
     * @param VersionInterface $base The regular version in effect, or the draft before first publication
     * @return string Opaque key for a campaign tree save
     * @throws NoSuchEntityException When the version has no tree
     */
    public function campaignBaseKey(VersionInterface $base): string;

    /**
     * Get every version of a menu
     *
     * @param int $menuId
     * @return list<VersionInterface> Newest first
     */
    public function listOf(int $menuId): array;
}
