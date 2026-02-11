<?php

use PHPUnit\Framework\TestCase;
use App\Operations;

class OperationsTest extends TestCase
{
    private Operations $ops;

    protected function setUp(): void
    {
        $this->ops = new Operations();
    }

    public function testAdd()
    {
        $this->assertEquals(10, $this->ops->add(7, 3));
    }

    public function testDivideByZeroThrowsException()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->ops->divide(10, 0);
    }

    public function testMultiply()
    {
        $this->assertEquals(20, $this->ops->multiply(4, 5));
    }
}
