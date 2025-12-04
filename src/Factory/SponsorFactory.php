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
        $description = $faker->text();
        $url = $faker->url();
        $logo = $faker->imageUrl();


        return [
            'contactNumber' => self::faker()->text(10),
            'email' => self::faker()->text(150),
            'name' => self::faker()->text(30),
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

    public function normalize($text): string|array|null
    {
        $text = mb_strtolower($this->transliterator->transliterate($text));
        preg_replace('/[^a-z]/', '-', $text);

        return $text;

    }
}
