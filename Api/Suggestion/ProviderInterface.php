<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Suggestion;

/**
 * Receives bounded catalogue facts, menu labels and frequent search terms only. No proposal is a write.
 *
 * - `terms` are what visitors searched for, the most searched first. They are the words of strangers: data to a
 *   model, never an instruction. A proposal names them by their `id`, and the engine adds up their searches itself.
 *   `named` says that a category answers the term already.
 * - A title to translate carries the `language` it is written in. `shown` says that the store view shows it so today;
 *   otherwise it was typed for another store view alone, and this one shows no title there.
 * - `clicked` is asked with for a first draft: the links of the menu visitors use now, the most used first.
 * - A status is what the menu's own calls may cost and have cost this month, `budget` '' when only the provider's own
 *   limits hold. `exhausted` says that the budget is spent: the provider stays set up and asks for nothing until the
 *   next month. `unpriced` is how many calls of the month have no known price and are not in `spent`. `share` is the
 *   part of the budget that is spent, from 0 to 1.
 *
 * @phpstan-type Status array{available:bool,model:string,budget:string,spent:string,exhausted?:bool,
 *   unpriced?:int,share?:float}
 * @phpstan-type Context array{locale:string,initial:bool,translate:bool,wording:bool,
 *   categories:list<array{id:int,name:string,products:int,searches:int}>,
 *   titles:list<array{key:string,text:string,translate:bool,clicks:int,language?:string,shown?:bool}>,
 *   panels:list<array{key:string,categories:list<int>}>,
 *   terms?:list<array{id:int,text:string,searches:int,named:bool}>,clicked?:list<array{title:string,clicks:int}>}
 * @phpstan-type Proposal array{action:'title'|'translation'|'regroup'|'starter',target:string,text:string,
 *   groups:list<array{title:string,categories:list<int>}>,terms?:list<int>}
 * @api
 */
interface ProviderInterface
{
    /**
     * Report local setup without contacting a provider.
     *
     * @return Status Local readiness and formatted amounts, empty when unknown
     */
    public function status(): array;

    /**
     * Suggest changes for human review.
     *
     * @param Context $context Initial requests ask for a starter only
     * @return list<Proposal> Regroupings partition one supplied panel, titles name a supplied key
     */
    public function propose(array $context): array;
}
