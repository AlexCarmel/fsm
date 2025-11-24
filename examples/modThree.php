<?php

require __DIR__ . '/../vendor/autoload.php';

use AlexCarmel\FSM\FiniteStateMachine;
use AlexCarmel\FSM\State\State;
use AlexCarmel\FSM\Symbol\Symbol;

function modThree(string $binaryString): int
{
    $initialState = new State('S0', 'State 0', true, 0);
    $state1 = new State('S1', 'State 1', true, 1);
    $state2 = new State('S2', 'State 2', true, 2);
    $symbol0 = new Symbol('0', 0);
    $symbol1 = new Symbol('1', 1);
    $fsm = new FiniteStateMachine(
        states: [$initialState, $state1, $state2],
        alphabet: [$symbol0, $symbol1],
        initialState: $initialState
    );
    $fsm->addTransition($initialState, $symbol0, $initialState)
    ->addTransition($initialState, $symbol1, $state1)
    ->addTransition($state1, $symbol0, $state2)
    ->addTransition($state1, $symbol1, $initialState)
    ->addTransition($state2, $symbol0, $state1)
    ->addTransition($state2, $symbol1, $state2);

    $result = $fsm->process(array_map(fn ($c) => new Symbol($c, (int)$c), str_split($binaryString)));
    return $result->getOutput();
}

echo modThree("1010") . "\n";
echo modThree("1110") . "\n";
echo modThree("1111") . "\n";
