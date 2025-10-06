<?php

namespace App\DataFixtures;

use App\Entity\Eleves;
use App\Entity\ResponsableLegal;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
    // Création des responsables légaux
        
        // Responsable 1
        $responsable1 = new ResponsableLegal();
        $responsable1->setNom('Dubois');
        $responsable1->setPrenom('Marie');
        $responsable1->setAdresse('12 rue de la Paix, 75001 Paris');
        $responsable1->setEmail('marie.dubois@email.com');
        $responsable1->setTelephone('0123456789');
        $manager->persist($responsable1);
        
        // Responsable 2
        $responsable2 = new ResponsableLegal();
        $responsable2->setNom('Martin');
        $responsable2->setPrenom('Pierre');
        $responsable2->setAdresse('45 avenue des Champs, 75008 Paris');
        $responsable2->setEmail('pierre.martin@email.com');
        $responsable2->setTelephone('0987654321');
        $manager->persist($responsable2);
        
        // Responsable 3
        $responsable3 = new ResponsableLegal();
        $responsable3->setNom('Leroy');
        $responsable3->setPrenom('Sophie');
        $responsable3->setAdresse('8 boulevard Saint-Germain, 75005 Paris');
        $responsable3->setEmail('sophie.leroy@email.com');
        $responsable3->setTelephone('0156789123');
        $manager->persist($responsable3);
        
        // Responsable 4
        $responsable4 = new ResponsableLegal();
        $responsable4->setNom('Bernard');
        $responsable4->setPrenom('Jean');
        $responsable4->setAdresse('23 rue Victor Hugo, 92100 Boulogne');
        $responsable4->setEmail('jean.bernard@email.com');
        $responsable4->setTelephone('0145678912');
        $manager->persist($responsable4);
        
        // Responsable 5
        $responsable5 = new ResponsableLegal();
        $responsable5->setNom('Moreau');
        $responsable5->setPrenom('Catherine');
        $responsable5->setAdresse('67 rue de Rivoli, 75004 Paris');
        $responsable5->setEmail('catherine.moreau@email.com');
        $responsable5->setTelephone('0167891234');
        $manager->persist($responsable5);

        // Création des élèves
        
        // Élève 1 - Mineur
        $eleve1 = new Eleves();
        $eleve1->setNom('Dubois');
        $eleve1->setPrenom('Lucas');
        $eleve1->setDateNaissance(new \DateTime('2010-03-15'));
        $eleve1->setAdresse('12 rue de la Paix, 75001 Paris');
        $eleve1->setEmail('lucas.dubois@email.com');
        $eleve1->setTelephone('0612345678');
        $eleve1->setTelephoneDomicile('0123456789');
        $eleve1->setTelephoneProfessionnel(null);
        $eleve1->setMineur(true);
        $eleve1->setCours('Piano');
        $eleve1->setCycleMusical(1);
        $eleve1->setCoeffFamiial(1.0);
        $eleve1->setNumeroAssurance('123456789A');
        $eleve1->addLienEleveRepresentant($responsable1);
        $manager->persist($eleve1);
        
        // Élève 2 - Mineur
        $eleve2 = new Eleves();
        $eleve2->setNom('Martin');
        $eleve2->setPrenom('Emma');
        $eleve2->setDateNaissance(new \DateTime('2012-08-22'));
        $eleve2->setAdresse('45 avenue des Champs, 75008 Paris');
        $eleve2->setEmail('emma.martin@email.com');
        $eleve2->setTelephone('0623456789');
        $eleve2->setTelephoneDomicile('0987654321');
        $eleve2->setTelephoneProfessionnel(null);
        $eleve2->setMineur(true);
        $eleve2->setCours('Violon');
        $eleve2->setCycleMusical(1);
        $eleve2->setCoeffFamiial(0.8);
        $eleve2->setNumeroAssurance('987654321B');
        $eleve2->addLienEleveRepresentant($responsable2);
        $manager->persist($eleve2);
        
        // Élève 3 - Mineur
        $eleve3 = new Eleves();
        $eleve3->setNom('Leroy');
        $eleve3->setPrenom('Thomas');
        $eleve3->setDateNaissance(new \DateTime('2009-12-05'));
        $eleve3->setAdresse('8 boulevard Saint-Germain, 75005 Paris');
        $eleve3->setEmail('thomas.leroy@email.com');
        $eleve3->setTelephone('0634567890');
        $eleve3->setTelephoneDomicile('0156789123');
        $eleve3->setTelephoneProfessionnel(null);
        $eleve3->setMineur(true);
        $eleve3->setCours('Guitare');
        $eleve3->setCycleMusical(2);
        $eleve3->setCoeffFamiial(1.2);
        $eleve3->setNumeroAssurance('456789123C');
        $eleve3->addLienEleveRepresentant($responsable3);
        $manager->persist($eleve3);
        
        // Élève 4 - Majeur
        $eleve4 = new Eleves();
        $eleve4->setNom('Bernard');
        $eleve4->setPrenom('Julie');
        $eleve4->setDateNaissance(new \DateTime('1995-06-18'));
        $eleve4->setAdresse('23 rue Victor Hugo, 92100 Boulogne');
        $eleve4->setEmail('julie.bernard@email.com');
        $eleve4->setTelephone('0645678901');
        $eleve4->setTelephoneDomicile('0145678912');
        $eleve4->setTelephoneProfessionnel('0145678913');
        $eleve4->setMineur(false);
        $eleve4->setCours('Chant');
        $eleve4->setCycleMusical(3);
        $eleve4->setCoeffFamiial(1.0);
        $eleve4->setNumeroAssurance('789123456D');
        // Pas de responsable légal car majeure
        $manager->persist($eleve4);
        
        // Élève 5 - Mineur avec deux responsables
        $eleve5 = new Eleves();
        $eleve5->setNom('Moreau');
        $eleve5->setPrenom('Léa');
        $eleve5->setDateNaissance(new \DateTime('2011-11-30'));
        $eleve5->setAdresse('67 rue de Rivoli, 75004 Paris');
        $eleve5->setEmail('lea.moreau@email.com');
        $eleve5->setTelephone('0656789012');
        $eleve5->setTelephoneDomicile('0167891234');
        $eleve5->setTelephoneProfessionnel(null);
        $eleve5->setMineur(true);
        $eleve5->setCours('Flûte');
        $eleve5->setCycleMusical(1);
        $eleve5->setCoeffFamiial(0.9);
        $eleve5->setNumeroAssurance('321654987E');
        $eleve5->addLienEleveRepresentant($responsable5);
        $eleve5->addLienEleveRepresentant($responsable4); // Deuxième responsable (ex: parents divorcés)
        $manager->persist($eleve5);
        
        // Élève 6 - Majeur
        $eleve6 = new Eleves();
        $eleve6->setNom('Petit');
        $eleve6->setPrenom('Alexandre');
        $eleve6->setDateNaissance(new \DateTime('1988-04-12'));
        $eleve6->setAdresse('15 rue de la République, 75011 Paris');
        $eleve6->setEmail('alexandre.petit@email.com');
        $eleve6->setTelephone('0667890123');
        $eleve6->setTelephoneDomicile('0178912345');
        $eleve6->setTelephoneProfessionnel('0178912346');
        $eleve6->setMineur(false);
        $eleve6->setCours('Batterie');
        $eleve6->setCycleMusical(2);
        $eleve6->setCoeffFamiial(1.0);
        $eleve6->setNumeroAssurance('654321987F');
        $manager->persist($eleve6);
        
        // Élève 7 - Mineur
        $eleve7 = new Eleves();
        $eleve7->setNom('Garcia');
        $eleve7->setPrenom('Sofia');
        $eleve7->setDateNaissance(new \DateTime('2013-01-28'));
        $eleve7->setAdresse('33 avenue Mozart, 75016 Paris');
        $eleve7->setEmail('sofia.garcia@email.com');
        $eleve7->setTelephone('0678901234');
        $eleve7->setTelephoneDomicile('0189123456');
        $eleve7->setTelephoneProfessionnel(null);
        $eleve7->setMineur(true);
        $eleve7->setCours('Violoncelle');
        $eleve7->setCycleMusical(1);
        $eleve7->setCoeffFamiial(0.7);
        $eleve7->setNumeroAssurance('147258369G');
        $eleve7->addLienEleveRepresentant($responsable1); // Partage le même responsable que Lucas
        $manager->persist($eleve7);

        $manager->flush();
    }
}