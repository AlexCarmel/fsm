<?php

namespace AlexCarmel\FSM\State;

/**
 * Class State
 *
 * Represents a state in the FSM
 */
class State implements StateInterface
{
    /**
     * Construct a state
     *
     * @param string $id The ID of the state
     * @param string|null $name The name of the state
     * @param bool $isFinal True if the state is final, false otherwise
     * @param mixed $output The output of the state
     */
    public function __construct(private string $id, private ?string $name = null, private bool $isFinal = true, private mixed $output = [])
    {
    }

    /**
     * Get the ID of the state
     *
     * @return string The ID of the state
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Get the name of the state
     *
     * @return string The name of the state
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Check if the state is final
     *
     * @return bool True if the state is final, false otherwise
     */
    public function isFinal(): bool
    {
        return $this->isFinal;
    }

    /**
     * Get the output of the state
     *
     * @return mixed The output of the state
     */
    public function getOutput(): mixed
    {
        return $this->output;
    }

}
