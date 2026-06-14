<?php
use PHPUnitFrameworkTestCase;
use Mockery;

class TestRentals extends TestCase
{
    public function testGetRentals()
    {
        $rentals = new Rentals();
        $result = $rentals->getRentals();
        $this->assertIsArray($result);
    }

    public function testGetRental()
    {
        $rentals = new Rentals();
        $result = $rentals->getRental(1);
        $this->assertIsObject($result);
    }

    public function testAddRental()
    {
        $rentals = new Rentals();
        $result = $rentals->addRental('name', 'description');
        $this->assertTrue($result);
    }

    public function testUpdateRental()
    {
        $rentals = new Rentals();
        $result = $rentals->updateRental(1, 'name', 'description');
        $this->assertTrue($result);
    }

    public function testDeleteRental()
    {
        $rentals = new Rentals();
        $result = $rentals->deleteRental(1);
        $this->assertTrue($result);
    }
}
