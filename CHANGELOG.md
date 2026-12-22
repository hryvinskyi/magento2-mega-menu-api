# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added
- `PublishingOutlookInterface`: `headersTakenBy()` names the headers that change hands once a menu is published, and
  `movesMenu()` tells whether publishing moves the menu, which includes taking back a header another menu holds.
- `Reference\SwitchedOffInterface`: since when a page or a category a menu may link to is switched off.
- Publish contracts for click reporting, daily version history, model proposals and review of suggestions by store view.
- `Click\OpeningRecorderInterface` and `Click\OpeningReportInterface`: how often each submenu of the bar was opened and
  followed by a click inside it. `Click\ClickSwitchInterface`: since when a store view does not count.
- `Suggestion\SearchRecorderInterface` and `Suggestion\SearchSwitchInterface`: count what a visitor searched for, and whether
  a store view counts it. `Suggestion\WaitingSuggestionsInterface`: how many suggestions wait in each store view.
- A suggestion carries its title, its reason, the steps it takes and what is said once it is added. A provider's status
  may tell the part of its budget that is spent.
- The preview protocol's messages `figures` and `barItemPicked`, which show numbers on the menu in the preview frame.
- `Suggestion\FirstDraftStateInterface`: where a proposal asked for as a menu's first draft stands.
- `Storefront\ContrastInterface`: the contrast of two colours, and the least that text of a menu needs.
- `Data\Transfer\MissingLinkInterface` tells what is best done with the link, what goes with it when it is left out, and the
  parts that hold it (`getSuggestedChoice()`, `takesSubmenu()`, `takesBlock()`, `getHolders()`).
- The set of a part's icon: `Data\Written\WrittenDesignInterface::getIconSet()`, empty for one of the menu's own icons,
  given to `Written\DesignFactoryInterface`. `Editing\PartIconsInterface` lists the menu's own icons.
- `MenuImportInterface::import()` takes `$withDates`, and `Data\Transfer\ImportedMenuInterface::getDatedCampaigns()` names
  the campaigns a file gives dates.
- `Check\WrittenMenuCheckInterface` and `Check\WrittenMenuChecksInterface`: checks of a menu as its store views show it,
  given the menus already written.

## [1.0.0] - 2026-12-04

### Added
- `Preview\KeptDraftsInterface`: a draft on an editor's screen kept for the preview for fifteen minutes under a
  random token, read again for its own menu only, and replaced by the next keep of the same screen; and
  `Preview\KeptDraftMenuInterface`, the whole menu of a kept draft for a store view.
- Contracts for menus (`MenuRepositoryInterface`, `MenuManagementInterface`, `NewMenuFactoryInterface`,
  `MenuSeedInterface`, `MenuSeedsInterface`, `HeaderPlacementInterface`), their refusals (`MenuRefusal`,
  `MenuRefusedException`) and the data they carry (`MenuInterface`, `NewMenuInterface`, `MenuDesignInterface`).
- Contracts for versions, publishing and the schedule (`Version\MenuVersionsInterface`,
  `Version\VersionEditingInterface`, `PublishingInterface`, `ScheduleInterface`, `ScheduledWorkInterface`,
  `VersionInterface`, `SwitchInterface`).
- Contracts for the stored tree (`TreeParserInterface`, `TreeDiffInterface`, `TreeChangesInterface`, `TreeInterface`,
  `PartInterface`, `ValuesInterface`, `ChangeInterface`, `DifferenceInterface`, `InvalidTreeException`).
- Contracts for the written menu (`WrittenMenuProviderInterface`, `WrittenMenuLookupInterface`,
  `DraftBarInterface`, `MenuWriterInterface`, `MenuCacheTagsInterface`, a factory contract for each value of a
  written menu under `Written\` and the `Data\Written` values).
- Contracts for the visit and the display rules (`VisitFactoryInterface`, `MenuForVisitInterface`,
  `VisitFactInterface`, `PageTypesInterface`, `VisitInterface`, `VariantInterface`).
- Extension points for resolving references and writing blocks: `LinkKindInterface` with the roles it extends
  (`Reference\ReferenceCheckInterface`, `Reference\ReferenceResolverInterface`,
  `Reference\PortableReferenceInterface`), `BlockKindInterface`, `ProductSourceInterface`.
- Registries for storefront modules: `ThemeFamilyInterface`, `ThemeFamiliesInterface`, `ScriptAdapterInterface`,
  `ScriptAdaptersInterface`.
- Contracts for export and import (`MenuExportInterface`, `MenuImportInterface`, `MissingLinkChoice`, the preview and
  arrival data, `NotAMenuExportException`, `InvalidExportException`).
- A contract per group of the module's settings, each with its own configuration paths: `Config\MenuSwitchInterface`,
  `Config\MenuScriptInterface`, `Config\MenuLoadingInterface`, `Config\LeftOutLinksInterface`,
  `Config\VersionKeepingInterface`, `Config\MenuLoggingInterface`.
- Composer suggests `hryvinskyi/magento2-mega-menu`.
- `Data\Preview\PreviewVisitInterface` and `Preview\PreviewVisitFactoryInterface`: the visit a preview address may
  name (customer group, day, page type, category, CMS page). `PreviewAddressInterface::urlOf()` takes one and refuses
  a visit no page view could be with `Exception\InvalidPreviewVisitException`, which names the fact it refused.
- `VisitFactoryInterface::forPage()` and `forNoPage()` take a day, the store's today when none is given.
- `VariantInterface::getHidden()`: the parts a variant leaves out, sorted.
- A part's own design: `Data\Editing\FieldType` gains `Colour`, `Icon` and `Picture`;
  `KindDescriptionInterface::getDesignFields()` lists the fields of a kind's own design, and
  `FieldDescriptionInterface::getShownWhen()` returns the `Data\Editing\FieldConditionInterface` under which a screen
  shows a field. `FieldDescriptionFactoryInterface` gains `colour()`, `icon()`, `picture()` and `condition()`, every
  field method takes a last `$shownWhen`, and `KindDescriptionFactoryInterface::kind()` and `block()` take
  `$designFields` last. `Editing\PartIconsInterface` lists the icons a part may show beside its title.
- What an item given a submenu starts with: `SubmenuDescriptionInterface::getStartingParts()` lists
  `Data\Editing\StartingPartInterface` parts, each with the fields it starts with and the parts inside it, made through
  `KindDescriptionFactoryInterface::startingPart()`.
- The written design of an entry, a column and a block: `Data\Written\WrittenDesignInterface`, made through
  `Written\DesignFactoryInterface`, returned by `getDesign()` of each. `EntryFactoryInterface::entry()`,
  `ColumnFactoryInterface::column()` and `BlockFactoryInterface::block()` take it as a last argument they require,
  and take every argument before it without a default.
- `Storefront\ThemeFamilyInterface::getColours()`: the ink, bar, panel, soft and accent colours a family's themes draw
  a menu with when nothing sets them.
- `Version\MenuVersionsInterface::regularInEffect()`: the regular version a menu shows now, null for a menu never
  published.
- `Rule\RuleTryingInterface::valuesNamed()`: the values a display rule compares one fact with.
- `WrittenHeadInterface::getStylesHash()`, the hash of what a menu's stylesheet prints, empty when there is nothing,
  and `MenuCacheTagsInterface::ofStyles()`, the cache tag of that stylesheet.
- `Tree\TreeChangeListInterface::between()`: the changes between two trees as data (`Data\Tree\TreeChangeInterface`,
  of a `Data\Tree\TreeChangeKind`: added, removed, moved or changed), each with its part, its holder, its place
  among its siblings and, for a changed part, every field that differs with its stored value before and after
  (`Data\Tree\FieldChangeInterface`). `Menu\DesignChangeListInterface::between()` lists the fields that differ
  between two Designs the same way.
- Checks of a menu's draft: `Check\MenuCheckInterface`, which a module adds to the pool of
  `Check\MenuChecksInterface`; the subject they look at, `Data\Check\CheckSubjectInterface` (the menu, the draft,
  the token it is kept under for the preview, the store views), made through `Check\CheckSubjectFactoryInterface`; the findings they make,
  `Data\Check\FindingInterface` with the tones of `Data\Check\FindingTone` (`error`, `warn`, `ok`), made through
  `Check\FindingFactoryInterface`.
- `Storefront\ThemeFamilyInterface::getBarType()`: the family's `Data\Storefront\BarTypeInterface`, the font and
  the measures its storefront draws the bar with (font family and file, weights, sizes and letter-spacings typed and
  in capitals, the gap, the marks and controls after a title, a badge's measures, the largest width and the side
  room), so a screen can measure a bar without the storefront.
- `Version\PublishingScheduleInterface`: publish a menu's draft at a set time, cancel the publish that waits, and
  read it. `Exception\PublishRefusedException` carries why a publish was refused, one of `PublishRefusal`
  (`time_not_ahead`, `nothing_to_publish`); `Exception\NothingToPublishException` is one of them.
- `Config\AddressCheckingInterface`: whether the addresses outside the shop that the menus link to are checked once a
  night (`hryvinskyi_mega_menu/checks/addresses`).
- `Editing\LinkedThingsInterface` with `Data\Editing\LinkedThingInterface`: what each reference of a draft leads to in
  a store view — its name, its address and, for a category, how many products it holds.
  `Editing\PictureFilesInterface` with `Data\Editing\PictureFileInterface`: the size and weight of a picture of the
  media gallery a menu may show. The field type `shownPicture` (a picture with the size it is shown at) and
  `FieldDescriptionInterface::getFallbackField()`, the reference whose thing an empty title shows.
- `Reference\CatalogueListInterface::of($storeId)`: the categories below a store view's root category in tree order
  (`Data\Reference\CatalogueCategoryInterface`: id, parent, depth, name in the view, whether the view names it in
  its own words, address, product count, switched on or off) and the CMS pages it can show
  (`Data\Reference\CataloguePageInterface`: identifier, title, address, switched on or off), in
  `Data\Reference\CatalogueInterface`.
- `Product\ProductsRightNowInterface::of($menuId, $storeId, $source, $categoryId, $count)`: the products a products
  block of a menu's draft would show today in a store view (`Data\Product\ProductGlimpseInterface`: id, name,
  address, picture), in `Data\Product\RightNowInterface`; a source no module brings answers no products and
  `Product\RightNowRefusal::UnknownSource` (`unknown_source`).
- The preview protocol, `frontend/preview-protocol/src/protocol.ts`: the messages between the editor and the preview
  frame, both ways, with a builder for each and a reader for each direction. Shipped as source, which the editor's and
  the storefront's browser builds bundle.
