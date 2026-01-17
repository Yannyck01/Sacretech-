<?php

namespace App\Factory;

use App\Entity\Feedback;
use Zenstruck\Foundry\Persistence\PersistentProxyObjectFactory;

final class FeedbackFactory extends PersistentProxyObjectFactory
{
    public function __construct()
    {
    }

    public static function class(): string
    {
        return Feedback::class;
    }

    protected function defaults(): array|callable
    {
        return [
            'comment' => self::faker()->text(255),
            'date' => self::faker()->dateTime(),
            'grade' => self::faker()->numberBetween(1, 5),
            'registration' => RegistrationFactory::new(),
        ];
    }

    protected function initialize(): static
    {
        return $this;
    }
}
