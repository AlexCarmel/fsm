<?php

namespace AlexCarmel\FSM;

use AlexCarmel\FSM\State\State;
use AlexCarmel\FSM\Symbol\Symbol;
use InvalidArgumentException;
use RuntimeException;

class FiniteStateMachine
{
    private array $states;
    private array $alphabet;
    private array $transitions;
    private State $currentState;

    public function __construct(array $states, array $alphabet, private State $initialState)
    {
        $this->states = [];
        foreach ($states as $state) {
            $this->states[$state->getId()] = $state;
        }

        $this->alphabet = [];
        foreach ($alphabet as $symbol) {
            $this->alphabet[$symbol->getId()] = $symbol;
        }

        if (!isset($this->states[$initialState->getId()])) {
            throw new InvalidArgumentException("Initial state must be in states set");
        }

        $this->initialState =  $this->currentState  = $initialState;
        $this->transitions = [];
    }

    /**
     * Add a transition to the FSM
     *
     * @param State $fromState The state to transition from
     * @param Symbol $symbol The symbol to transition on
     * @param State $toState The state to transition to
     * @return self to allow method chaining
     */
    public function addTransition(State $fromState, Symbol $symbol, State $toState): self
    {
        $fromId = $fromState->getId();
        $symbolId = $symbol->getId();
        $toId = $toState->getId();

        if (!isset($this->states[$fromId])) {
            throw new InvalidArgumentException("From state not in states set");
        }

        if (!isset($this->alphabet[$symbolId])) {
            throw new InvalidArgumentException("Symbol not in alphabet");
        }

        if (!isset($this->states[$toId])) {
            throw new InvalidArgumentException("To state not in states set");
        }

        if (!isset($this->transitions[$fromId])) {
            $this->transitions[$fromId] = [];
        }

        if (isset($this->transitions[$fromId][$symbolId])) {
            $existingToState = $this->transitions[$fromId][$symbolId];
            throw new InvalidArgumentException(
                "Transition from state '{$fromId}' with symbol '$symbolId' already exists (to state '" . $this->transitions[$fromId][$symbolId]->getName() . "')"
            );
        }

        $this->transitions[$fromId][$symbolId] = $toState;

        return $this;
    }

    /**
     * Process an array of input symbols
     *
     * @param Symbol[] $symbols Array of input symbols
     * @return State The final state
     */
    public function process(array $symbols): State
    {
        $this->reset();
        $transitions = [];

        foreach ($symbols as $symbol) {
            $this->currentState = $this->processSympol($symbol);
        }

        if (!$this->currentState->isFinal()) {
            throw new RuntimeException("Final state '" . $this->currentState->getName() . "' not in final states set");
        }

        return $this->currentState;
    }

    /**
     * Reset machine to initial state
     */
    public function reset(): void
    {
        $this->currentState = $this->initialState;
    }

    /**
     * Process a single input symbol
     *
     * @param Symbol $symbol Input symbol
     * @return State New current state
     */
    private function processSympol(Symbol $symbol): State
    {
        $symbolId = $symbol->getId();
        $currentId = $this->currentState->getId();

        if (!isset($this->alphabet[$symbolId])) {
            throw new InvalidArgumentException("Invalid symbol");
        }

        if (!isset($this->transitions[$currentId][$symbolId])) {
            throw new RuntimeException(
                "No transition defined for state '$currentId' with symbol '$symbolId'"
            );
        }

        return $this->transitions[$currentId][$symbolId];
    }

    /**
     * Get output value for current state
     *
     * @return mixed|null
     */
    public function getOutput(): mixed
    {
        return $this->currentState->getOutput();
    }
}
