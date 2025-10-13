<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class Test_Enseignement extends WebTestCase
{
    // Test 1 : Vérifier que la page existe et fonctionne
    public function test_page_enseignements_existe(): void
    {
        $client = static::createClient();
        $client->request('GET', '/enseignements');
        
        // Vérifie que la page retourne un code 200 (succès)
        $this->assertResponseIsSuccessful();
    }

    // Test 2 : Vérifier le titre principal H1
    public function test_page_contient_titre_h1(): void
    {
        $client = static::createClient();
        $client->request('GET', '/enseignements');
        
        // Vérifie que le H1 contient le bon texte
        $this->assertAnySelectorTextContains('h1', 'Voici les enseignements disponibles :');
    }

    // Test 3 : Vérifier qu'il y a au moins un enseignement affiché (H2)
    public function test_page_affiche_au_moins_un_enseignement(): void
    {
        $client = static::createClient();
        $client->request('GET', '/enseignements');
        
        // Vérifie qu'il existe au moins un H2 (titre d'enseignement)
        $this->assertSelectorExists('h2');
    }

    // Test 4 : Vérifier que le texte "Description :" est présent
    public function test_page_contient_label_description(): void
    {
        $client = static::createClient();
        $client->request('GET', '/enseignements');
        
        // Vérifie que le mot "Description :" apparaît dans la page
        $this->assertAnySelectorTextContains('.gauche p', 'Description :');
    }

    // Test 5 : Vérifier que les boutons "Voir +" existent
    public function test_page_contient_boutons_voir_plus(): void
    {
        $client = static::createClient();
        $client->request('GET', '/enseignements');
        
        // Vérifie qu'il existe au moins un bouton avec la valeur "Voir +"
        $this->assertSelectorExists('input[value="Voir +"]');
    }

    // Test 6 : Vérifier que les images sont présentes
    public function test_page_contient_images(): void
    {
        $client = static::createClient();
        $client->request('GET', '/enseignements');
        
        // Vérifie qu'il y a au moins une image dans la partie droite
        $this->assertSelectorExists('.droite img');
    }

    // Test 7 : Vérifier que le bouton "Préinscription" existe
    public function test_page_contient_bouton_preinscription(): void
    {
        $client = static::createClient();
        $client->request('GET', '/enseignements');
        
        // Vérifie que le lien de préinscription existe
        $this->assertSelectorExists('a.buttonPreinscr');
        $this->assertAnySelectorTextContains('a.buttonPreinscr', 'Préinscription');
    }

    // Test 8 : Vérifier que les sections d'enseignements existent
    public function test_page_contient_sections_enseignements(): void
    {
        $client = static::createClient();
        $client->request('GET', '/enseignements');
        
        // Vérifie qu'il y a au moins une section avec la classe "section1"
        $this->assertSelectorExists('.section1');
    }
}
