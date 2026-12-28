<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionDescription\Plugin\Catalog\Ui\DataProvider\Product\Form\Modifier;

use FeWeDev\Base\Arrays;
use Infrangible\CatalogProductOptionDescription\Model\ShortDescription;
use Magento\Catalog\Ui\DataProvider\Product\Form\Modifier\CustomOptions as CustomOptionsModifier;
use Magento\Ui\Component\Form\Element\DataType\Text;
use Magento\Ui\Component\Form\Element\Input;
use Magento\Ui\Component\Form\Field;

/**
 * Adds the fields for the short descriptions to the options and their values in the product form.
 */
class CustomOptions
{
    /**
     * @param Arrays $arrays
     */
    public function __construct(protected Arrays $arrays)
    {
    }

    /**
     * Adds both fields.
     *
     * @param CustomOptionsModifier $subject
     * @param array $meta
     *
     * @phpstan-param array<int|string, mixed> $meta
     *
     * @return array
     * @phpstan-return array<int|string, mixed>
     *
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterModifyMeta(CustomOptionsModifier $subject, array $meta): array
    {
        $optionPath = [
            CustomOptionsModifier::GROUP_CUSTOM_OPTIONS_NAME,
            'children',
            CustomOptionsModifier::GRID_OPTIONS_NAME,
            'children',
            'record',
            'children',
            CustomOptionsModifier::CONTAINER_OPTION,
            'children'
        ];

        return $this->arrays->addDeepValue(
            $this->arrays->addDeepValue(
                $meta,
                [
                    ...$optionPath,
                    CustomOptionsModifier::CONTAINER_COMMON_NAME,
                    'children',
                    ShortDescription::FIELD_NAME
                ],
                $this->getShortDescriptionFieldConfig(25)
            ),
            [
                ...$optionPath,
                CustomOptionsModifier::GRID_TYPE_SELECT_NAME,
                'children',
                'record',
                'children',
                ShortDescription::FIELD_NAME
            ],
            $this->getShortDescriptionFieldConfig(15)
        );
    }

    /**
     * Returns the configuration of the text field.
     *
     * @param int $sortOrder
     *
     * @return array<string, mixed>
     */
    protected function getShortDescriptionFieldConfig(int $sortOrder): array
    {
        return [
            'arguments' => [
                'data' => [
                    'config' => [
                        'label'         => __('Short Description'),
                        'componentType' => Field::NAME,
                        'formElement'   => Input::NAME,
                        'dataScope'     => ShortDescription::FIELD_NAME,
                        'dataType'      => Text::NAME,
                        'sortOrder'     => $sortOrder
                    ]
                ]
            ]
        ];
    }
}
