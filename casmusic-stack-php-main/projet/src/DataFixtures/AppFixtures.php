<?php

namespace App\DataFixtures;

use App\Entity\Eleve;
use App\Entity\ResponsableLegal;
use App\Entity\LienEleveRepresentant;
use App\Entity\Inscription;
use App\Entity\Enseignement;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // ============================================
        // Création des responsables légaux
        // ============================================
        
        // Responsable 1
        $responsable1 = new ResponsableLegal();
        $responsable1->setNom('Dubois');
        $responsable1->setPrenom('Marie');
        $responsable1->setTelephonePortable('0623456789');
        $responsable1->setTelephoneProfessionnel('0143567890');
        $responsable1->setEmail('marie.dubois@email.com');
        $manager->persist($responsable1);
        
        // Responsable 2
        $responsable2 = new ResponsableLegal();
        $responsable2->setNom('Martin');
        $responsable2->setPrenom('Pierre');
        $responsable2->setTelephonePortable('0634567890');
        $responsable2->setTelephoneProfessionnel('0145678901');
        $responsable2->setEmail('pierre.martin@email.com');
        $manager->persist($responsable2);
        
        // Responsable 3
        $responsable3 = new ResponsableLegal();
        $responsable3->setNom('Leroy');
        $responsable3->setPrenom('Sophie');
        $responsable3->setTelephonePortable('0645678901');
        $responsable3->setTelephoneProfessionnel(null);
        $responsable3->setEmail('sophie.leroy@email.com');
        $manager->persist($responsable3);
        
        // Responsable 4
        $responsable4 = new ResponsableLegal();
        $responsable4->setNom('Bernard');
        $responsable4->setPrenom('Jean');
        $responsable4->setTelephonePortable('0656789012');
        $responsable4->setTelephoneProfessionnel('0147890123');
        $responsable4->setEmail('jean.bernard@email.com');
        $manager->persist($responsable4);
        
        // Responsable 5
        $responsable5 = new ResponsableLegal();
        $responsable5->setNom('Moreau');
        $responsable5->setPrenom('Catherine');
        $responsable5->setTelephonePortable('0667890123');
        $responsable5->setTelephoneProfessionnel('0149012345');
        $responsable5->setEmail('catherine.moreau@email.com');
        $manager->persist($responsable5);

        // ============================================
        // Création des élèves
        // ============================================
        
        // Élève 1 - Mineur (Lucas Dubois)
        $eleve1 = new Eleve();
        $eleve1->setNom('Dubois');
        $eleve1->setPrenom('Lucas');
        $eleve1->setDateNaissance(new \DateTime('2010-03-15'));
        $eleve1->setAdressePrincipale('12 rue de la Paix, 75001 Paris');
        $eleve1->setCycleMusical('I');
        $eleve1->setTelephonePortable(null);
        $eleve1->setTelephoneDomicile('0123456789');
        $eleve1->setTelephoneProfessionnel(null);
        $eleve1->setEmail(null);
        $manager->persist($eleve1);
        
        // Lien avec responsable 1 (principal)
        $lien1 = new LienEleveRepresentant();
        $lien1->setEleve($eleve1);
        $lien1->setRepresentant($responsable1);
        $lien1->setTypeResponsable('responsable_legal_1');
        $lien1->setEstPrincipal(true);
        $manager->persist($lien1);
        
        // Inscription pour Lucas (année 2025-2026)
        $inscription1 = new Inscription();
        $inscription1->setEleve($eleve1);
        $inscription1->setAnneeScolaire('2025-2026');
        $inscription1->setDateInscription(new \DateTime('2025-09-01'));
        $inscription1->setStatut('validee');
        $inscription1->setNumeroContratAssurance('123456789A');
        $inscription1->setCoefficientFamilial('coeff_1');
    // Discipline et type de cours restreints aux valeurs proposées
    $inscription1->setDisciplineSouhaitee('piano');
    $inscription1->setTypeCours('individuel');
        $inscription1->setObservations('Débutant, très motivé');
        $manager->persist($inscription1);
        
        // Élève 2 - Mineur (Emma Martin)
        $eleve2 = new Eleve();
        $eleve2->setNom('Martin');
        $eleve2->setPrenom('Emma');
        $eleve2->setDateNaissance(new \DateTime('2012-08-22'));
        $eleve2->setAdressePrincipale('45 avenue des Champs, 75008 Paris');
        $eleve2->setCycleMusical('I');
        $eleve2->setTelephonePortable(null);
        $eleve2->setTelephoneDomicile('0198765432');
        $eleve2->setTelephoneProfessionnel(null);
        $eleve2->setEmail(null);
        $manager->persist($eleve2);
        
        // Lien avec responsable 2 (principal)
        $lien2 = new LienEleveRepresentant();
        $lien2->setEleve($eleve2);
        $lien2->setRepresentant($responsable2);
        $lien2->setTypeResponsable('responsable_legal_1');
        $lien2->setEstPrincipal(true);
        $manager->persist($lien2);
        
        // Inscription pour Emma
        $inscription2 = new Inscription();
        $inscription2->setEleve($eleve2);
        $inscription2->setAnneeScolaire('2025-2026');
        $inscription2->setDateInscription(new \DateTime('2025-09-05'));
        $inscription2->setStatut('validee');
        $inscription2->setNumeroContratAssurance('987654321B');
        $inscription2->setCoefficientFamilial('coeff_2');
    $inscription2->setDisciplineSouhaitee('violon');
    $inscription2->setTypeCours('eveil');
        $inscription2->setObservations(null);
        $manager->persist($inscription2);
        
        // Élève 3 - Mineur (Thomas Leroy)
        $eleve3 = new Eleve();
        $eleve3->setNom('Leroy');
        $eleve3->setPrenom('Thomas');
        $eleve3->setDateNaissance(new \DateTime('2009-12-05'));
        $eleve3->setAdressePrincipale('8 boulevard Saint-Germain, 75005 Paris');
        $eleve3->setCycleMusical('II');
        $eleve3->setTelephonePortable(null);
        $eleve3->setTelephoneDomicile('0156789012');
        $eleve3->setTelephoneProfessionnel(null);
        $eleve3->setEmail(null);
        $manager->persist($eleve3);
        
        // Lien avec responsable 3 (principal)
        $lien3 = new LienEleveRepresentant();
        $lien3->setEleve($eleve3);
        $lien3->setRepresentant($responsable3);
        $lien3->setTypeResponsable('responsable_legal_1');
        $lien3->setEstPrincipal(true);
        $manager->persist($lien3);
        
        // Inscription pour Thomas
        $inscription3 = new Inscription();
        $inscription3->setEleve($eleve3);
        $inscription3->setAnneeScolaire('2025-2026');
        $inscription3->setDateInscription(new \DateTime('2025-09-10'));
        $inscription3->setStatut('en_attente');
        $inscription3->setNumeroContratAssurance('456789123C');
        $inscription3->setCoefficientFamilial('coeff_1');
    $inscription3->setDisciplineSouhaitee('guitare');
    $inscription3->setTypeCours('individuel');
        $inscription3->setObservations('En attente de validation du niveau');
        $manager->persist($inscription3);
        
        // Élève 4 - Majeur (Julie Bernard)
        $eleve4 = new Eleve();
        $eleve4->setNom('Bernard');
        $eleve4->setPrenom('Julie');
        $eleve4->setDateNaissance(new \DateTime('1995-06-18'));
        $eleve4->setAdressePrincipale('23 rue Victor Hugo, 92100 Boulogne');
        $eleve4->setCycleMusical('III');
        $eleve4->setTelephonePortable('0678901234');
        $eleve4->setTelephoneDomicile('0145678901');
        $eleve4->setTelephoneProfessionnel('0145678902');
        $eleve4->setEmail('julie.bernard@email.com');
        $manager->persist($eleve4);
        
        // Pas de responsable légal car majeure
        
        // Inscription pour Julie
        $inscription4 = new Inscription();
        $inscription4->setEleve($eleve4);
        $inscription4->setAnneeScolaire('2025-2026');
        $inscription4->setDateInscription(new \DateTime('2025-08-28'));
        $inscription4->setStatut('validee');
        $inscription4->setNumeroContratAssurance('789123456D');
        $inscription4->setCoefficientFamilial('coeff_1');
    $inscription4->setDisciplineSouhaitee('chant');
    $inscription4->setTypeCours('individuel');
        $inscription4->setObservations('Prépare un concours');
        $manager->persist($inscription4);
        
        // Élève 5 - Mineur avec DEUX responsables (Léa Moreau)
        $eleve5 = new Eleve();
        $eleve5->setNom('Moreau');
        $eleve5->setPrenom('Léa');
        $eleve5->setDateNaissance(new \DateTime('2011-11-30'));
        $eleve5->setAdressePrincipale('67 rue de Rivoli, 75004 Paris');
        $eleve5->setCycleMusical('I');
        $eleve5->setTelephonePortable(null);
        $eleve5->setTelephoneDomicile('0167890123');
        $eleve5->setTelephoneProfessionnel(null);
        $eleve5->setEmail(null);
        $manager->persist($eleve5);
        
        // Lien avec responsable 5 (principal)
        $lien5a = new LienEleveRepresentant();
        $lien5a->setEleve($eleve5);
        $lien5a->setRepresentant($responsable5);
        $lien5a->setTypeResponsable('responsable_legal_1');
        $lien5a->setEstPrincipal(true);
        $manager->persist($lien5a);
        
        // Lien avec responsable 4 (secondaire - parents divorcés)
        $lien5b = new LienEleveRepresentant();
        $lien5b->setEleve($eleve5);
        $lien5b->setRepresentant($responsable4);
        $lien5b->setTypeResponsable('responsable_legal_2');
        $lien5b->setEstPrincipal(false);
        $manager->persist($lien5b);
        
        // Inscription pour Léa
        $inscription5 = new Inscription();
        $inscription5->setEleve($eleve5);
        $inscription5->setAnneeScolaire('2025-2026');
        $inscription5->setDateInscription(new \DateTime('2025-09-15'));
        $inscription5->setStatut('validee');
        $inscription5->setNumeroContratAssurance('321654987E');
        $inscription5->setCoefficientFamilial('coeff_3');
    // Choix d'une flûte proposée: traversière ou à bec. Ici: traversière
    $inscription5->setDisciplineSouhaitee('flute_traversiere');
    $inscription5->setTypeCours('eveil');
        $inscription5->setObservations('Parents séparés, garde alternée');
        $manager->persist($inscription5);
        
        // Élève 6 - Majeur (Alexandre Petit)
        $eleve6 = new Eleve();
        $eleve6->setNom('Petit');
        $eleve6->setPrenom('Alexandre');
        $eleve6->setDateNaissance(new \DateTime('1988-04-12'));
        $eleve6->setAdressePrincipale('15 rue de la République, 75011 Paris');
        $eleve6->setCycleMusical('II');
        $eleve6->setTelephonePortable('0689012345');
        $eleve6->setTelephoneDomicile('0178901234');
        $eleve6->setTelephoneProfessionnel('0178901235');
        $eleve6->setEmail('alexandre.petit@email.com');
        $manager->persist($eleve6);
        
        // Inscription pour Alexandre
        $inscription6 = new Inscription();
        $inscription6->setEleve($eleve6);
        $inscription6->setAnneeScolaire('2025-2026');
        $inscription6->setDateInscription(new \DateTime('2025-09-20'));
        $inscription6->setStatut('validee');
        $inscription6->setNumeroContratAssurance('654321987F');
        $inscription6->setCoefficientFamilial('coeff_1');
    // Batterie rattachée aux percussions dans les disciplines proposées
    $inscription6->setDisciplineSouhaitee('percussions');
    $inscription6->setTypeCours('labo');
        $inscription6->setObservations('Expérience en autodidacte');
        $manager->persist($inscription6);
        
        // Élève 7 - Mineur (Sofia Garcia) - partage le même responsable que Lucas
        $eleve7 = new Eleve();
        $eleve7->setNom('Garcia');
        $eleve7->setPrenom('Sofia');
        $eleve7->setDateNaissance(new \DateTime('2013-01-28'));
        $eleve7->setAdressePrincipale('12 rue de la Paix, 75001 Paris');
        $eleve7->setCycleMusical('I');
        $eleve7->setTelephonePortable(null);
        $eleve7->setTelephoneDomicile('0123456789');
        $eleve7->setTelephoneProfessionnel(null);
        $eleve7->setEmail(null);
        $manager->persist($eleve7);
        
        // Lien avec responsable 1 (même responsable que Lucas - frère/soeur ou garde)
        $lien7 = new LienEleveRepresentant();
        $lien7->setEleve($eleve7);
        $lien7->setRepresentant($responsable1);
        $lien7->setTypeResponsable('responsable_legal_1');
        $lien7->setEstPrincipal(true);
        $manager->persist($lien7);
        
        // Inscription pour Sofia
        $inscription7 = new Inscription();
        $inscription7->setEleve($eleve7);
        $inscription7->setAnneeScolaire('2025-2026');
        $inscription7->setDateInscription(new \DateTime('2025-09-02'));
        $inscription7->setStatut('validee');
        $inscription7->setNumeroContratAssurance('147258369G');
        $inscription7->setCoefficientFamilial('coeff_2');
    $inscription7->setDisciplineSouhaitee('violoncelle');
    $inscription7->setTypeCours('individuel');
        $inscription7->setObservations('Même famille que Lucas Dubois');
        $manager->persist($inscription7);

        // ENSEIGNEMENT
        $enseignement1 = new Enseignement();
        $enseignement1->setNom("Éveil musical");
        $enseignement1->setDescription("Cours collectif dès 4 ans pour découvrir la musique à travers le chant, le rythme et le jeu. Objectif : éveiller la curiosité et préparer à la pratique instrumentale.");
        $enseignement1->setImgsrc("img/image1.png");
        $manager->persist($enseignement1);

        $enseignement2 = new Enseignement();
        $enseignement2->setNom("Labo instrumental");
        $enseignement2->setDescription("Atelier collectif dès 7 ans pour expérimenter plusieurs instruments avant de choisir celui à apprendre. Objectif : aider à l’orientation musicale.");
        $enseignement2->setImgsrc("img/image2.png");
        $manager->persist($enseignement2);

        $enseignement3 = new Enseignement();
        $enseignement3->setNom("Parcours individuel");
        $enseignement3->setDescription("Cours individuel d’instrument pour enfants, ados ou adultes, complété par des ateliers collectifs. Objectif : apprentissage technique et expression musicale personnelle.");
        $enseignement3->setImgsrc("img/image3.png");
        $manager->persist($enseignement3);

        // Flush pour enregistrer toutes les données
        $manager->flush();
    }
}
