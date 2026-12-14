<?php
/**
 * Tests for NeuralLedgerKit
 */

use PHPUnit\Framework\TestCase;
use Neuralledgerkit\Neuralledgerkit;

class NeuralledgerkitTest extends TestCase {
    private Neuralledgerkit $instance;

    protected function setUp(): void {
        $this->instance = new Neuralledgerkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Neuralledgerkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
