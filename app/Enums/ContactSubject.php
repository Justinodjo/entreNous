<?php

namespace App\Enums;

enum ContactSubject: string
{
    // Formulaire « Contact »
    case Question = 'question';
    case WaitingList = 'waiting_list';
    case SectorProposal = 'sector_proposal';
    case Press = 'press';
    case Other = 'other';
    // Formulaire « Partenaires »
    case HostRestaurant = 'host_restaurant';
    case Sponsor = 'sponsor';

    public function label(): string
    {
        return match ($this) {
            self::Question => 'Une question sur un dîner',
            self::WaitingList => 'Liste d\'attente',
            self::SectorProposal => 'Proposer un secteur',
            self::Press => 'Presse',
            self::Other => 'Autre',
            self::HostRestaurant => 'Accueillir un dîner',
            self::Sponsor => 'Devenir partenaire',
        };
    }

    /** @return array<int, self> */
    public static function forContact(): array
    {
        return [self::Question, self::WaitingList, self::SectorProposal, self::Press, self::Other];
    }

    /** @return array<int, self> */
    public static function forPartners(): array
    {
        return [self::HostRestaurant, self::Sponsor];
    }
}
