<?php
use PHPUnitFrameworkTestCase;
use Mockery;

class TestAuth extends TestCase
{
    public function testLogin()
    {
        $auth = new Auth();
        $result = $auth->login('username', 'password');
        $this->assertTrue($result);
    }

    public function testRegister()
    {
        $auth = new Auth();
        $result = $auth->register('username', 'password');
        $this->assertTrue($result);
    }

    public function testLogout()
    {
        $auth = new Auth();
        $result = $auth->logout();
        $this->assertTrue($result);
    }
}
