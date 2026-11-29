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

class KeyArrayFormData implements InterfaceForFormDataParts
{
    private $array = [];

    public function setKeyAt($index, $key)
    {
        if (! isset($this->array[$index])) {
            $this->array[$index] = null;
        }
    }

    public function setValueAt($index, $value)
    {
        $this->setKeyAt($index, null);
        $this->array[$index] = $value;
    }

    public function getArray()
    {
        return $this->array;
    }

    public function toLiveObject()
    {
        $arrayList = ArrayList::create();
        foreach ($this->array as $value) {
            if ($value) {
                $useRawValue = false;
                if ('true' === $value || true === $value) {
                    $useRawValue = true;
                }

                $valueArray = [
                    'Value' => DBTypeConverter::fromDropdown($value)->toDataObject(),
                    'RawValue' => $value,
                    'UseRawValue' => $useRawValue,
                ];
                $arrayList->push(ArrayData::create($valueArray));
            }
        }

        return $arrayList;
    }
}
