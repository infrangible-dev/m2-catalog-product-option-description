<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionDescription\Setup\Patch\Data;

use Magento\Catalog\Model\Product;
use Magento\Catalog\Setup\CategorySetupFactory;
use Magento\Eav\Model\Entity\Attribute\ScopedAttributeInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\DataPatchInterface;
use Magento\Framework\Validator\ValidateException;

/**
 * Adds the product attribute with the text above the options to every attribute set.
 *
 * Installations of version 1 already have the attribute; it keeps its settings.
 */
class OptionsDescriptionAttribute implements DataPatchInterface
{
    private const ATTRIBUTE_CODE = 'options_description';

    /**
     * @param ModuleDataSetupInterface $moduleDataSetup
     * @param CategorySetupFactory $categorySetupFactory
     */
    public function __construct(
        protected ModuleDataSetupInterface $moduleDataSetup,
        protected CategorySetupFactory $categorySetupFactory
    ) {
    }

    /**
     * Adds the attribute if it does not exist yet.
     *
     * @return $this
     * @throws LocalizedException
     * @throws ValidateException
     */
    public function apply(): static
    {
        $categorySetup = $this->categorySetupFactory->create(['setup' => $this->moduleDataSetup]);

        if (! $categorySetup->getAttributeId(Product::ENTITY, self::ATTRIBUTE_CODE)) {
            $categorySetup->addAttribute(
                Product::ENTITY,
                self::ATTRIBUTE_CODE,
                [
                    'label'                    => 'Options Description',
                    'type'                     => 'text',
                    'input'                    => 'textarea',
                    'global'                   => ScopedAttributeInterface::SCOPE_STORE,
                    'required'                 => false,
                    'user_defined'             => false,
                    'wysiwyg_enabled'          => true,
                    'is_html_allowed_on_front' => true
                ]
            );
        }

        return $this;
    }

    /**
     * Returns the patches that have to run first: none.
     *
     * @return string[]
     */
    public static function getDependencies(): array
    {
        return [];
    }

    /**
     * Returns other names of the patch: none.
     *
     * @return string[]
     */
    public function getAliases(): array
    {
        return [];
    }
}
