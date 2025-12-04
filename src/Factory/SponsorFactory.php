<?php

namespace App\Factory;

use AllowDynamicProperties;
use App\Entity\Sponsor;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Sponsor>
 */
#[AllowDynamicProperties] final class SponsorFactory extends PersistentObjectFactory
{
    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#factories-as-services
     *
     * @todo inject services if required
     */
    public function __construct()
    {
        parent::__construct();
        $this->transliterator = \Transliterator::create('Latin-ASCII');
    }

    #[\Override]
    public static function class(): string
    {
        return Sponsor::class;
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#model-factories
     *
     * @todo add your default values here
     */
    #[\Override]
    protected function defaults(): array|callable
    {
        $faker = self::faker();
        $name = $faker->name;
        $domain = $faker->freeEmailDomain();
        $description = $faker->text();
        $url = $faker->url();
        $logo = $faker->imageUrl();
        $city = $faker->city();
        $postalCode = $faker->postcode();

        $normalizedName = $this->normalizeName($name);
        $email = sprintf('%s.%s@%s', $normalizedName, $domain, $domain);


        return [
            'contactNumber' => $this->normalizePhone($faker->optional()->phoneNumber()),
            'email' => $email,
            'name' => $name,
            'webSiteUrl' =>$url,
            'description' => $description,
            'logo' => $logo,
            'city' => $city,
            'postalCode' => $postalCode,
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this
            // ->afterInstantiate(function(Sponsor $sponsor): void {})
        ;
    }

    public function normalizeName($text): string|array|null
    {
        $text = mb_strtolower($this->transliterator->transliterate($text));
        preg_replace('/[^a-z]/', '-', $text);

        return $text;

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
