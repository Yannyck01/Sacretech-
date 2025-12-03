<?php

namespace App\Factory;

use App\Entity\Member;
use Zenstruck\Foundry\LazyValue;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;
use Transliterator;

/**
 * @extends PersistentObjectFactory<Member>
 */
final class MemberFactory extends PersistentObjectFactory
{
    private Transliterator $transliterator;

    public function __construct()
    {
        parent::__construct();
        $this->transliterator = Transliterator::create('Any-Lower; Latin-ASCII');
    }

    #[\Override]
    public static function class(): string
    {
        return Member::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        $faker = self::faker();

        $firstName = $faker->firstName();
        $lastName = $faker->lastName();
        $domain = $faker->freeEmailDomain();

        $normalizedFirstname = $this->normalizeName($firstName);
        $normalizedLastname = $this->normalizeName($lastName);
        $email = sprintf('%s.%s@%s', $normalizedFirstname, $normalizedLastname, $domain);

        $plainPassword = $faker->password();

        $postal = $faker->optional()->numerify('#####');

        return [
            'sha512Pass' => LazyValue::new(fn () => hash('sha512', $plainPassword)),
            'firstName' => $firstName,
            'lastName' => $lastName,
            'email' => $email,
            'address' => $faker->optional()->streetAddress(),
            'postalCode' => $postal,
            'city' => $faker->optional()->city(),
            'phoneNum' => $faker->optional()->phoneNumber(),
        ];
    }

    #[\Override]
    protected function initialize(): static
    {
        return $this;
    }

    protected function normalizeName(string $name): string
    {
        $value = $this->transliterator->transliterate($name);

        return preg_replace('/[^a-z0-9]/', '-', strtolower($value));
    }
}