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
        $date = self::faker()->dateTimeBetween('now', '+1 year');
        $startTime = self::faker()->dateTimeBetween('16:00:00', '18:00:00');
        $endTime = self::faker()->dateTimeBetween('21:00:00', '23:00:00');

        return [
            'address' => self::faker()->streetAddress(),
            'city' => self::faker()->city(),
            'dateEvent' => $date,
            'maxNPeople' => self::faker()->numberBetween(10, 100),
            'name' => self::faker()->sentence(3),
            'postalCode' => self::faker()->postcode(),
            'startTime' => $startTime,
            'endTime' => $endTime,
            'typeEvent' => self::faker()->randomElement(TypeEvent::cases()),
            'description' => self::faker()->realText(200),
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
