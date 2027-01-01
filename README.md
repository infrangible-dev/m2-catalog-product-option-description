# Infrangible Catalog Product Option Description

Explains the custom options of a product with short descriptions, which change with the selection of the customer, and
with a text above all options.

## Features

- A short description for each option, which is shown below its title.
- A short description for each value of drop-downs, multiple selects, radio buttons and checkboxes. It replaces the
  description of the option while the value is selected. If several values are selected, all their descriptions are
  shown.
- A text above all options of a product, with images and formatting.
- All texts can be different for each store view.

## Configuration

Open a product in the admin.

- **Short Description** in the section "Customizable Options": the texts of the options and their values. They can
  contain HTML.
- **Options Description**: the text above all options. The product attribute is in all attribute sets.

Select a store view to enter other texts for it. A store view uses the default text until it has a different one. An
empty text in a store view hides the default text there.

There are no settings.

## Hyvä

For stores with a Hyvä theme, install
[Infrangible Catalog Product Option Description Hyvä](https://www.infrangible.dev/modules/catalog-product-option-description-hyva)
(`infrangible/m2-catalog-product-option-description-hyva`) as well.

## Requirements

- Magento Open Source or Adobe Commerce 2.4.6 or newer
- PHP 8.1 or newer

## Installation

```bash
composer require infrangible/m2-catalog-product-option-description
bin/magento module:enable Infrangible_CatalogProductOptionDescription
bin/magento setup:upgrade
```

In production mode, also run `bin/magento setup:di:compile` and `bin/magento setup:static-content:deploy`.

## License

Infrangible Catalog Product Option Description is licensed under the MIT License - see the LICENSE file for details.
