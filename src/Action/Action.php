<?php

namespace Wordpress\ThemeHeadlessMvc\Action;

use Closure;

/**
 * Abstract base class for WordPress actions.
 *
 * Extend this class to define a custom action handler.
 * Example:
 *   - Set $name to the action hook name.
 *   - Optionally adjust $priority and $accepted_args.
 *   - Implement handle() to return a Closure as the callback.
 */
abstract class Action
{
    /**
     * The name of the WordPress action hook.
     *
     * @var string
     */
    public string $name;

    /**
     * The priority at which the function should be fired.
     * Lower numbers correspond with earlier execution,
     * and functions with the same priority are executed
     * in the order in which they were added to the action.
     *
     * Default is 10.
     *
     * @var int
     */
    public int $priority = 10;

    /**
     * The number of arguments the callback accepts.
     *
     * Default is 1.
     *
     * @var int
     */
    public int $accepted_args = 1;

    /**
     * Returns the callback Closure to handle the action.
     *
     * This Closure will be called by WordPress when the action fires.
     * It should match the number of accepted arguments defined in $accepted_args.
     *
     * @return Closure
     */
    abstract protected function handle(): Closure;

    /**
     * Registers the action callback with WordPress using add_action().
     *
     * @return void
     */
    public function run(): void
    {
        $callback = $this->handle();
        add_action($this->name, $callback, $this->priority, $this->accepted_args);
    }
}
