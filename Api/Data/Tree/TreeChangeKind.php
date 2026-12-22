<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Data\Tree;

/**
 * What happened to a part between two trees
 *
 * @api
 */
enum TreeChangeKind: string
{
    /** In the second tree only; a part added with everything inside it is one change */
    case Added = 'added';

    /** In the first tree only; a part removed with everything inside it is one change */
    case Removed = 'removed';

    /** In both trees, under another holder or out of the order its siblings kept */
    case Moved = 'moved';

    /** In both trees, with its kind or its own fields different */
    case Changed = 'changed';
}
