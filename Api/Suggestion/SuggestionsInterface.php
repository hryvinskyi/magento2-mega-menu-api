<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\MegaMenuApi\Api\Suggestion;

use Hryvinskyi\MegaMenuApi\Api\Data\Tree\TreeInterface;
use Hryvinskyi\MegaMenuApi\Api\Exception\StaleDraftException;
use Magento\Framework\Exception\InputException;

/**
 * Request and review changes to a menu. Reviews are scoped to one store view.
 * Pass back the generation, draft revision and opaque campaign base key together for each action.
 * A stale review must be read again. It cannot change a version or record an answer.
 *
 * A suggestion is said in the language of the person who reads it. Beside its reason it may carry its title, the
 * changes it would make one by one, a note, what the two texts of a wording are, and the sentence for once it is
 * accepted. For a shorter title `letters` is its length in words and `longest` whether none in the bar is longer.
 *
 * @phpstan-import-type Status from ProviderInterface
 * @phpstan-type Item array{id:string,kind:'structure'|'title'|'translation',
 *   action:'add'|'move'|'regroup'|'starter'|'title'|'translation',ai:bool,target:string,
 *   current:string,proposed:string,reason:string,location:string,title?:string,note?:string,done?:string,
 *   steps?:list<array{icon:'add'|'edit'|'info'|'remove',text:string}>,
 *   labels?:array{current:string,proposed:string},letters?:string,longest?:bool}
 * @phpstan-type Signals array{from:string,to:string,terms:int,searches:int,clicks:int,categories:int}
 * @phpstan-type State 'idle'|'queued'|'running'|'ready'|'failed'|'stale'
 * @phpstan-type Review array{generation:int,revision:int,baseKey:string,state:State,initial:bool,look:string,
 *   ai:bool,askedAt:?string,accepted:int,rejected:int,signals:Signals,items:list<Item>}
 * @api
 */
interface SuggestionsInterface
{
    /**
     * Active views assigned to the draft, or the active default view for an unplaced draft.
     *
     * An assignment to disabled views alone leaves no eligible view.
     *
     * @param int $menuId
     * @return list<int>
     */
    public function storeIdsOf(int $menuId): array;

    /**
     * Number of current proposals for one eligible view or all eligible views of this menu.
     *
     * @param int $menuId
     * @param int|null $storeId
     * @return int
     */
    public function waiting(int $menuId, ?int $storeId = null): int;

    /**
     * Total awaiting review across all menus and eligible views in a single read.
     *
     * @return int
     */
    public function waitingEverywhere(): int;

    /**
     * Queue work for the menu's views, falling back to the default view for an unplaced menu.
     *
     * @param int $menuId
     * @param bool $initial
     * @return void
     * @throws InputException When disabled or an initial structure cannot be requested
     */
    public function request(int $menuId, bool $initial = false): void;

    /**
     * Whether generation with a provider is enabled and available, and its monthly budget is not spent.
     *
     * @return bool
     */
    public function modelAvailable(): bool;

    /**
     * Read configured provider availability independently of the generation switch.
     *
     * @return Status Local setup independent of the merchant's generation switch
     */
    public function status(): array;

    /**
     * Queue one eligible store view. A repeated pending request shares the same generation.
     *
     * An initial request becomes an ordinary review when the catalogue seed has been replaced.
     *
     * @param int $menuId
     * @param int $storeId
     * @param bool $initial
     * @return void
     */
    public function refresh(int $menuId, int $storeId, bool $initial = false): void;

    /**
     * Read current results and answer counts for the selected view.
     *
     * The initial flag only applies while the draft is still a catalogue seed.
     *
     * @param int $menuId
     * @param int $storeId
     * @return Review Dates are local calendar days. The last provider attempt is in UTC.
     */
    public function review(int $menuId, int $storeId): array;

    /**
     * Compare the current tree with a single proposed change.
     *
     * @param int $menuId
     * @param int $storeId
     * @param int $generation
     * @param int $revision
     * @param string $baseKey
     * @param string $id
     * @return array{before:TreeInterface,after:TreeInterface}
     * @throws StaleDraftException
     */
    public function preview(
        int $menuId,
        int $storeId,
        int $generation,
        int $revision,
        string $baseKey,
        string $id
    ): array;

    /**
     * Save the selected changes together in a draft.
     *
     * @param int $menuId
     * @param int $storeId
     * @param int $generation
     * @param int $revision
     * @param string $baseKey
     * @param list<string> $ids One suggestion or a batch of translations
     * @param string $actor
     * @param string|null $text An edited title for a single wording or translation
     * @return int Saved draft ID, or new undated campaign ID for a regrouping
     * @throws StaleDraftException
     * @throws InputException
     */
    public function accept(
        int $menuId,
        int $storeId,
        int $generation,
        int $revision,
        string $baseKey,
        array $ids,
        string $actor,
        ?string $text = null
    ): int;

    /**
     * Remember the answer without changing a version.
     *
     * @param int $menuId
     * @param int $storeId
     * @param int $generation
     * @param int $revision
     * @param string $baseKey
     * @param string $id
     * @return void
     * @throws StaleDraftException
     */
    public function reject(
        int $menuId,
        int $storeId,
        int $generation,
        int $revision,
        string $baseKey,
        string $id
    ): void;
}
