<?php

namespace AlexCarmel\FSM\State;

interface StateInterface
{
    public function getId(): string;
    public function isFinal(): bool;
    public function getOutput(): mixed;
}
