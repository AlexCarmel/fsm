<?php

namespace AlexCarmel\FSM\Symbol;

interface SymbolInterface
{
    public function getId(): string;
    public function getValue(): mixed;
}
