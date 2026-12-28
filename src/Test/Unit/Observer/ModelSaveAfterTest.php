<?php

declare(strict_types=1);

/**
 * @author      Andreas Knollmann
 * @copyright   Copyright (c) 2014-2026 Softwareentwicklung Andreas Knollmann
 * @license     http://www.opensource.org/licenses/mit-license.php MIT
 */

namespace Infrangible\CatalogProductOptionDescription\Test\Unit\Observer;

use FeWeDev\Base\Variables;
use Infrangible\CatalogProductOptionDescription\Model\ShortDescription;
use Infrangible\CatalogProductOptionDescription\Observer\ModelSaveAfter;
use Magento\Catalog\Model\Product\Option;
use Magento\Catalog\Model\Product\Option\Value;
use Magento\Framework\Event\Observer;
use PHPUnit\Framework\TestCase;

/**
 * Tests which short descriptions are saved.
 */
class ModelSaveAfterTest extends TestCase
{
    /**
     * The text is saved for the store view.
     *
     * @return void
     */
    public function testOption(): void
    {
        $option = $this->createStub(Option::class);
        $option->method('getId')->willReturn('5');
        $option->method('hasData')->willReturn(true);
        $option->method('getData')->willReturnMap([['store_id', null, '2'], ['short_description', null, 'Text']]);

        $shortDescription = $this->createMock(ShortDescription::class);
        $shortDescription->expects($this->once())->method('saveOption')->with(5, 2, 'Text');
        $shortDescription->expects($this->never())->method('saveValue');

        $this->save($option, $shortDescription);
    }

    /**
     * Values without a store view belong to all of them, and texts can be empty.
     *
     * @return void
     */
    public function testValue(): void
    {
        $value = $this->createStub(Value::class);
        $value->method('getId')->willReturn('7');
        $value->method('hasData')->willReturn(true);
        $value->method('getData')->willReturn(null);

        $shortDescription = $this->createMock(ShortDescription::class);
        $shortDescription->expects($this->once())->method('saveValue')->with(7, 0, '');

        $this->save($value, $shortDescription);
    }

    /**
     * The text is kept if other code saves the option without it.
     *
     * @return void
     */
    public function testOptionWithoutText(): void
    {
        $option = $this->createStub(Option::class);
        $option->method('hasData')->willReturn(false);

        $shortDescription = $this->createMock(ShortDescription::class);
        $shortDescription->expects($this->never())->method('saveOption');

        $this->save($option, $shortDescription);
    }

    /**
     * Calls the observer.
     *
     * @param Option|Value $object
     * @param ShortDescription $shortDescription
     *
     * @return void
     */
    private function save(Option|Value $object, ShortDescription $shortDescription): void
    {
        (new ModelSaveAfter($shortDescription, new Variables()))->execute(new Observer(['object' => $object]));
    }
}
