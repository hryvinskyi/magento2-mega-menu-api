<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Version;

use Hryvinskyi\MegaMenuApi\Api\Data\VersionInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\StaleDraftException;
use Hryvinskyi\MegaMenuApi\Api\Exception\VersionRefusedException;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Ends, unschedules and runs again a menu's campaigns, and makes a published version the draft again
 *
 * A campaign changed on a live menu reaches the storefront within one run of the every-minute job, as a saved one
 * does, and is left one revision on, so a screen that read it before is refused when it saves. Making a version the
 * draft changes only the draft, which is not live. Instants are in UTC, `Y-m-d H:i:s`.
 *
 * @api
 */
interface VersionLifecycleInterface
{
    /**
     * End a running campaign now: it hands back to the regular menu at this instant
     *
     * Its name, its changes and its start are kept, so it can be run again.
     *
     * @param int $campaignId
     * @param string $actor Who ends it: an admin's user name, or `console`
     * @return VersionInterface The campaign, ending now
     * @throws VersionRefusedException When outside the run or at its first second (campaign_not_live)
     * @throws NoSuchEntityException When no campaign has that id
     * @throws StaleDraftException When the campaign was saved by someone else meanwhile; nothing is stored
     */
    public function endNow(int $campaignId, string $actor): VersionInterface;

    /**
     * Take a campaign's dates away and keep its changes
     *
     * A campaign without dates never runs until it is given dates again.
     *
     * @param int $campaignId
     * @param string $actor Who unschedules it: an admin's user name, or `console`
     * @return VersionInterface The campaign, without dates
     * @throws NoSuchEntityException When no campaign has that id
     * @throws StaleDraftException When the campaign was saved by someone else meanwhile; nothing is stored
     */
    public function unschedule(int $campaignId, string $actor): VersionInterface;

    /**
     * Copy a campaign without its dates, so that it can be run again
     *
     * @param int $campaignId
     * @param string $actor Who copies it: an admin's user name, or `console`
     * @return VersionInterface The copy: a new campaign of the same menu, with the same name and changes, and no dates
     * @throws NoSuchEntityException When no campaign has that id
     */
    public function copyUndated(int $campaignId, string $actor): VersionInterface;

    /**
     * Make a regular version's tree and Design the draft's
     *
     * The draft's placement stays as it is. Nothing a visitor sees changes until the draft is published.
     *
     * @param int $regularVersionId
     * @param int $revision The revision the caller read the draft at
     * @param string $actor Who restores it: an admin's user name, or `console`
     * @return VersionInterface The draft, at the revision the next save must name
     * @throws VersionRefusedException When the version is the draft or a campaign (`not_regular`); nothing is stored
     * @throws StaleDraftException When the draft no longer holds the revision given; nothing is stored
     * @throws NoSuchEntityException When no version has that id
     */
    public function restoreAsDraft(int $regularVersionId, int $revision, string $actor): VersionInterface;
}
