# Mega menu contracts for Magento 2

The contracts of the mega menu: menus and where they are placed, their versions and schedule, the stored tree, the written menu a storefront prints, the visit that display rules are asked about, export and import, the settings, the registries a theme module fills, and what an editor of a menu needs: what each kind says about itself, a search over what a menu can link to, the draft read whole, a category group as a screen reads it, and the address of the draft's preview. It holds interfaces, enums and exceptions only. The mega menu engine implements them (`hryvinskyi/magento2-mega-menu-pack` installs it); a module that reads a menu, adds a block kind or a theme family, or builds an admin page on menus depends on this package.

## The model

- **A menu** is a named navigation with an identifier (`main-menu`), a place (`header`, or `manual` for a widget or a layout block), the store views it serves and its Design defaults.
- **A part** is a node of a menu's tree with an identifier that stays the same from version to version: an item, a category group, a column, a block.
- **A version** is *regular* (numbered, published, never edited), *draft* (the working copy, at most one per menu) or *campaign* (a named list of changes laid over the regular menu, with a start and an end).
- **The live version at an instant** is the campaign that started latest among those running, otherwise the regular version in effect.
- **The written menu** is a menu's live tree answered from the catalogue for one store view: names, addresses, the entries of category groups and figures. It is stored, and a page prints it without asking the catalogue.
- **A visit** is what the server knows of a page view: the customer group, the store's date and what the page is. A **display rule** is a condition over a visit on a part. A part whose rule fails is not written into the page at all.
- **A variant** is the set of parts a class of visits is not shown. Visits with the same variant share one cached copy.
- **A description** is what a kind of part, a shape of submenu or a kind of reference says about itself so that a screen can edit it: its fields, each with a type from a closed set, where it may stand, what it holds and what a new one starts with. A screen that reads descriptions carries no list of kinds.
- **A revision** counts how many times a version's tree was stored. A save of a draft names the revision it read, so of two people editing one menu the second is told rather than overwriting the first.
- **A preview** is the storefront's own render of a menu's saved draft for one store view, at an address that is signed with the installation's key and has an end to its life.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.x. The family is built and tested on 2.4.9.
- PHP 8.1 to 8.5.
- `magento/framework`.

## Installation

Run from the Magento root. A module that uses the contracts requires this package; `hryvinskyi/magento2-mega-menu-pack` installs it with the rest of the mega menu.

```bash
composer require hryvinskyi/magento2-mega-menu-api
bin/magento module:enable Hryvinskyi_MegaMenuApi
bin/magento setup:upgrade
bin/magento setup:di:compile  # production mode only
bin/magento cache:flush
```

Verify: `bin/magento module:status Hryvinskyi_MegaMenuApi` prints `Hryvinskyi_MegaMenuApi : Module is enabled`.

Nothing implements the contracts until the engine is installed.

## Configuration

None.

## Contracts

Every interface, enum and exception here is `@api`, in the namespace `Hryvinskyi\MegaMenuApi\Api`. The ones marked *extension point* are the members of a pool a module fills (see below).

A contract holds the methods of one role, so a class asks for what it calls and nothing wider: the settings of one group (`Api\Config\…`), one value of a written menu (`Api\Written\…`), one role of a reference kind (`Api\Reference\…`), reading or editing the versions of a menu (`Api\Version\…`).

### Menus

| Contract | Does |
|---|---|
| `MenuRepositoryInterface` | `get($menuId)`, `getByCode($code)`, `getList()`. Reads only. |
| `MenuManagementInterface` | `create(NewMenuInterface, $actor)`, `rename`, `duplicate`, `place($menuId, $place, $storeIds, $actor)`, `delete`. Every change records the actor and the time. Creating, renaming and duplicating change nothing a storefront shows. Throws `Exception\MenuRefusedException`, whose `MenuRefusal` reason is one of `name_missing`, `name_too_long`, `identifier_taken`, `no_store_view`, `unknown_store_view`, `unknown_place`, `unknown_seed`, `unknown_source`. |
| `NewMenuFactoryInterface` | Creates the request for a new menu from its parts. Checks nothing. |
| `MenuSeedInterface` | *Extension point.* What a new menu's draft starts from: `getCode()`, `getLabel()`, `seed(NewMenuInterface): TreeInterface`. |
| `MenuSeedsInterface` | The registered seeds, for whoever offers the choice. |
| `HeaderPlacementInterface` | `menuIdOf($storeId)` and `storeIdsOf($menuId)`: which menu the header of a store view shows (one per store view). |
| `Data\MenuInterface`, `Data\NewMenuInterface`, `Data\MenuDesignInterface` | A menu, the request to create one, and a menu's Design: alignment, capitals, the breakpoint its bar starts at for each breakpoint set, what opens a submenu, the animation, the phone behaviour, when pictures load, when submenus load. |

### Versions and the schedule

| Contract | Does |
|---|---|
| `Version\MenuVersionsInterface` | `get`, `draftOf`, `unpublishedChanges`, `listOf`. Reads the versions of a menu. |
| `Version\VersionEditingInterface` | `saveDraft($menuId, TreeInterface, $actor, $revision = null)`, `saveCampaign`, `deleteCampaign`. Keeps the draft of a menu and its campaigns. A save made against the revision the draft was read at is refused when the draft no longer holds it (`Exception\StaleDraftException`), so of two people editing one menu the second is told rather than overwriting the first; the check and the write happen with the menu's row locked inside one transaction. A caller with no revision to name passes none and replaces the draft as it stands. |
| `PublishingInterface` | `publish($menuId, $actor, $note)`: the draft becomes the next regular version. Throws `Exception\NothingToPublishException` when the draft does not differ from what is live. A menu never published is published even when its draft is empty. |
| `ScheduleInterface` | `liveAt`, `liveTreeAt`, `nextSwitchAfter`, `upcoming`. Instants are UTC, `Y-m-d H:i:s`. |
| `ScheduledWorkInterface` | `lastRunAt()`: when the engine's scheduled pass last ended, or null before its first run. |
| `Data\VersionInterface`, `Data\SwitchInterface` | A version (`KIND_REGULAR`, `KIND_DRAFT`, `KIND_CAMPAIGN`) and an instant at which what is live changes. `getRevision()` counts how many times the version's tree has been stored — 1 once it was stored, one more on each replacement — and a save of a draft is made against it. |

### The tree

| Contract | Does |
|---|---|
| `TreeParserInterface` | `parse` and `print` for a tree, `parseChanges` and `printChanges` for a campaign's changes. Reading is strict: a field a kind does not declare is refused with its place (`Exception\InvalidTreeException::getPath()`). |
| `TreeDiffInterface`, `TreeChangesInterface` | `between($from, $to)`: the difference between two trees, part by part. `apply($tree, $changes)`: a campaign's changes laid over a tree. |
| `Data\Tree\TreeInterface`, `PartInterface`, `ValuesInterface`, `ChangeInterface`, `DifferenceInterface` | The tree, its parts, a part's typed fields, one change of a campaign and a difference. |
| `Tree\PartKindInterface` | What the parser asks of the kind of a part: the order of its fields, where it may stand (`checkPlace`), the place of its children (`placeOfChildren`), whether it holds parts, and whether its fields are right (`check`). |
| `Tree\StructuralKindInterface` | *Extension point.* A kind that gives a menu its shape — an item, a column, a link, a category group among the links. It extends `PartKindInterface` and adds `getCode()` and `describe()`. |
| `Tree\SubmenuStructureInterface` | *Extension point.* One shape of what opens under an item, for one value of the item's `sub` field: `getCode()`, `opensIn($place, $depth)`, `placeOfChildren()`, `getRequiredFields()` and `describe()`. |
| `Tree\Place` | Enum of the five places a part stands in: `top` (the bar), `dropdown`, `panel`, `column` and `block`. |

### The written menu

| Contract | Does |
|---|---|
| `WrittenMenuProviderInterface` | `headOfHeader`, `headOfCode`, `writtenHeadOfCode`, `menuOf`. What a page that prints a menu reads: the head first, which is enough to choose a cached copy, and the menu only when it prints it. `headOfHeader` and `headOfCode` write a menu that should be written for the store view and is not; `writtenHeadOfCode` finds only a menu already written and never writes one. |
| `MenuWriterInterface` | `write($menuId, $storeId)`, `writeAll()`. A menu is written when something it shows changes, not when a page asks. |
| `WrittenMenuLookupInterface` | `writtenMenuOf($menuId, $storeId)`: the written menu stored for a menu and a store view, or null when there is none. For whoever looks at a menu without serving it: nothing is written and no cached page is thrown away, however often it is asked. |
| `DraftBarInterface` | `barOf($menuId, $storeId)`: the entries of the bar of a menu's draft, as a store view would show it, without what opens under them. Nothing is stored and no cached page is thrown away. |
| `DraftMenuInterface` | `menuOf($menuId, $storeId)`: the whole menu of a menu's draft, written for a store view as the live menu is — names, addresses, the entries of category groups, filter values and figures — and handed back in memory. Nothing is stored and no cached page is thrown away; it costs what a page of the storefront costs, so it is for a screen that shows one menu. |
| `Preview\PreviewAddressInterface` | `urlOf($menuId, $storeId, $editorOrigin)`: the signed address at which a module that renders drafts shows the saved draft of a menu, and where the render tells the page that frames it what a visitor did. Writing an address reads and writes no menu. Only the module that owns the render implements it. |
| `MenuCacheTagsInterface` | `ofMenu`, `ofSubmenus`, `ofHeader`: the cache tags of a menu's own. |
| `Written\LinkFactoryInterface`, `PictureFactoryInterface`, `EntryFactoryInterface`, `SubmenuFactoryInterface`, `TabFactoryInterface`, `ColumnFactoryInterface`, `BlockFactoryInterface` | One factory per value of a written menu: `link`, `picture`, `entry`, `dropdown`/`panel`/`tabs`, `tab`, `column`, `block`. A block kind asks for the factories of the values it builds. Each method only creates one value from its arguments. |
| `Data\Written\*` | `WrittenHeadInterface`, `WrittenMenuInterface`, `WrittenEntryInterface`, `WrittenSubmenuInterface` (kinds `dropdown`, `panel`, `tabs`), `WrittenTabInterface`, `WrittenColumnInterface`, `WrittenBlockInterface`, `WrittenLinkInterface`, `WrittenPictureInterface`. |

### Visits and display rules

| Contract | Does |
|---|---|
| `VisitFactoryInterface` | `forPage(...)` and `forNoPage(...)`: the visit rules are asked about. |
| `MenuForVisitInterface` | `variantOf($head, $visit)` and `prepare($menu, $variant)`: applies the display rules. |
| `VisitFactInterface` | *Extension point.* Something a rule can ask about a visit: `getCode()`, `getLabel()`, `isAboutPage()`, `getOperators()`, `valuesFor($visit)`. |
| `PageTypesInterface` | The types of page a rule can ask about: `all()` and `ofAction($fullActionName)`. |
| `Data\Visit\VisitInterface`, `VariantInterface` | A visit and a variant. |

### Resolving references and writing blocks

| Contract | Does |
|---|---|
| `LinkKindInterface` | *Extension point.* A kind of reference of the tree, named by the `k` field. It extends the three roles below and adds `getCode()` and `describe()`; a kind implements this one. |
| `Reference\ReferenceSearchInterface` | A role a kind of reference may take on beside `LinkKindInterface`: `find(ReferenceQueryInterface)` looks for the things of the shop that references of the kind name, in one store view, at most as many as the query allows. A kind that names nothing a person could look for does not implement it and is never asked. |
| `Reference\ReferenceMatchFactoryInterface` | `found($kind, $label, $reference, $name, $path)`: what a kind answers a search with. |
| `LinkSearchInterface` | `find($words, $storeId, $page, $perPage)`: one page of everything a menu can link to, asked of every kind that can search; a page says whether another follows, and blank words find nothing. A kind another module brings is searched without a screen changing. |
| `Reference\ReferenceCheckInterface` | `check($reference, $path)`: what the tree's parser asks of a reference of one kind. |
| `Reference\ReferenceResolverInterface` | `resolve($reference, $context)`: what a reference of one kind is in one store view, which is what writing a menu needs. |
| `Reference\PortableReferenceInterface` | `export`, `import`, `nameOf`, `addressOf`: how a reference of one kind travels to another shop. |
| `BlockKindInterface` | *Extension point.* A kind of block of a panel: `getCode`, `check`, `getOptionalReferences`, `describe` and `write`. |
| `ProductSourceInterface` | *Extension point.* A way of choosing the products a products block shows: `getCode()`, `getLabel()`, `productIds($context, $categoryId, $limit)`. |
| `Data\Written\ResolvedLinkInterface`, `WriteContextInterface` | What a reference turned out to be in one store view, and the facts of one write. |
| `Data\Reference\ReferenceQueryInterface`, `ReferenceMatchInterface`, `ReferenceMatchesInterface` | What a kind is asked to look for (the words, the store view, a limit), one thing it found (its kind, wording, the reference ready to write into a tree, its name and what tells it from another of that name), and one page of matches with whether another follows. |

### Editing a menu

What a screen that edits a menu reads, so that it knows no kind by name.

| Contract | Does |
|---|---|
| `Editing\KindDescriptionsInterface` | `parts()`, `submenus()` and `references()`: what every kind of part, shape of submenu and kind of reference the shop has says about itself. A kind that describes itself as nothing is left out, and a screen shows a part of it without a form and keeps every field of it. |
| `Editing\KindDescriptionFactoryInterface` | `kind()`, `block()`, `submenu()` and `referenceKind()`: what a kind builds its description with. |
| `Editing\FieldDescriptionFactoryInterface` | One method for each type of field: `text`, `flag`, `number`, `choice` (with `option`), `titles`, `reference`, `rule`, `screens`, `widths`, `record` and `records`. |
| `Editing\CategoryGroupViewInterface` | `of($menuId, $partId, $storeId)`: every subcategory a category group of the draft considers in one store view, each with the title the menu prints, the title typed for it, its badge and the rule that leaves it out. |
| `Editing\CategoryGroupConversionInterface` | `linksOf($menuId, $partId, $storeId)`: the block of links a category group becomes when it is cut loose from the catalogue, as a part with no identifiers. Nothing is stored. |
| `Data\Editing\KindDescriptionInterface`, `SubmenuDescriptionInterface`, `ReferenceDescriptionInterface`, `FieldDescriptionInterface`, `FieldChoiceInterface` | The descriptions: fields, places, the place of what a part holds, starting values, the kinds a new part holds, the limits of a field and the values it offers. |
| `Data\Editing\FieldType` | Enum of the closed set of field types: `text`, `flag`, `number`, `choice`, `titles`, `reference`, `rule`, `screens`, `widths`, `record`, `records`. |
| `Data\Editing\NewPartInterface`, `CategoryGroupEntryInterface`, `LeftOutReason` | A part worked out for a screen to put into a tree, one subcategory of a group, and why a group leaves one out (`notInMenus`, `nothingToBuy`, `leftOutByHand`, `hasItemOfItsOwn`, `beyondTheLimit`). |

### Theme families and script adapters

Registries the storefront modules fill. The admin reads them through these contracts, so it depends on no storefront module.

| Contract | Does |
|---|---|
| `Storefront\ThemeFamilyInterface` | *Extension point.* A family of themes that share breakpoints and a way of running scripts: `getCode()`, `getLabel()`, `matches(ThemeInterface)`, `getBreakpoints()`, `getBarFrom()`, `getDefaultAdapter()`. |
| `Storefront\ThemeFamiliesInterface` | `ofStore($storeId)` and `all()`: the family a store view's theme belongs to. |
| `Storefront\ScriptAdapterInterface` | *Extension point.* A script that opens and closes the menu: `getCode()`, `getLabel()`. |
| `Storefront\ScriptAdaptersInterface` | `ofStore($storeId)` and `all()`. The setting's value `auto` (`WHAT_THE_THEME_USES`) is the default adapter of the store view's family. |

### Export and import

| Contract | Does |
|---|---|
| `MenuExportInterface` | `export($menuIds): string` (JSON) and `fileName($menuIds)`. |
| `MenuImportInterface` | `preview($json)` writes nothing; `import($json, $choices, $actor)` creates the menus as drafts. `MAX_BYTES` is the largest file read. Throws `Exception\NotAMenuExportException` (carries the name of the first member) and `Exception\InvalidExportException` (carries the place of the fault in the file). |
| `MissingLinkChoice` | What an import does with a link to something this shop does not have: `leave_out` or `keep_address`. |
| `Data\Transfer\ImportPreviewInterface`, `ImportedMenuInterface`, `MissingLinkInterface`, `ArrivedMenuInterface` | What a file holds, one menu of it, a link to something missing, and a menu as it arrived. |

### Settings

One contract per group of settings, each with the configuration paths of its own settings as constants (the engine's README lists every path, scope and default).

| Contract | Reads |
|---|---|
| `Config\MenuSwitchInterface` | `isEnabled($storeId)`: whether the mega menu takes the place of the theme's own menu. |
| `Config\MenuScriptInterface` | `getAdapter($storeId)`, `getHoverDelay($storeId)`: the script adapter, and how long the pointer rests on an item before its submenu opens. |
| `Config\MenuLoadingInterface` | `getPictures($storeId)`, `getSubmenus($storeId)`: when a panel's pictures and the submenus reach the browser. |
| `Config\LeftOutLinksInterface` | `respectsIncludeInMenu()`, `leavesOutUnavailable()`, `leavesOutEmpty()`: what the shop leaves out of what it writes. |
| `Config\VersionKeepingInterface` | `getKeptVersions()`: how many replaced regular versions of a menu are kept. |
| `Config\MenuLoggingInterface` | `isLogEnabled()`: whether publishing and switching are written to the module's log. |

## Writing against the contracts

The thrower of a refusal writes the phrase (for a log or the console); whoever shows a refusal to a person words it from the reason, the path or the first member. A kind of block, a structural kind, a shape of submenu and a kind of reference also answer `describe()`, which is what lets a screen edit it without knowing it; the words of a description are the owning module's, translated. A module that adds a kind, a source, a seed, a fact, a family or an adapter implements the interface above and adds it to the pool in its **global** `etc/di.xml`; the engine's README (extension points) and the storefront module's README give the pool class and argument of each.

## Limits

- **Contracts only.** Nothing here works until the engine is installed and enabled.

## Versioning

The package follows [Semantic Versioning](https://semver.org/spec/v2.0.0.html). What changed in each version is in [CHANGELOG.md](CHANGELOG.md).

## Tests

The package holds no behaviour and no test of its own; the engine's tests exercise the contracts. Static analysis, run from the Magento root: `vendor/bin/phpstan analyse -c app/code/Hryvinskyi/MegaMenuApi/phpstan.neon.dist` and `vendor/bin/phpcs --standard=app/code/Hryvinskyi/MegaMenuApi/phpcs.xml.dist app/code/Hryvinskyi/MegaMenuApi`. The package's `phpstan.neon.dist` already sets level 10, which needs PHPStan 2.x: PHPStan 1.x has no level 10 and stops with `Level config file … config.level10.neon was not found`.

## Translations

None: the package has no text of its own. A refusal is worded by whoever shows it.
