<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Editing;

use Hryvinskyi\MegaMenuApi\Api\Data\Editing\FieldChoiceInterface;

/**
 * The choices for block fields in one store view. A stored value can outlive its choice.
 *
 * @api
 */
interface BlockChoicesInterface
{
    /**
     * Enabled CMS blocks, with the store view's own title taking precedence
     *
     * @param int $storeId
     * @return list<FieldChoiceInterface> Identifier and title
     */
    public function cmsBlocks(int $storeId): array;

    /**
     * Product attributes used in layered navigation, without loading their options
     *
     * @param int $storeId
     * @return list<FieldChoiceInterface> Attribute code and store label
     */
    public function filterAttributes(int $storeId): array;
}
