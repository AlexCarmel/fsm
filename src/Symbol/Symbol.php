<?php

namespace AlexCarmel\FSM\Symbol;

/**
 * Class Symbol
 *
 * Represents a symbol in the FSM
 */
class Symbol implements SymbolInterface
{
    /**
     * Construct a symbol
     *
     * @param string $id The ID of the symbol
     * @param mixed $value The value of the symbol
     */
    public function __construct(private string $id, private mixed $value)
    {
    }

    /**
     * Get the ID of the symbol
     *
     * @return string The ID of the symbol
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Get the value of the symbol
     *
     * @return mixed The value of the symbol
     */
    public function getValue(): mixed
    {
        return $this->value;
    }
}
