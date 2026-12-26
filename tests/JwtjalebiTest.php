<?php
/**
 * Tests for JwtJalebi
 */

use PHPUnit\Framework\TestCase;
use Jwtjalebi\Jwtjalebi;

class JwtjalebiTest extends TestCase {
    private Jwtjalebi $instance;

    protected function setUp(): void {
        $this->instance = new Jwtjalebi(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Jwtjalebi::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
