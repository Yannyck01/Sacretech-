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
            ['rue' => '9 Place de l\'Hôtel de Ville', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '17 Rue des Crayères', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '73 Avenue de Champagne', 'cp' => '51200', 'ville' => 'Épernay'],
            ['rue' => '1 Place Foch', 'cp' => '51000', 'ville' => 'Châlons-en-Champagne'],
            ['rue' => '52 Rue de Vesle', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '450 Avenue de Laon', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '12 Rue de l\'Arbalète', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '1 Place de la République', 'cp' => '51000', 'ville' => 'Châlons-en-Champagne'],
            ['rue' => '43 Boulevard Joffre', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '86 Rue Gambetta', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '1 Place des Droits de l\'Homme', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '2 Chaussée du Port', 'cp' => '51000', 'ville' => 'Châlons-en-Champagne'],
            ['rue' => '152 Avenue Jean Jaurès', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '24 Rue de Talleyrand', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '35 Rue du Commerce', 'cp' => '51100', 'ville' => 'Reims'],
            ['rue' => '115 Rue du Barbâtre', 'cp' => '51100', 'ville' => 'Reims'],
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
        $maxNbPeople = self::faker()->numberBetween(10, 100);

        return [
            'address' => $address['rue'],
            'city' => $address['ville'],
            'dateEvent' => $date,
            'maxNPeople' => $maxNbPeople,
            'name' => $eventsPicked,
            'postalCode' => $address['cp'],
            'startTime' => $startTime,
            'endTime' => $endTime,
            'typeEvent' => self::faker()->randomElement(TypeEvent::cases()),
            'description' => $events[$eventsPicked],
            'sponsors' => SponsorFactory::repository()->count() < 5
                ? SponsorFactory::createMany(5)
                : SponsorFactory::randomRange(0, 5),
        ];
    }

    /**
     * @see https://symfony.com/bundles/ZenstruckFoundryBundle/current/index.html#initialization
     */
    #[\Override]
    protected function initialize(): static
    {
        return $this->afterInstantiate(function(Event $event): void {
            $max = $event->getMaxNPeople() ?? 10;

            $countInDb = MemberFactory::repository()->count();

            $nbParticipants = rand(0, min($max, $countInDb, 10));

                if ($nbParticipants > 0) {
                    $members = MemberFactory::randomSet($nbParticipants);

                    foreach ($members as $member) {
                        RegistrationFactory::createOne([
                            'event'  => $event,
                            'member' => $member,
                        ]);
                    }
                }
            });
    }
}
