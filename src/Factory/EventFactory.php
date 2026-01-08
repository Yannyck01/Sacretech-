<?php

namespace App\Factory;

use App\Entity\Event;
use App\Enum\TypeEvent;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

/**
 * @extends PersistentProxyObjectFactory<Event>
 */
final class EventFactory extends PersistentProxyObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
        parent::__construct();
    }

    #[\Override]
    public static function class(): string
    {
        return Event::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'address' => self::faker()->streetAddress(),
            'city' => self::faker()->city(),
            'dateEvent' => self::faker()->dateTimeInInterval('-1 year', '+2 year'),
            'maxNPeople' => self::faker()->randomNumber(),
            'name' => self::faker()->text(30),
            'postalCode' => self::faker()->numerify('#####'),
            'startTime' => self::faker()->dateTime(),
            'typeEvent' => self::faker()->randomElement(TypeEvent::cases()),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Event $event): void {})
        ;
    }
}
