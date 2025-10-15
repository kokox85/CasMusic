<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Tests fonctionnels pour le formulaire d'inscription adulte
 */
class FormAdulteTest extends WebTestCase
{
    /**
     * Test : La page du formulaire adulte s'affiche correctement
     */
    public function testPageFormulaireAdulteAffiche(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        // Vérifier que la page charge correctement
        $this->assertResponseIsSuccessful();
        
        // Vérifier que le formulaire est présent
        $this->assertSelectorExists('form');
    }

    /**
     * Test : Le formulaire contient tous les champs obligatoires
     */
    public function testFormulaireContientsLesChamps(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        // Vérifier la présence des champs de l'élève
        $this->assertSelectorExists('input[name*="[nom]"]');
        $this->assertSelectorExists('input[name*="[prenom]"]');
        $this->assertSelectorExists('input[name*="[email]"]');
        $this->assertSelectorExists('input[name*="[telephone_portable]"]');
        $this->assertSelectorExists('input[name*="[adresse_principale]"]');
        
        // Vérifier la présence des champs de l'inscription
        $this->assertSelectorExists('input[name*="[numero_contrat_assurance]"]');
        $this->assertSelectorExists('input[name*="[coefficient_familial]"]');
        
        // Vérifier le bouton de soumission
        $this->assertSelectorExists('button[type="submit"]');
    }

    /**
     * Test : Soumission d'un formulaire avec des données valides
     */
    public function testSoumissionFormulaireValide(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        // Remplir le formulaire
        $form = $crawler->selectButton('Valider')->form([
            'adult[eleve][nom]' => 'Dupont',
            'adult[eleve][prenom]' => 'Jean',
            'adult[eleve][email]' => 'jean.dupont@example.com',
            'adult[eleve][telephone_portable]' => '0612345678',
            'adult[eleve][adresse_principale]' => '123 Rue de la Musique',
            'adult[eleve][date_naissance][day]' => '15',
            'adult[eleve][date_naissance][month]' => '5',
            'adult[eleve][date_naissance][year]' => '1990',
            'adult[eleve][cycle_musical]' => '1',
            'adult[numero_contrat_assurance]' => 'ASS123456',
            'adult[coefficient_familial]' => 'coeff1',
            'adult[discipline_souhaitee]' => 'piano',
            'adult[type_cours]' => 'individuel',
        ]);

        $client->submit($form);

        // Vérifier la redirection vers la page de confirmation
        $this->assertResponseRedirects();
        $client->followRedirect();
        
        // Vérifier qu'on est bien sur la page de confirmation
        $this->assertRouteSame('app_formAdult_confirmation');
    }

    /**
     * Test : Validation - Nom obligatoire
     */
    public function testValidationNomObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        $form = $crawler->selectButton('Valider')->form([
            'adult[eleve][nom]' => '', // Nom vide
            'adult[eleve][prenom]' => 'Jean',
            'adult[eleve][email]' => 'jean.dupont@example.com',
            'adult[eleve][telephone_portable]' => '0612345678',
            'adult[eleve][adresse_principale]' => '123 Rue de la Musique',
            'adult[eleve][date_naissance][day]' => '15',
            'adult[eleve][date_naissance][month]' => '5',
            'adult[eleve][date_naissance][year]' => '1990',
            'adult[eleve][cycle_musical]' => '1',
            'adult[numero_contrat_assurance]' => 'ASS123456',
            'adult[coefficient_familial]' => 'coeff1',
            'adult[discipline_souhaitee]' => 'piano',
            'adult[type_cours]' => 'individuel',
        ]);

        $client->submit($form);

        // Vérifier qu'on reste sur la page du formulaire
        $this->assertResponseIsSuccessful();
        
        // Vérifier la présence d'un message d'erreur
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Email obligatoire
     */
    public function testValidationEmailObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        $form = $crawler->selectButton('Valider')->form([
            'adult[eleve][nom]' => 'Dupont',
            'adult[eleve][prenom]' => 'Jean',
            'adult[eleve][email]' => '', // Email vide
            'adult[eleve][telephone_portable]' => '0612345678',
            'adult[eleve][adresse_principale]' => '123 Rue de la Musique',
            'adult[eleve][date_naissance][day]' => '15',
            'adult[eleve][date_naissance][month]' => '5',
            'adult[eleve][date_naissance][year]' => '1990',
            'adult[eleve][cycle_musical]' => '1',
            'adult[numero_contrat_assurance]' => 'ASS123456',
            'adult[coefficient_familial]' => 'coeff1',
            'adult[discipline_souhaitee]' => 'piano',
            'adult[type_cours]' => 'individuel',
        ]);

        $client->submit($form);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Format email invalide
     */
    public function testValidationFormatEmailInvalide(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        $form = $crawler->selectButton('Valider')->form([
            'adult[eleve][nom]' => 'Dupont',
            'adult[eleve][prenom]' => 'Jean',
            'adult[eleve][email]' => 'email-invalide', // Format invalide
            'adult[eleve][telephone_portable]' => '0612345678',
            'adult[eleve][adresse_principale]' => '123 Rue de la Musique',
            'adult[eleve][date_naissance][day]' => '15',
            'adult[eleve][date_naissance][month]' => '5',
            'adult[eleve][date_naissance][year]' => '1990',
            'adult[eleve][cycle_musical]' => '1',
            'adult[numero_contrat_assurance]' => 'ASS123456',
            'adult[coefficient_familial]' => 'coeff1',
            'adult[discipline_souhaitee]' => 'piano',
            'adult[type_cours]' => 'individuel',
        ]);

        $client->submit($form);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Email interdit
     */
    public function testValidationEmailInterdit(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        $form = $crawler->selectButton('Valider')->form([
            'adult[eleve][nom]' => 'Dupont',
            'adult[eleve][prenom]' => 'Jean',
            'adult[eleve][email]' => 'email@interdit.com', // Email interdit
            'adult[eleve][telephone_portable]' => '0612345678',
            'adult[eleve][adresse_principale]' => '123 Rue de la Musique',
            'adult[eleve][date_naissance][day]' => '15',
            'adult[eleve][date_naissance][month]' => '5',
            'adult[eleve][date_naissance][year]' => '1990',
            'adult[eleve][cycle_musical]' => '1',
            'adult[numero_contrat_assurance]' => 'ASS123456',
            'adult[coefficient_familial]' => 'coeff1',
            'adult[discipline_souhaitee]' => 'piano',
            'adult[type_cours]' => 'individuel',
        ]);

        $client->submit($form);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Téléphone portable obligatoire
     */
    public function testValidationTelephonePortableObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        $form = $crawler->selectButton('Valider')->form([
            'adult[eleve][nom]' => 'Dupont',
            'adult[eleve][prenom]' => 'Jean',
            'adult[eleve][email]' => 'jean.dupont@example.com',
            'adult[eleve][telephone_portable]' => '', // Téléphone vide
            'adult[eleve][adresse_principale]' => '123 Rue de la Musique',
            'adult[eleve][date_naissance][day]' => '15',
            'adult[eleve][date_naissance][month]' => '5',
            'adult[eleve][date_naissance][year]' => '1990',
            'adult[eleve][cycle_musical]' => '1',
            'adult[numero_contrat_assurance]' => 'ASS123456',
            'adult[coefficient_familial]' => 'coeff1',
            'adult[discipline_souhaitee]' => 'piano',
            'adult[type_cours]' => 'individuel',
        ]);

        $client->submit($form);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Format téléphone invalide
     */
    public function testValidationFormatTelephoneInvalide(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        $form = $crawler->selectButton('Valider')->form([
            'adult[eleve][nom]' => 'Dupont',
            'adult[eleve][prenom]' => 'Jean',
            'adult[eleve][email]' => 'jean.dupont@example.com',
            'adult[eleve][telephone_portable]' => '123456', // Format invalide
            'adult[eleve][adresse_principale]' => '123 Rue de la Musique',
            'adult[eleve][date_naissance][day]' => '15',
            'adult[eleve][date_naissance][month]' => '5',
            'adult[eleve][date_naissance][year]' => '1990',
            'adult[eleve][cycle_musical]' => '1',
            'adult[numero_contrat_assurance]' => 'ASS123456',
            'adult[coefficient_familial]' => 'coeff1',
            'adult[discipline_souhaitee]' => 'piano',
            'adult[type_cours]' => 'individuel',
        ]);

        $client->submit($form);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Numéro de contrat d'assurance obligatoire
     */
    public function testValidationNumeroContratObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/formAdult');

        $form = $crawler->selectButton('Valider')->form([
            'adult[eleve][nom]' => 'Dupont',
            'adult[eleve][prenom]' => 'Jean',
            'adult[eleve][email]' => 'jean.dupont@example.com',
            'adult[eleve][telephone_portable]' => '0612345678',
            'adult[eleve][adresse_principale]' => '123 Rue de la Musique',
            'adult[eleve][date_naissance][day]' => '15',
            'adult[eleve][date_naissance][month]' => '5',
            'adult[eleve][date_naissance][year]' => '1990',
            'adult[eleve][cycle_musical]' => '1',
            'adult[numero_contrat_assurance]' => '', // Numéro vide
            'adult[coefficient_familial]' => 'coeff1',
            'adult[discipline_souhaitee]' => 'piano',
            'adult[type_cours]' => 'individuel',
        ]);

        $client->submit($form);

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Page de confirmation affiche les bonnes informations
     */
    public function testPageConfirmationAfficheInformations(): void
    {
        $client = static::createClient();
        
        // D'abord, soumettre un formulaire valide
        $crawler = $client->request('GET', '/formAdult');
        $form = $crawler->selectButton('Valider')->form([
            'adult[eleve][nom]' => 'Dupont',
            'adult[eleve][prenom]' => 'Jean',
            'adult[eleve][email]' => 'jean.dupont@example.com',
            'adult[eleve][telephone_portable]' => '0612345678',
            'adult[eleve][adresse_principale]' => '123 Rue de la Musique',
            'adult[eleve][date_naissance][day]' => '15',
            'adult[eleve][date_naissance][month]' => '5',
            'adult[eleve][date_naissance][year]' => '1990',
            'adult[eleve][cycle_musical]' => '1',
            'adult[numero_contrat_assurance]' => 'ASS123456',
            'adult[coefficient_familial]' => 'coeff1',
            'adult[discipline_souhaitee]' => 'piano',
            'adult[type_cours]' => 'individuel',
        ]);

        $client->submit($form);
        $crawler = $client->followRedirect();

        // Vérifier que les informations sont affichées (en majuscules sur la page)
        $this->assertSelectorTextContains('body', 'DUPONT');
        $this->assertSelectorTextContains('body', 'Jean');
    }
}
