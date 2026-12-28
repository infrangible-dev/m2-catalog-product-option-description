# Changelog

## 2.0.0

### Breaking changes

- Requires Magento 2.4.6 or newer and PHP 8.1 or newer. Older versions of Magento and PHP 7.1 to 8.0 are no longer
  supported; use version 1.x for these.
- Requires `infrangible/m2-catalog-product-option-wrapper` 2.0, `infrangible/m2-foundation` 3.0 and
  `infrangible/m2-core` 5.0.
- A store view only keeps its own texts if they differ from the default ones; otherwise, it follows later changes of the
  default. Version 1 stored a copy of all texts when a product was saved in a store view. These copies stay until the
  product is saved in the store view again.
- An empty short description of a value in a store view hides the default text there. Version 1 showed the default text.
- The text above the options is part of the template, and no longer added by the script. The configuration of the script
  only contains the options.

### Fixed

- Images and other placeholders of the editor did not work in the text above the options.
- Checkboxes only showed the description of the value that was clicked last, and none after it was deselected, although
  others were still selected. Multiple selects showed none if several values were selected.
- Descriptions of selected values were missing when a product in the cart was edited.
- Duplicated products lost the short descriptions.
- The short descriptions were deleted if other code saved options without them.
- Short descriptions were only saved in the admin, but not by other code, for example by imports.
- In shops with a table prefix, the module used the names of the tables without the prefix.
- `composer.json` did not require `fewedev/base`, `infrangible/m2-core`, `infrangible/m2-foundation` and the used
  Magento modules.

### Changed

- The tables are declared in `db_schema.xml` and allow one entry per option or value and store view. The texts are kept.

### Added

- Translations into 24 languages and regions.
- Unit tests.
