<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Rule;

use Hryvinskyi\MegaMenuApi\Api\VisitFactInterface;

/**
 * The facts a display rule may ask about a visit: the vocabulary every rule is written in
 *
 * A module adds a fact by contributing a VisitFactInterface to the engine's pool of facts.
 *
 * @api
 */
interface VisitFactsInterface
{
    /**
     * Get every fact, each once
     *
     * @return list<VisitFactInterface>
     */
    public function all(): array;

    /**
     * Whether a fact has this code
     *
     * @param string $code
     * @return bool
     */
    public function has(string $code): bool;
}
