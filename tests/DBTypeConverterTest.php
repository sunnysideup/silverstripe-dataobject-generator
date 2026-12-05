<?php

use SilverStripe\ORM\FieldType\DBInt;
use SilverStripe\ORM\FieldType\DBVarchar;
use SilverStripe\ORM\FieldType\DBEnum;
use SilverStripe\Assets\Storage\DBFile;
use SilverStripe\Assets\Image;
use SilverStripe\ORM\DataObject;
use SilverStripe\Dev\SapphireTest;
use Sunnysideup\BuildDataObject\Api\DBTypeConverter;

/**
 * @internal
 * @coversNothing
 */
class DBTypeConverterTest extends SapphireTest
{
    public function testClassToClass()
    {
        $expected_classname = [
            DBInt::class,
            DBVarchar::class,
            DBEnum::class,
            DBFile::class,
            Image::class,
        ];
        // in & out are the same
        foreach ($expected_classname as $inout) {
            $result = DBTypeConverter::fromClass($inout)->toClass();
            $this->assertSame($inout, $result, $inout);
        }
    }

    public function testClassToDropdown()
    {
        $expected_classname_dropdown = [
            DBInt::class => 'Int',
            DBVarchar::class => 'Varchar',
            DBEnum::class => 'Enum',
            DataObject::class => 'DataObject',
            DBFile::class => 'DBFile',
            Image::class => 'Image',
        ];
        foreach ($expected_classname_dropdown as $input => $expected) {
            $result = DBTypeConverter::fromClass($input)->toDropdown();
            $this->assertSame($expected, $result, $input);
        }
    }

    public function testClassToDataObject()
    {
        $expected_classname_dbfield = [
            DBInt::class => 'Int',
            DBVarchar::class => 'Varchar',
            DBEnum::class => 'Enum("foo,bar,foo2,bar2", "bar2")',
            DataObject::class => 'DataObject',
            DBFile::class => 'DBFile',
            Image::class => 'SilverStripe\\\\Assets\\\\Image',
        ];
        foreach ($expected_classname_dbfield as $input => $expected) {
            $result = DBTypeConverter::fromClass($input)->toDataObject();
            $this->assertSame($expected, $result);
        }
    }

    public function testDropdownToDataObject()
    {
        $expected_dbfield_classname = [
            'Int' => 'Int',
            'Varchar' => 'Varchar',
            'Enum' => 'Enum("foo,bar,foo2,bar2", "bar2")',
            'DBFile' => 'DBFile',
            'DataObject' => 'DataObject',
            'Image' => 'SilverStripe\\\\Assets\\\\Image',
        ];
        foreach ($expected_dbfield_classname as $input => $expected) {
            $result = DBTypeConverter::fromDropdown($input)->toDataObject();
            $this->assertSame($result, $expected);
        }
    }

    public function testDropdownToClass()
    {
        $expected_dbfield_classname = [
            'Int' => DBInt::class,
            'Varchar' => DBVarchar::class,
            'Enum' => DBEnum::class,
            'DBFile' => DBFile::class,
            'DataObject' => DataObject::class,
            'Image' => Image::class,
        ];
        foreach ($expected_dbfield_classname as $input => $expected) {
            $result = DBTypeConverter::fromDropdown($input)->toClass();
            $this->assertSame($result, $expected);
        }
    }

    public function testDataObjectToClass()
    {
        $expected_dbfield_classname = [
            'Int' => DBInt::class,
            'Varchar' => DBVarchar::class,
            'Varchar(256)' => DBVarchar::class,
            'Enum' => DBEnum::class,
            'Enum("foo,bar,foo2,bar2", "bar2")' => DBEnum::class,
            'DataObject' => DataObject::class,
            'DBFile' => DBFile::class,
            Image::class => Image::class,
        ];
        foreach ($expected_dbfield_classname as $input => $expected) {
            $result = DBTypeConverter::fromDataObject($input)->toClass();
            $this->assertSame($result, $expected);
        }
    }
}
