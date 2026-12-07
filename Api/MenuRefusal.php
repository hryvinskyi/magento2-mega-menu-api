<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api;

/**
 * Why creating, renaming or placing a menu was refused
 *
 * The set is closed, so whatever shows the refusal can word each reason. The values are stable codes and never
 * change.
 *
 * @api
 */
enum MenuRefusal: string
{
    /**
     * The name is empty once trimmed
     */
    case NameMissing = 'name_missing';

    /**
     * The name is longer than a menu's name may be, once trimmed
     */
    case NameTooLong = 'name_too_long';

    /**
     * Another menu has the identifier the name gives
     */
    case IdentifierTaken = 'identifier_taken';

    /**
     * A menu for the header names no store view
     */
    case NoStoreView = 'no_store_view';

    /**
     * A store view does not exist, or is the admin's
     */
    case UnknownStoreView = 'unknown_store_view';

    /**
     * The place is neither the header nor by hand
     */
    case UnknownPlace = 'unknown_place';

    /**
     * No registered seed has the code asked for
     */
    case UnknownSeed = 'unknown_seed';

    /**
     * The menu to copy does not exist
     */
    case UnknownSource = 'unknown_source';
}
