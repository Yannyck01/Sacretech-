<?php

namespace App\Factory;

use App\Entity\Member;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Zenstruck\Foundry\LazyValue;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;
use Transliterator;

/**
 * @extends PersistentObjectFactory<Member>
 */
final class MemberFactory extends PersistentObjectFactory
{
    private Transliterator $transliterator;

    public function __construct(private UserPasswordHasherInterface $passwordHasher)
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

        $plainPassword = 'password';

        $postal = $faker->optional()->numerify('#####');

        return [
            'password' => $this->passwordHasher->hashPassword(new Member(), $plainPassword),
            'sha512Pass' => LazyValue::new(fn () => hash('sha512', $plainPassword)),
            'firstName' => $firstName,
            'lastName' => $lastName,
            'email' => $email,
            'address' => $faker->optional()->streetAddress(),
            'postalCode' => $postal,
            'city' => $faker->optional()->city(),
            'phoneNum' => $this->normalizePhone($faker->optional()->phoneNumber()),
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

    protected function normalizePhone(?string $raw): ?string
    {
        if (null === $raw) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', $raw);
        if (str_starts_with($digits, '33') && strlen($digits) > 9) {
            $digits = substr($digits, 2);
        }
        if (strlen($digits) > 10) {
            $digits = substr($digits, -10);
        }
        if (strlen($digits) !== 10) {
            return null;
        }

        $parts = str_split($digits, 2);

        return $parts[0] . ' ' . $parts[1] . ' ' . $parts[2] . ' ' . $parts[3] . ' ' . $parts[4];
    }
}