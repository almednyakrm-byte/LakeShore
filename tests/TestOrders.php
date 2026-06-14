<?php
use PHPUnitFrameworkTestCase;
use Mockery;

class TestOrders extends TestCase
{
    public function testGetOrders()
    {
        $orders = new Orders();
        $result = $orders->getOrders();
        $this->assertIsArray($result);
    }

    public function testGetOrder()
    {
        $orders = new Orders();
        $result = $orders->getOrder(1);
        $this->assertIsObject($result);
    }

    public function testAddOrder()
    {
        $orders = new Orders();
        $result = $orders->addOrder('name', 'description');
        $this->assertTrue($result);
    }

    public function testUpdateOrder()
    {
        $orders = new Orders();
        $result = $orders->updateOrder(1, 'name', 'description');
        $this->assertTrue($result);
    }

    public function testDeleteOrder()
    {
        $orders = new Orders();
        $result = $orders->deleteOrder(1);
        $this->assertTrue($result);
    }
}
