<?php
declare(strict_types=1);

namespace App\Automation;

final class Templates
{
    public static function list(): array
    {
        return [
            'SALUTATION' => "Bonjour ! Comment puis-je vous aider aujourd'hui ? 😊",
            'HORAIRE' => "Nos horaires d'ouverture :\n• Lundi-Vendredi : 9h-18h\n• Samedi : 9h-12h\n• Dimanche : Fermé",
            'MERCI' => "Merci pour votre message ! Nous revenons vers vous dans les plus brefs délais. 🙏",
            'PRIX' => "Pour connaître nos tarifs, pouvez-vous me préciser votre demande ?",
            'RENDEZ_VOUS' => "Pour prendre rendez-vous, quel jour et créneau vous conviendrait ?",
            'CONTACT' => "Vous pouvez nous joindre au +212665449486 ou par email à contact@votreentreprise.com",
            'AU_REVOIR' => "Merci de nous avoir contacté ! Bonne journée ! 👋",
            'DEMANDE_INFO' => "J'ai bien noté votre demande. Un de nos experts vous recontacte rapidement."
        ];
    }
}


