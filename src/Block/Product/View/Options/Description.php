<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionDescription\Block\Product\View\Options;

use FeWeDev\Base\Json;
use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionDescription\Model\ShortDescription;
use Infrangible\Core\Helper\Registry;
use Magento\Catalog\Helper\Output;
use Magento\Catalog\Model\Product;
use Magento\Framework\DataObject;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\View\Element\Template;

/**
 * Shows the text above the options, and passes the short descriptions on to the script of the product page.
 */
class Description extends Template
{
    /**
     * @param Template\Context $context
     * @param Registry $registryHelper
     * @param Json $json
     * @param Variables $variables
     * @param Output $outputHelper
     * @param array $data
     *
     * @phpstan-param array<string, mixed> $data
     */
    public function __construct(
        Template\Context $context,
        protected Registry $registryHelper,
        protected Json $json,
        protected Variables $variables,
        protected Output $outputHelper,
        array $data = []
    ) {
        parent::__construct($context, $data);
    }

    /**
     * Returns the text above the options as HTML, or an empty text if Magento cannot process it.
     *
     * @return string
     */
    public function getOptionsDescription(): string
    {
        $product = $this->getProduct();
        $description = $this->variables->stringValueOrDefault($product?->getData('options_description'));

        if ($product === null || $description === '') {
            return '';
        }

        try {
            return $this->variables->stringValueOrDefault(
                $this->outputHelper->productAttribute($product, $description, 'options_description')
            );
        } catch (LocalizedException $exception) {
            $this->_logger->error($exception);

            return '';
        }
    }

    /**
     * Returns the short descriptions of the options and their values as JSON.
     *
     * @return string
     */
    public function getOptionsConfig(): string
    {
        $config = [];

        foreach ($this->getProduct()?->getOptions() ?? [] as $option) {
            $optionConfig = array_filter([
                'description' => $this->getShortDescription($option),
                'values'      => array_filter(
                    array_map($this->getShortDescription(...), $option->getValues() ?? []),
                    static fn(string $description): bool => $description !== ''
                )
            ]);

            if ($optionConfig !== []) {
                $config[$option->getOptionId()] = $optionConfig;
            }
        }

        return $this->json->encode((object)$config) ?? '{}';
    }

    /**
     * Returns the product of the page.
     *
     * @return Product|null
     */
    private function getProduct(): ?Product
    {
        $product = $this->registryHelper->registry('current_product');

        return $product instanceof Product ? $product : null;
    }

    /**
     * Returns the short description of an option or an option value.
     *
     * @param object $object
     *
     * @return string
     */
    private function getShortDescription(object $object): string
    {
        return $object instanceof DataObject ?
            $this->variables->stringValueOrDefault($object->getData(ShortDescription::FIELD_NAME)) : '';
    }
}
