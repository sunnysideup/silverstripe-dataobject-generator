<?php

namespace Sunnysideup\BuildDataObject\View;

use SilverStripe\Core\ClassInfo;

use SilverStripe\Model\ModelData;

class ClassObject extends ModelData
{
    public function __construct(protected $fullName)
    {
    }

    public function FullName()
    {
        return $this->getFullName();
    }

    public function getFullName()
    {
        return $this->fullName;
    }

    public function ShortName()
    {
        return $this->getShortName();
    }

    public function getShortName()
    {
        $shortName = '';
        if (class_exists($this->fullName)) {
            $shortName = ClassInfo::shortName($this->fullName);
        } else {
            $array = explode('\\', $this->fullName);
            if (count($array) > 1) {
                $shortName = end($array);
            }
        }

        if ($shortName) {
            return $shortName;
        }

        return $this->fullName;
    }

    public function isClass()
    {
        if (class_exists($this->fullName)) {
            return true;
        }

        if (class_exists('\\' . $this->fullName)) {
            return true;
        }

        $array = explode('\\', $this->fullName);
        if (count($array) > 1) {
            return true;
        }
        return null;
    }

    public function forTemplate(): string
    {
        return $this->fullName;
    }
}
