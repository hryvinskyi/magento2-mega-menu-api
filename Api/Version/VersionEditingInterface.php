<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\ChangeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;
use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidTreeException;
use Magento\Framework\Exception\InputException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Keeps the draft of a menu and its campaigns
 *
 * Publishing a draft is the publishing contract's; this one keeps the draft and the campaigns. Instants are in UTC,
 * `Y-m-d H:i:s`.
 *
 * @api
 */
interface VersionEditingInterface
{
    /**
     * Replace the tree of a menu's draft
     *
     * @param int $menuId
     * @param TreeInterface $tree
     * @param string $actor Who saves it: an admin's user name, or `console`
     * @return VersionInterface The draft
     * @throws NoSuchEntityException When no menu has that id
     */
    public function saveDraft(int $menuId, TreeInterface $tree, string $actor): VersionInterface;

    /**
     * Save a campaign of a menu, new or in place of an existing one
     *
     * A campaign of a menu that is live reaches the storefront within one run of the every-minute job: the store
     * views the menu serves are written again, so the instant at which the campaign takes over is known.
     *
     * @param int $menuId
     * @param string $name 1 to 255 characters once the spaces around it are taken off, which is how it is kept
     * @param list<ChangeInterface> $changes What the campaign lays over the regular menu
     * @param string $startsAt The instant it starts
     * @param string $endsAt The instant it ends; that instant is no longer part of it
     * @param string $actor Who saves it: an admin's user name, or `console`
     * @param int|null $versionId An existing campaign to replace; null for a new one
     * @return VersionInterface The campaign
     * @throws InputException When an instant is not written `Y-m-d H:i:s`, is a day the calendar has not or a time
     *     no clock reaches, when the end is not after the start, or when the name is not a name a menu may have
     * @throws InvalidTreeException When a change does not read back from its stored form
     * @throws NoSuchEntityException When the menu does not exist, or the campaign to replace is not one of its own
     */
    public function saveCampaign(
        int $menuId,
        string $name,
        array $changes,
        string $startsAt,
        string $endsAt,
        string $actor,
        ?int $versionId = null
    ): VersionInterface;

    /**
     * Delete a campaign
     *
     * A campaign of a menu that is live leaves the storefront within one run of the every-minute job, whether it was
     * running or still ahead; a campaign that is gone already is left alone.
     *
     * @param int $versionId
     * @return void
     */
    public function deleteCampaign(int $versionId): void;
}
