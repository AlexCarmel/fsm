<?php

require __DIR__ . '/../vendor/autoload.php';

use AlexCarmel\FSM\FiniteStateMachine;
use AlexCarmel\FSM\State\State;
use AlexCarmel\FSM\Symbol\Symbol;

/**
 * Infant Finite State Machine
 *
 * States:
 * - sleeping: Infant is sleeping peacefully
 * - eating: Infant is being fed
 * - crying: Infant is crying (needs attention)
 * - diaper_full: Infant's diaper is full and needs changing
 *
 * Events/Symbols:
 * - hungry: Infant is hungry
 * - tired: Infant is tired
 * - diaper_full: Diaper needs changing
 * - fed: Infant has been fed
 * - put_to_sleep: Infant is put to sleep
 * - diaper_changed: Diaper has been changed
 * - comforted: Infant has been comforted
 * - wake_up: Infant wakes up (starts crying)
 */
function simulateInfant(array $events): string
{
    // Define states
    $sleeping = new State('sleeping', 'Sleeping', true, 'Sleeping peacefully');
    $eating = new State('eating', 'Eating', true, 'Eating');
    $crying = new State('crying', 'Crying', true, 'Crying - needs attention');
    $diaperFull = new State('diaper_full', 'Diaper Full', true, 'Diaper needs changing');

    // Define events/symbols
    $hungry = new Symbol('hungry', 'hungry');
    $tired = new Symbol('tired', 'tired');
    $diaperFullEvent = new Symbol('diaper_full', 'diaper_full');
    $fed = new Symbol('fed', 'fed');
    $putToSleep = new Symbol('put_to_sleep', 'put_to_sleep');
    $diaperChanged = new Symbol('diaper_changed', 'diaper_changed');
    $comforted = new Symbol('comforted', 'comforted');
    $wakeUp = new Symbol('wake_up', 'wake_up');

    // Create FSM with sleeping as initial state
    $fsm = new FiniteStateMachine(
        states: [$sleeping, $eating, $crying, $diaperFull],
        alphabet: [$hungry, $tired, $diaperFullEvent, $fed, $putToSleep, $diaperChanged, $comforted, $wakeUp],
        initialState: $sleeping
    );

    // Define transitions
    // From sleeping state
    $fsm->addTransition($sleeping, $hungry, $eating)
        ->addTransition($sleeping, $diaperFullEvent, $diaperFull)
        ->addTransition($sleeping, $tired, $sleeping)
        ->addTransition($sleeping, $wakeUp, $crying);

    // From eating state
    $fsm->addTransition($eating, $fed, $sleeping)
        ->addTransition($eating, $diaperFullEvent, $diaperFull)
        ->addTransition($eating, $tired, $sleeping);

    // From crying state
    $fsm->addTransition($crying, $hungry, $eating)
        ->addTransition($crying, $diaperFullEvent, $diaperFull)
        ->addTransition($crying, $comforted, $sleeping)
        ->addTransition($crying, $putToSleep, $sleeping);

    // From diaper_full state
    $fsm->addTransition($diaperFull, $diaperChanged, $sleeping)
        ->addTransition($diaperFull, $hungry, $eating)
        ->addTransition($diaperFull, $tired, $sleeping);

    $symbols = array_map(fn ($event) => new Symbol($event, $event), $events);

    try {
        $finalState = $fsm->process($symbols);
        return $finalState->getOutput();
    } catch (Exception $e) {
        return "Error: " . $e->getMessage();
    }
}

echo "=== Infant FSM Examples ===\n\n";

echo "Scenario 1: Infant wakes up hungry, gets fed, then sleeps\n";
echo "Events: [hungry, fed]\n";
echo "Result: " . simulateInfant(['hungry', 'fed']) . "\n\n";

echo "Scenario 2: Infant wakes up crying, gets comforted and falls asleep\n";
echo "Events: [wake_up, comforted]\n";
echo "Result: " . simulateInfant(['wake_up', 'comforted']) . "\n\n";

echo "Scenario 3: Infant's diaper is full, gets changed, then sleeps\n";
echo "Events: [diaper_full, diaper_changed]\n";
echo "Result: " . simulateInfant(['diaper_full', 'diaper_changed']) . "\n\n";

echo "Scenario 4: Complex scenario - hungry, fed, then diaper full, changed\n";
echo "Events: [hungry, fed, diaper_full, diaper_changed]\n";
echo "Result: " . simulateInfant(['hungry', 'fed', 'diaper_full', 'diaper_changed']) . "\n\n";

echo "Scenario 5: Infant wakes up, gets hungry, eats, then sleeps\n";
echo "Events: [hungry, fed]\n";
echo "Result: " . simulateInfant(['hungry', 'fed']) . "\n";
