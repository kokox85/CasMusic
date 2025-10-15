<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Tests fonctionnels pour le formulaire d'inscription mineur
 */
class FormMineurTest extends WebTestCase
{
    /**
     * Test : La page du formulaire mineur s'affiche correctement
     */
    public function testPageFormulaireMineurAffiche(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('form');
    }

    /**
     * Test : Le formulaire contient tous les champs obligatoires
     */
    public function testFormulaireContientsLesChamps(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $this->assertSelectorExists('input[name*="[nom]"]');
        $this->assertSelectorExists('input[name*="[prenom]"]');
        $this->assertSelectorExists('input[name*="[adresse_principale]"]');
        $this->assertSelectorExists('input[name*="[responsable]"]');
        $this->assertSelectorExists('select[name*="[lien_parente]"], input[name*="[lien_parente]"]');
        $this->assertSelectorExists('button[type="submit"]');
    }

    /**
     * Test : Soumission d'un formulaire avec des données valides
     */
    public function testSoumissionFormulaireValide(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseRedirects();
        $client->followRedirect();
        $this->assertRouteSame('app_form_enfant_confirmation');
    }

    /**
     * Test : Validation - Nom de l'élève obligatoire
     */
    public function testValidationNomEleveObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => '',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Prénom de l'élève obligatoire
     */
    public function testValidationPrenomEleveObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => '',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Adresse de l'élève obligatoire
     */
    public function testValidationAdresseEleveObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Nom du responsable obligatoire
     */
    public function testValidationNomResponsableObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => '',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Prénom du responsable obligatoire
     */
    public function testValidationPrenomResponsableObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => '',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Email du responsable obligatoire
     */
    public function testValidationEmailResponsableObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => '',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Format email du responsable invalide
     */
    public function testValidationFormatEmailResponsableInvalide(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'email-invalide',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Téléphone du responsable obligatoire
     */
    public function testValidationTelephoneResponsableObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Format téléphone du responsable invalide
     */
    public function testValidationFormatTelephoneResponsableInvalide(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '123456',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('.form-error-message, .invalid-feedback, li');
    }

    /**
     * Test : Validation - Lien de parenté obligatoire
     */
    public function testValidationLienParenteObligatoire(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/form-enfant/mineur');

        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => '',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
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
        
        $crawler = $client->request('GET', '/form-enfant/mineur');
        $form = $crawler->selectButton("Valider l'inscription")->form([
            'inscription_mineur[eleve][nom]' => 'Martin',
            'inscription_mineur[eleve][prenom]' => 'Sophie',
            'inscription_mineur[eleve][adresse_principale]' => '456 Avenue de la Musique',
            'inscription_mineur[eleve][date_naissance][day]' => '10',
            'inscription_mineur[eleve][date_naissance][month]' => '3',
            'inscription_mineur[eleve][date_naissance][year]' => '2015',
            'inscription_mineur[responsable][nom]' => 'Martin',
            'inscription_mineur[responsable][prenom]' => 'Marie',
            'inscription_mineur[responsable][email]' => 'marie.martin@example.com',
            'inscription_mineur[responsable][telephone_portable]' => '0623456789',
            'inscription_mineur[lien_parente]' => 'mere',
            'inscription_mineur[coefficient_familial]' => 'echelon1',
        ]);

        $client->submit($form);
        $crawler = $client->followRedirect();

        $this->assertSelectorTextContains('body', 'MARTIN');
        $this->assertSelectorTextContains('body', 'Sophie');
    }
}
