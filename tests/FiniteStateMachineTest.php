<?php

namespace AlexCarmel\FSM\Tests;

use AlexCarmel\FSM\FiniteStateMachine;
use AlexCarmel\FSM\State\State;
use AlexCarmel\FSM\Symbol\Symbol;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use RuntimeException;

class FiniteStateMachineTest extends TestCase
{
    private State $state0;
    private State $state1;
    private State $state2;
    private Symbol $symbol0;
    private Symbol $symbol1;

    protected function setUp(): void
    {
        parent::setUp();
        $this->state0 = new State('S0', 'State 0', true, 0);
        $this->state1 = new State('S1', 'State 1', true, 1);
        $this->state2 = new State('S2', 'State 2', true, 2);
        $this->symbol0 = new Symbol('0', 0);
        $this->symbol1 = new Symbol('1', 1);
    }

    public function testConstructorWithValidInputs(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $this->assertInstanceOf(FiniteStateMachine::class, $fsm);
    }

    public function testConstructorThrowsExceptionWhenInitialStateNotInStates(): void
    {
        $invalidState = new State('S3', 'State 3', true, 3);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Initial state must be in states set");

        new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $invalidState
        );
    }

    public function testAddTransitionWithValidInputs(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $result = $fsm->addTransition($this->state0, $this->symbol0, $this->state1);

        $this->assertSame($fsm, $result);
    }

    public function testAddTransitionThrowsExceptionWhenFromStateNotInStates(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $invalidState = new State('S3', 'State 3', true, 3);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("From state not in states set");

        $fsm->addTransition($invalidState, $this->symbol0, $this->state1);
    }

    public function testAddTransitionThrowsExceptionWhenSymbolNotInAlphabet(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $invalidSymbol = new Symbol('2', 2);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Symbol not in alphabet");

        $fsm->addTransition($this->state0, $invalidSymbol, $this->state1);
    }

    public function testAddTransitionThrowsExceptionWhenToStateNotInStates(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $invalidState = new State('S3', 'State 3', true, 3);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("To state not in states set");

        $fsm->addTransition($this->state0, $this->symbol0, $invalidState);
    }

    public function testAddTransitionThrowsExceptionWhenTransitionAlreadyExists(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $fsm->addTransition($this->state0, $this->symbol0, $this->state1);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Transition from state 'S0' with symbol '0' already exists");

        $fsm->addTransition($this->state0, $this->symbol0, $this->state0);
    }

    public function testProcessWithValidSymbols(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1, $this->state2],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $fsm->addTransition($this->state0, $this->symbol0, $this->state0)
            ->addTransition($this->state0, $this->symbol1, $this->state1)
            ->addTransition($this->state1, $this->symbol0, $this->state2)
            ->addTransition($this->state1, $this->symbol1, $this->state0)
            ->addTransition($this->state2, $this->symbol0, $this->state1)
            ->addTransition($this->state2, $this->symbol1, $this->state2);

        $symbols = [
            new Symbol('1', 1),
            new Symbol('0', 0),
            new Symbol('1', 1),
            new Symbol('0', 0)
        ];

        $result = $fsm->process($symbols);

        $this->assertEquals($this->state1->getId(), $result->getId());
        $this->assertTrue($result->isFinal());
    }

    public function testProcessThrowsExceptionWhenSymbolNotInAlphabet(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $fsm->addTransition($this->state0, $this->symbol0, $this->state1);

        $invalidSymbol = new Symbol('2', 2);

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage("Invalid symbol");

        $fsm->process([$invalidSymbol]);
    }

    public function testProcessThrowsExceptionWhenNoTransitionDefined(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        // Only add transition for symbol0 and not for symbol1
        $fsm->addTransition($this->state0, $this->symbol0, $this->state1);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("No transition defined for state 'S0' with symbol '1'");

        $fsm->process([$this->symbol1]);
    }

    public function testProcessThrowsExceptionWhenFinalStateIsNotFinal(): void
    {
        $nonFinalState = new State('S0', 'State 0', false, 0);
        $finalState = new State('S1', 'State 1', true, 1);

        $fsm = new FiniteStateMachine(
            states: [$nonFinalState, $finalState],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $nonFinalState
        );

        $fsm->addTransition($nonFinalState, $this->symbol0, $nonFinalState)
            ->addTransition($nonFinalState, $this->symbol1, $finalState);

        // Process a symbol that leads to final state - should work
        $result = $fsm->process([$this->symbol1]);
        $this->assertEquals($finalState->getId(), $result->getId());

        // Reset and process a symbol that leads to non-final state - should fail
        $fsm->reset();
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Final state 'State 0' not in final states set");

        $fsm->process([$this->symbol0]);
    }

    public function testProcessWithEmptySymbolArray(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0],
            alphabet: [$this->symbol0],
            initialState: $this->state0
        );

        // If initial state is final, processing empty array should work
        $result = $fsm->process([]);
        $this->assertEquals($this->state0->getId(), $result->getId());
    }

    public function testReset(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $fsm->addTransition($this->state0, $this->symbol0, $this->state1);

        // Process a symbol to change state
        $fsm->process([$this->symbol0]);
        $this->assertEquals(1, $fsm->getOutput()); // Should be in state1

        // Reset should bring us back to initial state
        $fsm->reset();
        $this->assertEquals(0, $fsm->getOutput()); // Should be back in state0
    }

    public function testGetOutput(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $output = $fsm->getOutput();
        $this->assertEquals(0, $output);
    }

    public function testGetOutputAfterProcessing(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1, $this->state2],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $fsm->addTransition($this->state0, $this->symbol0, $this->state0)
            ->addTransition($this->state0, $this->symbol1, $this->state1)
            ->addTransition($this->state1, $this->symbol0, $this->state2);

        $fsm->process([$this->symbol1, $this->symbol0]);

        $output = $fsm->getOutput();
        $this->assertEquals(2, $output);
    }

    public function testProcessResetsMachineBeforeProcessing(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $fsm->addTransition($this->state0, $this->symbol0, $this->state1)
            ->addTransition($this->state1, $this->symbol0, $this->state0);

        // Process first sequence
        $fsm->process([$this->symbol0]);

        // Process second sequence - should start from initial state
        $result = $fsm->process([$this->symbol0]);
        $this->assertEquals($this->state1->getId(), $result->getId());
    }

    public function testMultipleTransitionsFromSameState(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1, $this->state2],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $fsm->addTransition($this->state0, $this->symbol0, $this->state1)
            ->addTransition($this->state0, $this->symbol1, $this->state2);

        $result1 = $fsm->process([$this->symbol0]);
        $this->assertEquals($this->state1->getId(), $result1->getId());

        $result2 = $fsm->process([$this->symbol1]);
        $this->assertEquals($this->state2->getId(), $result2->getId());
    }

    public function testComplexSequence(): void
    {
        $fsm = new FiniteStateMachine(
            states: [$this->state0, $this->state1, $this->state2],
            alphabet: [$this->symbol0, $this->symbol1],
            initialState: $this->state0
        );

        $fsm->addTransition($this->state0, $this->symbol0, $this->state0)
            ->addTransition($this->state0, $this->symbol1, $this->state1)
            ->addTransition($this->state1, $this->symbol0, $this->state2)
            ->addTransition($this->state1, $this->symbol1, $this->state0)
            ->addTransition($this->state2, $this->symbol0, $this->state1)
            ->addTransition($this->state2, $this->symbol1, $this->state2);

        // Test modThree example: "1010" = 10 decimal, 10 mod 3 = 1 -> state1 (output 1)
        $symbols = [
            new Symbol('1', 1),
            new Symbol('0', 0),
            new Symbol('1', 1),
            new Symbol('0', 0)
        ];
        $result = $fsm->process($symbols);
        $this->assertEquals($this->state1->getId(), $result->getId());
        $this->assertEquals(1, $result->getOutput());

        // Test modThree example: "1110" = 14 decimal, 14 mod 3 = 2 -> state2 (output 2)
        $symbols = [
            new Symbol('1', 1),
            new Symbol('1', 1),
            new Symbol('1', 1),
            new Symbol('0', 0)
        ];
        $result = $fsm->process($symbols);
        $this->assertEquals($this->state2->getId(), $result->getId());
        $this->assertEquals(2, $result->getOutput());

        // Test modThree example: "1111" = 15 decimal, 15 mod 3 = 0 -> state0 (output 0)
        $symbols = [
            new Symbol('1', 1),
            new Symbol('1', 1),
            new Symbol('1', 1),
            new Symbol('1', 1)
        ];
        $result = $fsm->process($symbols);
        $this->assertEquals($this->state0->getId(), $result->getId());
        $this->assertEquals(0, $result->getOutput());
    }
}
