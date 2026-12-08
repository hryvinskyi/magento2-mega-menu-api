<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Reference;

use Hryvinskyi\MegaMenuApi\Api\Data\Reference\ReferenceMatchInterface;

/**
 * Creates what a kind of reference answers a search with; the method creates one match from its arguments and
 * computes nothing
 *
 * A kind another module brings takes this and needs no knowledge of what carries a match.
 *
 * @api
 */
interface ReferenceMatchFactoryInterface
{
    /**
     * One thing a search found
     *
     * @param string $kind The code of the kind that found it
     * @param string $label The wording that kind reads under, translated
     * @param array<string,string|int> $reference The reference that links to it, the field naming the kind included
     * @param string $name Its own name in the store view the search was for
     * @param string $path What tells it from another thing of the same name; '' when nothing does
     * @return ReferenceMatchInterface
     */
    public function found(
        string $kind,
        string $label,
        array $reference,
        string $name,
        string $path
    ): ReferenceMatchInterface;
}
