<?php

namespace Sunnysideup\BuildDataObject\Api\FormBuilder;

use SilverStripe\Forms\FieldList;
use Sunnysideup\BuildDataObject\Api\FormBuilder\Parts\BasePart;
use Sunnysideup\BuildDataObject\Api\FormBuilder\Parts\KeyValuePart;
use Sunnysideup\BuildDataObject\Api\FormBuilder\Parts\PlainPart;

/**
 * abstract concept of how to build a form.
 */
abstract class BaseFormBuilder
{
    private $headerFields = [];

    public function __construct(private readonly InterfaceForFormController $owner, private readonly array $toBuild)
    {
        $this->onGetHeaderFields($this->owner, $this->headerFields);
    }

    public function build(): FieldList
    {
        $finalFields = FieldList::create($this->headerFields);

        $parts = [];
        foreach ($this->toBuild as $item) {
            $part = $this->createFormPartOnItem($item);
            $parts[] = $part;
        }

        $outerCount = 0;
        foreach ($parts as $part) {
            ++$outerCount;
            $compositeField = $part->toCompositeField($outerCount);
            $finalFields->push($compositeField);
        }

        return $finalFields;
    }

    abstract protected function onGetHeaderFields(InterfaceForFormController $owner, array &$headerFields);

    private function createFormPartOnItem($item): BasePart
    {
        $name = $item['Name'];
        $isMultiple = $item['IsMultiple'];
        $sourceMethod1 = $item['SourceMethod1'];
        $sourceMethod2 = $item['SourceMethod2'];

        //work out style
        $hasKeyAndValue = $sourceMethod1 && $sourceMethod2;
        if ($hasKeyAndValue) {
            return new KeyValuePart($this->owner, $name, $isMultiple, $sourceMethod1, $sourceMethod2);
        }

        return new PlainPart($this->owner, $name, $isMultiple, $sourceMethod1, $sourceMethod2);
    }
}
