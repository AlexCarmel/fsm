<?php

namespace AlexCarmel\FSM;

use AlexCarmel\FSM\State\State;
use AlexCarmel\FSM\Symbol\Symbol;

/**
 * Class Transition
 *
 * Represents a state transition
 */
class Transition
{
    private $fromState;
    private $symbol;
    private $toState;

    /**
     * Construct a transition
     *
     * @param State $fromState The state to transition from
     * @param Symbol $symbol The symbol to transition on
     * @param State $toState The state to transition to
     */
    public function __construct(State $fromState, Symbol $symbol, State $toState)
    {
        $this->fromState = $fromState;
        $this->symbol = $symbol;
        $this->toState = $toState;
    }

    /**
     * Get the from state
     *
     * @return State The from state
     */
    public function getFromState(): State
    {
        return $this->fromState;
    }

    /**
     * Get the symbol
     *
     * @return Symbol The symbol
     */
    public function getSymbol(): Symbol
    {
        return $this->symbol;
    }

    /**
     * Get the to state
     *
     * @return State The to state
     */
    public function getToState(): State
    {
        return $this->toState;
    }
}
