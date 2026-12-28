<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionDescription\Plugin\Catalog\Model\ResourceModel\Product\Option;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionDescription\Model\ShortDescription;
use Magento\Catalog\Model\Product\Option\Value as OptionValue;
use Magento\Catalog\Model\ResourceModel\Product\Option\Value as OptionValueResource;

/**
 * Copies the short descriptions if a product is duplicated.
 */
class Value
{
    /**
     * @param ShortDescription $shortDescription
     * @param Variables $variables
     */
    public function __construct(protected ShortDescription $shortDescription, protected Variables $variables)
    {
    }

    /**
     * Copies the texts after the values. Magento calls the method for each option, also for those without values.
     *
     * @param OptionValueResource $subject
     * @param OptionValue $result
     * @param OptionValue $object
     * @param int|string $oldOptionId
     * @param int|string $newOptionId
     *
     * @return OptionValue
     * @noinspection PhpUnusedParameterInspection
     */
    public function afterDuplicate(
        OptionValueResource $subject,
        OptionValue $result,
        OptionValue $object,
        $oldOptionId,
        $newOptionId
    ): OptionValue {
        $this->shortDescription->duplicate(
            $this->variables->intValue($oldOptionId),
            $this->variables->intValue($newOptionId)
        );

        return $result;
    }
}
