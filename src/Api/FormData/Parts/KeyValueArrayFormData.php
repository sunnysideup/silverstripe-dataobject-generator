<?php

namespace Sunnysideup\BuildDataObject\Api\FormData\Parts;


/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\ORM\ArrayList
  * NEW: SilverStripe\Model\List\ArrayList ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\ORM\ArrayList - renamed to ArrayList. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Model\List\ArrayList;

/**
  * ### @@@@ START REPLACEMENT @@@@ ###
  * WHY: automated upgrade
  * OLD: SilverStripe\View\ArrayData
  * NEW: SilverStripe\Model\Data\ArrayData ...  (COMPLEX)
  * EXP: Removed deprecated class SilverStripe\View\ArrayData - renamed to ArrayData. See: https://docs.silverstripe.org/en/6/changelogs/6.0.0/
  * ### @@@@ STOP REPLACEMENT @@@@ ###
  */
use SilverStripe\Model\Data\ArrayData;
use Sunnysideup\BuildDataObject\Api\DBTypeConverter;

class KeyValueArrayFormData implements InterfaceForFormDataParts
{
    /**
     * @var int
     */
    public const KEY = 0;

    /**
     * @var int
     */
    public const VALUE = 1;

    private $array = [];

    public function setKeyAt($index, $key)
    {
        $this->initElementAt($index);
        $this->array[$index][self::KEY] = $key;
    }

    public function setValueAt($index, $value)
    {
        $this->initElementAt($index);
        $this->array[$index][self::VALUE] = $value;
    }

    public function getArray()
    {
        return $this->array;
    }

    public function toLiveObject()
    {
        $arrayList = ArrayList::create();
        foreach ($this->array as $pair) {
            if (isset($pair[self::KEY], $pair[self::VALUE])) {
                $key = $pair[self::KEY];
                $value = $pair[self::VALUE];
                $valuePairArray = [];
                $useRawValue = false;
                if ('true' === $value || true === $value) {
                    $useRawValue = true;
                }

                $valuePairArray = [
                    'Key' => $key,
                    'Value' => DBTypeConverter::fromDropdown($value)->toDataObject(),
                    'RawValue' => $value,
                    'UseRawValue' => $useRawValue,
                ];
                $arrayList->push(ArrayData::create($valuePairArray));
            }
        }

        return $arrayList;
    }

    private function initElementAt($index)
    {
        if (! isset($this->array[$index])) {
            $this->array[$index] = [];
        }
    }
}
