<?php
/**
 * Tests for BlockLedgerKit
 */

use PHPUnit\Framework\TestCase;
use Blockledgerkit\Blockledgerkit;

class BlockledgerkitTest extends TestCase {
    private Blockledgerkit $instance;

    protected function setUp(): void {
        $this->instance = new Blockledgerkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Blockledgerkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
