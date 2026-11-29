<?php

declare(strict_types=1);

namespace Sunnysideup\BuildDataObject\Api\FormData\Parts;

class BasicFormData implements InterfaceForFormDataParts
{
    public function __construct(private $value)
    {
    }

    public function setKeyAt($index, $key)
    {
    }

    public function setValueAt($index, $value)
    {
    }

    public function toLiveObject()
    {
        return $this->value;
    }
}
