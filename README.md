# FSM - Finite State Machine Library for PHP

A Type-safe implementation of Finite State Machines (FSM) in PHP. This library provides a simple way to model state-based behavior in your applications. It provide flexebility and can be exted to support complex data.

## Installation

Clone the repository

```bash
git clone git@github.com:AlexCarmel/fsm.git
```
Install dependencies

```bash
cd fsm
```
```bash
composer install
```

## Quick Start

### Basic Example: Modulo three function
```php
<?php

require __DIR__ . '/vendor/autoload.php';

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

    $result = $fsm->process(
        array_map(fn ($c) => new Symbol($c, (int)$c), str_split($binaryString))
    );
    
    return $result->getOutput();
}

echo modThree("1010");  // Output: 1 (10 mod 3 = 1)
echo modThree("1110");  // Output: 2 (14 mod 3 = 2)
echo modThree("1111");  // Output: 0 (15 mod 3 = 0)
```
### More complex example: Infant simulation
```bash
php examples/infant.php
```

````
=== Infant FSM Examples ===

Scenario 1: Infant wakes up hungry, gets fed, then sleeps
Events: [hungry, fed]
Result: Sleeping peacefully

Scenario 2: Infant wakes up crying, gets comforted and falls asleep
Events: [wake_up, comforted]
Result: Sleeping peacefully

Scenario 3: Infant's diaper is full, gets changed, then sleeps
Events: [diaper_full, diaper_changed]
Result: Sleeping peacefully

Scenario 4: Complex scenario - hungry, fed, then diaper full, changed
Events: [hungry, fed, diaper_full, diaper_changed]
Result: Sleeping peacefully

Scenario 5: Infant wakes up, gets hungry, eats, then sleeps
Events: [hungry, fed]
Result: Sleeping peacefully
````

## Usage

### Creating States

States represent the possible conditions your FSM can be in:

```php
use AlexCarmel\FSM\State\State;

// State(id, name, isFinal, output)
$state = new State('id', 'State Name', true, 'output value');
```

### Creating Symbols

Symbols represent the input alphabet of your FSM:

```php
use AlexCarmel\FSM\Symbol\Symbol;

// Symbol(id, value)
$symbol = new Symbol('id', 'value');
```

### Building a Finite State Machine

```php
use AlexCarmel\FSM\FiniteStateMachine;

// Create states
$stateA = new State('A', 'State A', true, 'outputA');
$stateB = new State('B', 'State B', true, 'outputB');

// Create symbols
$symbolX = new Symbol('x', 'x');
$symbolY = new Symbol('y', 'y');

// Create FSM
$fsm = new FiniteStateMachine(
    states: [$stateA, $stateB],
    alphabet: [$symbolX, $symbolY],
    initialState: $stateA
);
```

### Adding Transitions

Transitions define how the FSM moves between states based on input symbols:

```php
// Add transition: from stateA, on symbolX, go to stateB
$fsm->addTransition($stateA, $symbolX, $stateB)
    ->addTransition($stateB, $symbolY, $stateA);
```

### Processing Input

Process an array of symbols to transition through states:

```php
$symbols = [$symbolX, $symbolY, $symbolX];
$finalState = $fsm->process($symbols);
$output = $finalState->getOutput();
```

## Testing

Run the test suite:

```bash
composer test
```
