<?php

namespace Database\Seeders;

use App\Models\Categorie;
use App\Models\Evenement;
use App\Models\Inscription;
use App\Models\Participant;
use App\Models\Personne;
use App\Models\Role;
use App\Models\Utilisateur;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Création des rôles
        $roleAdmin        = Role::firstOrCreate(['nom_role' => 'Administrateur']);
        $roleOrganisateur = Role::firstOrCreate(['nom_role' => 'Organisateur']);
        $roleParticipant  = Role::firstOrCreate(['nom_role' => 'Participant']);

        // Le premier utilisateur qui s'inscrit sera l'administrateur.
        // Aucun compte admin n'est seedé par défaut ici.

        // Compte organisateur de test
        $personneOrga = Personne::create([
            'nom'    => 'Martin',
            'prenom' => 'Marie',
        ]);

        Utilisateur::create([
            'email'        => 'marie.martin@events.fr',
            'mot_de_passe' => Hash::make('password'),
            'tel'          => '0622222222',
            'id_personne'  => $personneOrga->id_personne,
            'id_role'      => $roleOrganisateur->id_role,
        ]);

        // Compte participant de test
        $personneTest = Personne::create([
            'nom'    => 'Dupont',
            'prenom' => 'Jean',
        ]);

        $utilisateurTest = Utilisateur::create([
            'email'        => 'jean.dupont@events.fr',
            'mot_de_passe' => Hash::make('password'),
            'tel'          => '0611111111',
            'id_personne'  => $personneTest->id_personne,
            'id_role'      => $roleParticipant->id_role,
        ]);

        Participant::create([
            'id_user' => $utilisateurTest->id_user,
        ]);

        // Catégories
        $categories = [
            ['libelle' => 'Musique',       'description' => 'Concerts, festivals, soirées musicales'],
            ['libelle' => 'Sport',         'description' => 'Compétitions, tournois, événements sportifs'],
            ['libelle' => 'Culture',       'description' => 'Expositions, théâtre, cinéma, art'],
            ['libelle' => 'Gastronomie',   'description' => 'Dégustations, restaurants, food events'],
            ['libelle' => 'Technologie',   'description' => 'Conférences tech, hackathons, meetups'],
            ['libelle' => 'Bien-être',     'description' => 'Yoga, méditation, développement personnel'],
            ['libelle' => 'Networking',    'description' => 'Rencontres professionnelles, afterworks'],
            ['libelle' => 'Éducation',     'description' => 'Formations, ateliers, séminaires'],
        ];

        $cats = [];
        foreach ($categories as $cat) {
            $cats[$cat['libelle']] = Categorie::create($cat);
        }

        // Récupérer les utilisateurs créés
        $orga = Utilisateur::where('email', 'marie.martin@events.fr')->first();

        // Organisateur supplémentaire
        $personneOrga2 = Personne::create(['nom' => 'Bernard', 'prenom' => 'Lucas']);
        $orga2 = Utilisateur::create([
            'email'        => 'lucas.bernard@events.fr',
            'mot_de_passe' => Hash::make('password'),
            'tel'          => '0633333333',
            'id_personne'  => $personneOrga2->id_personne,
            'id_role'      => $roleOrganisateur->id_role,
        ]);

        // Participants supplémentaires
        $participants = [
            ['nom' => 'Leroy',   'prenom' => 'Sophie',   'email' => 'sophie.leroy@events.fr',   'tel' => '0644444444'],
            ['nom' => 'Moreau',  'prenom' => 'Thomas',   'email' => 'thomas.moreau@events.fr',  'tel' => '0655555555'],
            ['nom' => 'Garnier', 'prenom' => 'Camille',  'email' => 'camille.garnier@events.fr','tel' => '0666666666'],
        ];

        $utilisateursParticipants = [];
        foreach ($participants as $p) {
            $personne = Personne::create(['nom' => $p['nom'], 'prenom' => $p['prenom']]);
            $utilisateur = Utilisateur::create([
                'email'        => $p['email'],
                'mot_de_passe' => Hash::make('password'),
                'tel'          => $p['tel'],
                'id_personne'  => $personne->id_personne,
                'id_role'      => $roleParticipant->id_role,
            ]);
            $participant = Participant::create(['id_user' => $utilisateur->id_user]);
            $utilisateursParticipants[] = ['utilisateur' => $utilisateur, 'participant' => $participant];
        }

        // Récupérer le participant de jean.dupont
        $jeanParticipant = Participant::where('id_user', $utilisateurTest->id_user)->first();

        // Événements
        $now = now();

        $evenements = [
            // Planifiés (visibles sur le site)
            [
                'titre'          => 'Festival de Jazz de Cotonou',
                'description'    => "Le plus grand festival de jazz d'Île-de-France revient pour une édition exceptionnelle. Trois jours de concerts avec des artistes nationaux et internationaux. Jazz manouche, bebop, fusion : tous les styles sont représentés. Venez vibrer au rythme de la musique dans un cadre exceptionnel.",
                'lieu'           => 'Place de l\'Étoile Rouge, Cotonou',
                'capacite'       => 500,
                'date_debut'     => $now->copy()->addDays(15)->setHour(18)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(18)->setHour(23)->setMinute(0),
                'statut'         => 'Planifié',
                'id_categorie'   => $cats['Musique']->id_categorie,
                'id_organisateur'=> $orga->id_user,
            ],
            [
                'titre'          => 'Tournoi de Football Amateur de Porto-Novo',
                'description'    => "Rejoignez notre tournoi annuel de football ouvert à tous les clubs amateurs de la région. Format à élimination directe avec 16 équipes participantes. Des prix à gagner pour les trois premières équipes. Restauration sur place tout au long de la journée.",
                'lieu'           => 'Stade de l\'Amitié Charles de Gaulle, Cotonou',
                'capacite'       => 300,
                'date_debut'     => $now->copy()->addDays(20)->setHour(9)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(20)->setHour(20)->setMinute(0),
                'statut'         => 'Planifié',
                'id_categorie'   => $cats['Sport']->id_categorie,
                'id_organisateur'=> $orga2->id_user,
            ],
            [
                'titre'          => 'Exposition Art Contemporain — "Limites"',
                'description'    => "Une exposition immersive qui explore les frontières de l'art contemporain. Une trentaine d'artistes émergents présentent leurs œuvres autour du thème des limites : limites physiques, mentales, sociales. Installations, peintures, sculptures et performances au programme.",
                'lieu'           => 'Centre Culturel Français de Cotonou',
                'capacite'       => 150,
                'date_debut'     => $now->copy()->addDays(5)->setHour(10)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(35)->setHour(20)->setMinute(0),
                'statut'         => 'Planifié',
                'id_categorie'   => $cats['Culture']->id_categorie,
                'id_organisateur'=> $orga->id_user,
            ],
            [
                'titre'          => 'Conférence Tech — Intelligence Artificielle & Emploi',
                'description'    => "Comment l'IA transforme-t-elle le marché du travail ? Des experts de renom débattent des impacts de l'intelligence artificielle sur les métiers de demain. Panels de discussion, démonstrations live et session de networking. Accessible à tous les professionnels du secteur.",
                'lieu'           => 'Palais des Congrès de Cotonou',
                'capacite'       => 800,
                'date_debut'     => $now->copy()->addDays(30)->setHour(9)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(30)->setHour(18)->setMinute(0),
                'statut'         => 'Planifié',
                'id_categorie'   => $cats['Technologie']->id_categorie,
                'id_organisateur'=> $orga2->id_user,
            ],
            [
                'titre'          => 'Afterwork Networking — Startups & Investisseurs',
                'description'    => "Rencontrez des investisseurs et des entrepreneurs lors de cet afterwork exclusif. Speed meetings, pitches express et cocktails dînatoires dans une ambiance conviviale. Idéal pour développer votre réseau professionnel et trouver de nouvelles opportunités de collaboration.",
                'lieu'           => 'Hôtel du Lac, Cotonou',
                'capacite'       => 120,
                'date_debut'     => $now->copy()->addDays(10)->setHour(19)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(10)->setHour(22)->setMinute(30),
                'statut'         => 'Planifié',
                'id_categorie'   => $cats['Networking']->id_categorie,
                'id_organisateur'=> $orga->id_user,
            ],
            [
                'titre'          => 'Atelier Cuisine Béninoise',
                'description'    => "Apprenez à préparer les grands classiques de la cuisine béninoise avec notre chef local. Au menu : amiwo, gbègiri, sauce gombo et igname pilée. Cours interactif en petit groupe suivi d'une dégustation conviviale. Tous niveaux acceptés, tabliers fournis.",
                'lieu'           => 'Centre Artisanal de Cotonou',
                'capacite'       => 20,
                'date_debut'     => $now->copy()->addDays(8)->setHour(14)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(8)->setHour(18)->setMinute(0),
                'statut'         => 'Planifié',
                'id_categorie'   => $cats['Gastronomie']->id_categorie,
                'id_organisateur'=> $orga2->id_user,
            ],
            [
                'titre'          => 'Retraite Yoga & Méditation',
                'description'    => "Un week-end ressourçant pour vous reconnecter à vous-même. Au programme : sessions de yoga hatha et vinyasa, méditations guidées, ateliers de respiration et temps libres en pleine nature. Hébergement en gîte inclus, repas végétariens biologiques.",
                'lieu'           => 'Domaine de la Paix, Ouidah',
                'capacite'       => 25,
                'date_debut'     => $now->copy()->addDays(25)->setHour(16)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(27)->setHour(14)->setMinute(0),
                'statut'         => 'Planifié',
                'id_categorie'   => $cats['Bien-être']->id_categorie,
                'id_organisateur'=> $orga->id_user,
            ],
            [
                'titre'          => 'Formation Développement Web — React & Laravel',
                'description'    => "Formation intensive de deux jours sur les frameworks les plus demandés du marché. Journée 1 : React et l'écosystème JavaScript moderne. Journée 2 : Laravel et les APIs RESTful. Exercices pratiques, projets réels et certification à l'issue de la formation.",
                'lieu'           => 'Incubateur BeninCode, Cotonou',
                'capacite'       => 30,
                'date_debut'     => $now->copy()->addDays(40)->setHour(9)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(41)->setHour(17)->setMinute(30),
                'statut'         => 'Planifié',
                'id_categorie'   => $cats['Éducation']->id_categorie,
                'id_organisateur'=> $orga2->id_user,
            ],
            // En cours
            [
                'titre'          => 'Hackathon Tech Bénin 2026',
                'description'    => "48 heures pour innover en faveur de l'environnement. Rejoignez des équipes pluridisciplinaires et développez des solutions technologiques durables. Mentors experts, API partenaires et un jury de haut niveau. Prix : 10 000 € et accompagnement startup.",
                'lieu'           => 'Incubateur Tech Hub, Cotonou',
                'capacite'       => 200,
                'date_debut'     => $now->copy()->subDays(1)->setHour(18)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(1)->setHour(18)->setMinute(0),
                'statut'         => 'En cours',
                'id_categorie'   => $cats['Technologie']->id_categorie,
                'id_organisateur'=> $orga->id_user,
            ],
            // Terminés
            [
                'titre'          => 'Concert de Musique Traditionnelle Béninoise',
                'description'    => "Un concert exceptionnel dédié aux rythmes et mélodies de la musique traditionnelle béninoise. Percussions vodoun, balafons et chorales traditionnelles se succèdent sur scène. Une soirée culturelle inoubliable pour célébrer le patrimoine musical du Bénin.",
                'lieu'           => 'Centre Culturel Artistique de Cotonou',
                'capacite'       => 2400,
                'date_debut'     => $now->copy()->subDays(10)->setHour(20)->setMinute(0),
                'date_fin'       => $now->copy()->subDays(10)->setHour(22)->setMinute(30),
                'statut'         => 'Terminé',
                'id_categorie'   => $cats['Musique']->id_categorie,
                'id_organisateur'=> $orga->id_user,
            ],
            [
                'titre'          => 'Salon du Bien-être & Médecines Traditionnelles',
                'description'    => "Découvrez les dernières tendances du bien-être et des médecines alternatives. Plus de 80 exposants : naturopathes, ostéopathes, praticiens de l'ayurveda, aromathérapeutes. Conférences gratuites, ateliers pratiques et consultations découverte.",
                'lieu'           => 'Palais des Sports de Parakou',
                'capacite'       => 1000,
                'date_debut'     => $now->copy()->subDays(15)->setHour(10)->setMinute(0),
                'date_fin'       => $now->copy()->subDays(13)->setHour(19)->setMinute(0),
                'statut'         => 'Terminé',
                'id_categorie'   => $cats['Bien-être']->id_categorie,
                'id_organisateur'=> $orga2->id_user,
            ],
            // En attente de validation
            [
                'titre'          => 'Soirée Afrobeat — Club Night Cotonou',
                'description'    => "Une nuit de musique afrobeat avec trois artistes béninois en live et en DJ set. Afrobeats, coupé-décalé et sons afro-urbains : une sélection musicale explosive pour une ambiance unique. Bar ouvert jusqu\'à 5h du matin.",
                'lieu'           => 'Le Palm Beach Club, Cotonou',
                'capacite'       => 600,
                'date_debut'     => $now->copy()->addDays(7)->setHour(22)->setMinute(0),
                'date_fin'       => $now->copy()->addDays(8)->setHour(5)->setMinute(0),
                'statut'         => 'En attente',
                'id_categorie'   => $cats['Musique']->id_categorie,
                'id_organisateur'=> $orga2->id_user,
            ],
        ];

        $evenementsCreated = [];
        foreach ($evenements as $evt) {
            $evenementsCreated[] = Evenement::create($evt);
        }

        // Inscriptions de test (sur les événements planifiés)
        $planifies = collect($evenementsCreated)->where('statut', 'Planifié')->values();

        // Jean Dupont s'inscrit aux 3 premiers événements planifiés
        foreach ($planifies->take(3) as $evt) {
            Inscription::create([
                'id_participant' => $jeanParticipant->id_participant,
                'id_evenement'   => $evt->id_evenement,
                'statut'           => 'Confirmée',
                'date_inscription' => now(),
            ]);
        }

        // Sophie Leroy s'inscrit aux 2 premiers
        $sophieParticipant = $utilisateursParticipants[0]['participant'];
        foreach ($planifies->take(2) as $evt) {
            Inscription::create([
                'id_participant' => $sophieParticipant->id_participant,
                'id_evenement'   => $evt->id_evenement,
                'statut'           => 'Confirmée',
                'date_inscription' => now(),
            ]);
        }

        // Thomas Moreau s'inscrit à 1 événement
        $thomasParticipant = $utilisateursParticipants[1]['participant'];
        Inscription::create([
            'id_participant' => $thomasParticipant->id_participant,
            'id_evenement'   => $planifies->first()->id_evenement,
            'statut'           => 'En attente',
            'date_inscription' => now(),
        ]);
    }
}
