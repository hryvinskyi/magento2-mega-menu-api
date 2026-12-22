<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Rule;

use Hryvinskyi\MegaMenuApi\Api\Data\Visit\VisitInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\InvalidRuleException;

/**
 * Tries a display rule that need not be saved anywhere yet: whether it holds for a visit, and on which days its
 * answer can change
 *
 * The answer is the storefront's: a part whose rule holds for a visit is shown to that visit, and a part whose rule
 * does not hold is left out. A rule is given in the stored form a menu's document embeds, already decoded.
 *
 * @api
 */
interface RuleTryingInterface
{
    /**
     * Whether the rule holds for the visit
     *
     * A condition with no operator or no value yet is passed over, and so is a condition about a fact the visit does
     * not give (the page, for a visit of no particular page); a rule in which nothing counts holds.
     *
     * @param array<array-key,mixed> $rule
     * @param VisitInterface $visit
     * @return bool
     * @throws InvalidRuleException When the rule does not read as one about a visit
     */
    public function holds(array $rule, VisitInterface $visit): bool;

    /**
     * The days on which the rule's answer can change, each the first day it can answer differently from the day before
     *
     * For a date condition on day D: "on or after" and "before" change on D; "on or before" and "after" on the day
     * after D; "is" on both. A rule without a date condition changes on no day.
     *
     * @param array<array-key,mixed> $rule
     * @return list<string> `Y-m-d`, each once, in calendar order
     * @throws InvalidRuleException When the rule does not read as one about a visit
     */
    public function changeDays(array $rule): array;

    /**
     * The values the rule compares one fact with
     *
     * Only complete conditions count, at any depth of the rule; a value named twice is listed once, where it is
     * first named.
     *
     * @param array<array-key,mixed> $rule
     * @param string $fact The fact's code, such as `category_page`
     * @return list<string> In the order the rule names them
     * @throws InvalidRuleException When the rule does not read as one about a visit
     */
    public function valuesNamed(array $rule, string $fact): array;
}
