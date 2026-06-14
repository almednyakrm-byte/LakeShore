<?php
use PHPUnitFrameworkTestCase;
use Mockery;

class TestProperties extends TestCase
{
    public function testGetProperties()
    {
        $properties = new Properties();
        $result = $properties->getProperties();
        $this->assertIsArray($result);
    }

    public function testGetProperty()
    {
        $properties = new Properties();
        $result = $properties->getProperty(1);
        $this->assertIsObject($result);
    }

    public function testAddProperty()
    {
        $properties = new Properties();
        $result = $properties->addProperty('name', 'description');
        $this->assertTrue($result);
    }

    public function testUpdateProperty()
    {
        $properties = new Properties();
        $result = $properties->updateProperty(1, 'name', 'description');
        $this->assertTrue($result);
    }

    public function testDeleteProperty()
    {
        $properties = new Properties();
        $result = $properties->deleteProperty(1);
        $this->assertTrue($result);
    }
}
