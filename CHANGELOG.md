# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-04

### Added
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
