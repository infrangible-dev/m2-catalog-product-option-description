<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionDescription\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionDescription\Model\ShortDescription;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Store\Model\Store;

/**
 * Saves the short description with the option or the option value of a product.
 */
class ModelSaveAfter implements ObserverInterface
{
    /**
     * @param ShortDescription $shortDescription
     * @param Variables $variables
     */
    public function __construct(protected ShortDescription $shortDescription, protected Variables $variables)
    {
    }

    /**
     * Saves the text for the store view, if the object has one: other code can save options without it.
     *
     * @param Observer $observer
     *
     * @return void
     */
    public function execute(Observer $observer): void
    {
        $object = $observer->getData('object');

        if ((! $object instanceof Option && ! $object instanceof Value) ||
            ! $object->hasData(ShortDescription::FIELD_NAME)) {
            return;
        }

        $id = $this->variables->intValue($object->getId());
        $storeId = $this->variables->intValue($object->getData('store_id') ?? Store::DEFAULT_STORE_ID);
        $text = $this->variables->stringValueOrDefault($object->getData(ShortDescription::FIELD_NAME));

        if ($object instanceof Option) {
            $this->shortDescription->saveOption($id, $storeId, $text);
        } else {
            $this->shortDescription->saveValue($id, $storeId, $text);
        }
    }
}
