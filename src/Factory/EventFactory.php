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
        $adresses = [
            ['rue' => 'Chemin des Rouais', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Place de l\'Hôtel de Ville', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Rue des Crayères', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Boulevard Louis Roederer', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Avenue de Champagne', 'cp' => '51200', 'ville' => 'Épernay'],
            ['rue' => 'Place Foch', 'cp' => '51000', 'ville' => 'Châlons-en-Champagne'],
            ['rue' => 'Rue de Vesle', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Avenue de Laon', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Rue de l\'Arbalète', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Place de la République', 'cp' => '51000', 'ville' => 'Châlons-en-Champagne'],
            ['rue' => 'Boulevard Joffre', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Rue Gambetta', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Place des Droits de l\'Homme', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Chaussée du Port', 'cp' => '51000', 'ville' => 'Châlons-en-Champagne'],
            ['rue' => 'Avenue Jean Jaurès', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Rue de Talleyrand', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Allée de la Forêt de la Reine', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Rue du Commerce', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => 'Place de la Libération', 'cp' => '51200', 'ville' => 'Épernay'],
            ['rue' => 'Rue du Barbâtre', 'cp' => '51100', 'ville' => 'Reims'],
        ];

        $events = [
            'Vernissage & Code' => 'Exposition des créations numériques des membres et démonstration de projets artistiques interactifs.',
            'Atelier Créatif Hebdo' => 'Séance de travail sur les projets en cours de l\'association, mélangeant design graphique et développement.',
            'AG Champagne Art Dev' => 'Assemblée générale annuelle : bilan des projets culturels et élection du nouveau bureau.',
            'Table Ronde : Art Numérique' => 'Session de brainstorming sur l\'organisation du prochain festival d\'art numérique à Reims.',
            'Table Ronde : Tech & Culture' => 'Discussion ouverte sur l\'impact des nouvelles technologies dans le milieu artistique marnais.',
        ];

        $eventsPicked = self::faker()->randomKey($events);
        $address = self::faker()->randomElement($adresses);
        $date = self::faker()->dateTimeBetween('now', '+1 year');
        $startTime = self::faker()->dateTimeBetween('16:00:00', '18:00:00');
        $endTime = self::faker()->dateTimeBetween('21:00:00', '23:00:00');

        return [
            'address' => rand(1, 150).', '.$address['rue'],
            'city' => $address['ville'],
            'dateEvent' => $date,
            'maxNPeople' => self::faker()->numberBetween(10, 100),
            'name' => $eventsPicked,
            'postalCode' => $address['cp'],
            'startTime' => $startTime,
            'endTime' => $endTime,
            'typeEvent' => self::faker()->randomElement(TypeEvent::cases()),
            'description' => $events[$eventsPicked],
            'sponsors' => SponsorFactory::randomRange(0, 5),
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
