<?php

namespace App\Enums;

enum DocumentCategory: string
{
    case CONTRAT = 'contrat';
    case PLAN = 'plan';
    case PERMIS = 'permis';
    case PHOTO = 'photo';
    case FACTURE = 'facture';
    case AUTRE = 'autre';

    public function getLabel(): string
    {
        return match ($this) {
            self::CONTRAT => 'Contrat',
            self::PLAN => 'Plan',
            self::PERMIS => 'Permis de construire',
            self::PHOTO => 'Photo de chantier',
            self::FACTURE => 'Facture / Devis',
            self::AUTRE => 'Autre',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::CONTRAT => 'danger',
            self::PLAN => 'primary',
            self::PERMIS => 'success',
            self::PHOTO => 'warning',
            self::FACTURE => 'info',
            self::AUTRE => 'gray',
        };
    }
}
