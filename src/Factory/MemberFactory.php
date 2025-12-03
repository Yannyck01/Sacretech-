<?php

namespace App\Factory;

use App\Entity\Member;
use Zenstruck\Foundry\LazyValue;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

final class MemberFactory extends PersistentObjectFactory
{
    #[\\Override]
    public static function class(): string
    {
        return Member::class;
    }

    #[\\Override]
    protected function defaults(): array|callable
    {
        $faker = self::faker();

        $firstName = $faker->firstName();
        $lastName = $faker->lastName();
        $domain = $faker->freeEmailDomain();
        $email = strtolower($firstName) . '.' . strtolower($lastName) . '@' . $domain;

        $plainPassword = $faker->password();

        return [
            'sha512Pass' => LazyValue::new(fn () => hash('sha512', $plainPassword)),
            'firstName' => $firstName,
            'lastName' => $lastName,
            'email' => $email,
            'address' => $faker->optional()->streetAddress(),
            'postalCode' => $faker->optional()->postcode(),
            'city' => $faker->optional()->city(),
            'phoneNum' => $faker->optional()->phoneNumber(),
        ];
    }

    #[\\Override]
    protected function initialize(): static
    {
        return $this;
    }
}
