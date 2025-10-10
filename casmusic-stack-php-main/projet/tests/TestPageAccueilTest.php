<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Test fonctionnel de la page d'accueil
 * WebTestCase permet de simuler un navigateur et tester le HTML
 * 
 * IMPORTANT : Ce fichier se termine par "Test.php" pour suivre les conventions PHPUnit
 */
class TestPageAccueilTest extends WebTestCase
{
    /**
     * Test : Vérifier que le h2 de la page d'accueil contient le bon texte
     */
    public function testH2PageAccueilContientBienvenue(): void
    {
        // Arrange : On crée un client (navigateur simulé)
        $client = static::createClient();
        
        // Act : On fait une requête GET sur la page d'accueil
        $crawler = $client->request('GET', '/');
        
        // Assert : On vérifie que la requête a réussi (code HTTP 200)
        $this->assertResponseIsSuccessful();
        
        // Assert : On vérifie que le h2 contient bien le texte attendu
        $this->assertSelectorTextContains('h2', 'Bienvenue sur la page d\'accueil');
        
        // Alternative : On peut aussi vérifier avec le crawler
        $h2Text = $crawler->filter('h2')->text();
        $this->assertEquals('Bienvenue sur la page d\'accueil', $h2Text);
    }
    
    /**
     * Test : Vérifier d'autres éléments de la page d'accueil
     */
    public function testPageAccueilContientLesElementsAttendus(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        
        // Vérifier que la page contient un paragraphe
        $this->assertSelectorExists('p');
        
        // Vérifier le titre de la page
        $this->assertSelectorTextContains('title', 'Accueil');
        
        // Vérifier qu'un élément h2 existe sur la page
        $this->assertCount(1, $crawler->filter('h2'));
    }
    
    /**
     * Test : Vérifier que la page d'accueil contient le paragraphe attendu
     */
    public function testPageAccueilContientLeParagraphe(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        
        // Vérifier que le paragraphe contient le bon texte
        $this->assertSelectorTextContains('p', 'Voila le main du site les gars');
    }
}
