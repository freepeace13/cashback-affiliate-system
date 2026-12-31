<?php

namespace Cashback\Tests\Doubles;

use Cashback\Contracts\EventBus as EventBusContract;

class EventBus implements EventBusContract
{
    /** @var array<string, array<int, callable>> */
    protected array $subscribers = [];

    public function publish(object $event): void
    {
        $registeredEvent = $this->resolveEventName($event);

        foreach ($this->getEventSubscribers($registeredEvent) as $subscriber) {
            $subscriber($event);
        }
    }

    public function subscribe(string $event, callable $listener): void
    {
        $eventName = $this->resolveEventName($event);

        $this->subscribers[$eventName] = $this->subscribers[$eventName] ?? [];
        $this->subscribers[$eventName][] = $listener;
    }

    protected function resolveEventName($event): string
    {
        return is_object($event) ? get_class($event) : $event;
    }

    /** @return array<int, callable> */
    protected function getEventSubscribers(string $event): array
    {
        return $this->subscribers[$event] ?? [];
    }
}
