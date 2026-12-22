<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * Why a change to a menu's versions was refused: ending a campaign, or making a version the draft again
 *
 * The set is closed, so whatever shows the refusal can word each reason. The values are stable codes and never
 * change.
 *
 * @api
 */
enum VersionRefusal: string
{
    /**
     * The campaign does not run now: it starts later, it has ended, or it has no dates
     */
    case CampaignNotLive = 'campaign_not_live';

    /**
     * The version is not a regular version: the draft or a campaign cannot become the draft
     */
    case NotRegular = 'not_regular';
}
