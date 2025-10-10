<?php

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Test fonctionnel du Header et du Footer
 * Ces éléments sont dans base.html.twig et doivent être présents sur toutes les pages
 */
class TestHeaderFooterTest extends WebTestCase
{
    // ========== TESTS DU HEADER ==========
    
    /**
     * Test : Vérifier que le logo est présent dans le header
     */
    public function testHeaderContientLeLogo(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        
        // Vérifier qu'il y a une image avec l'id "logo-ecole"
        $this->assertSelectorExists('header img#logo-ecole');
        
        // Vérifier que le logo a bien un attribut src et alt
        $logo = $crawler->filter('header img#logo-ecole');
        $this->assertCount(1, $logo);
        $this->assertNotEmpty($logo->attr('src'));
        $this->assertEquals('logo école', $logo->attr('alt'));
    }
    
    /**
     * Test : Vérifier que le titre principal est présent dans le header
     */
    public function testHeaderContientLeTitrePrincipal(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        
        // Vérifier que le h1 contient "La musique est bonne"
        $this->assertSelectorTextContains('header h1', 'La musique est bonne');
    }
    
    /**
     * Test : Vérifier que tous les liens de navigation sont présents
     */
    public function testHeaderContientTousLesLiensDeNavigation(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        
        // Vérifier qu'il y a bien un élément nav
        $this->assertSelectorExists('header nav');
        
        // Vérifier que les 3 liens principaux sont présents
        $links = $crawler->filter('header nav a');
        $this->assertCount(3, $links, 'Il devrait y avoir 3 liens dans la navigation');
        
        // Vérifier le texte de chaque lien individuellement
        $linkTexts = [];
        foreach ($links as $link) {
            $linkTexts[] = trim($link->textContent);
        }
        
        $this->assertContains('Accueil', $linkTexts);
        $this->assertContains('Enseignements', $linkTexts);
        $this->assertContains('Préinscription', $linkTexts);
    }
    
    /**
     * Test : Vérifier que les liens de navigation fonctionnent et pointent vers les bonnes routes
     */
    public function testLesLiensDeNavigationSontCliquables(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        
        // Récupérer tous les liens de navigation
        $links = $crawler->filter('header nav a');
        
        echo "\n🔍 Vérification des liens de navigation\n";
        
        // Vérifier que chaque lien a un attribut href et que la page de destination existe
        foreach ($links as $link) {
            $href = $link->getAttribute('href');
            $text = trim($link->textContent);
            
            echo "📎 Lien trouvé: '$text' -> $href\n";
            
            $this->assertNotEmpty($href, "Le lien '$text' doit avoir un href");
            
            // Tester que chaque lien fonctionne (ne retourne pas 404)
            $client->request('GET', $href);
            $this->assertResponseIsSuccessful("Le lien '$text' ($href) doit mener vers une page qui fonctionne");
        }
        
        echo "✅ Tous les liens de navigation fonctionnent !\n";
    }
    
    // ========== TESTS DU FOOTER ==========
    
    /**
     * Test : Vérifier que le nom de l'école est présent dans le footer
     */
    public function testFooterContientLeNomDeLEcole(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        
        // Vérifier que le footer contient le nom de l'école
        $this->assertSelectorTextContains('footer p', 'école de musique de Puilboreau');
        $this->assertSelectorTextContains('footer p', 'Mille et Une Notes');
    }
    
    /**
     * Test : Vérifier que l'adresse est présente dans le footer
     */
    public function testFooterContientAdresse(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        
        // Vérifier que le footer contient l'adresse complète
        $this->assertSelectorTextContains('footer small', 'Domaine Culturel de la Tourtillière');
        $this->assertSelectorTextContains('footer small', '17138 Puilboreau');
    }
    
    /**
     * Test : Vérifier que le numéro de téléphone est présent dans le footer
     */
    public function testFooterContientNumeroTelephone(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        
        // Vérifier que le footer contient le numéro de téléphone
        $this->assertSelectorTextContains('footer small', 'Téléphone : 05 46 68 86 21');
    }
    
    /**
     * Test : Vérifier que l'email est présent dans le footer
     */
    public function testFooterContientEmail(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        
        // Vérifier que le footer contient l'email
        $this->assertSelectorTextContains('footer small', 'ecoledemusiquepuilboreau@orange.fr');
    }
    
    /**
     * Test : Vérifier que toutes les informations de contact sont présentes
     */
    public function testFooterContientToutesLesInformationsDeContact(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        
        // Récupérer le texte complet du footer
        $footerText = $crawler->filter('footer small')->text();
        
        // Vérifier que toutes les informations sont présentes
        $this->assertStringContainsString('Domaine Culturel', $footerText);
        $this->assertStringContainsString('17138', $footerText);
        $this->assertStringContainsString('05 46 68 86 21', $footerText);
        $this->assertStringContainsString('@orange.fr', $footerText);
    }
    
    // ========== TESTS GLOBAUX ==========
    
    /**
     * Test : Vérifier que header et footer sont présents sur toutes les pages
     * 
     * BONNE PRATIQUE : On utilise les noms de routes au lieu des URLs en dur
     * Comme ça, si l'URL change, le test continue de fonctionner !
     */
    public function testHeaderEtFooterPresentsSurToutesLesPages(): void
    {
        $client = static::createClient();
        
        // Liste des routes à tester avec leur nom
        $routes = [
            'app_home' => 'Page d\'accueil',
            'app_choix_age_enseignement' => 'Page de préinscription',
        ];
        
        foreach ($routes as $routeName => $description) {
            echo "\n🔍 Test de la route: $routeName ($description)\n";
            
            // Générer l'URL depuis le nom de la route (comme {{ path() }} dans Twig)
            $url = $client->getContainer()->get('router')->generate($routeName);
            echo "📍 URL générée: $url\n";
            
            $crawler = $client->request('GET', $url);
            $response = $client->getResponse();
            
            echo "📊 Status HTTP: " . $response->getStatusCode() . "\n";
            
            // Vérifier que la page se charge correctement
            if (!$response->isSuccessful()) {
                echo "❌ ERREUR: La page ne se charge pas correctement\n";
                echo "Contenu de la réponse: " . substr($response->getContent(), 0, 500) . "...\n";
            }
            
            $this->assertResponseIsSuccessful("La page $description ($routeName) doit se charger correctement");
            
            // Compter les éléments
            echo "📌 Headers trouvés: " . $crawler->filter('header')->count() . "\n";
            echo "📌 Footers trouvés: " . $crawler->filter('footer')->count() . "\n";
            echo "📌 Logos trouvés: " . $crawler->filter('header img#logo-ecole')->count() . "\n";
            
            // Vérifier que le header et le footer sont présents
            $this->assertSelectorExists('header', "Le header doit être présent sur $description");
            $this->assertSelectorExists('footer', "Le footer doit être présent sur $description");
            $this->assertSelectorExists('header img#logo-ecole', "Le logo doit être présent sur $description");
            
            echo "✅ Test réussi pour $description\n";
        }
    }
    
    /**
     * Test : Vérifier la structure HTML du header
     */
    public function testStructureHTMLDuHeader(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/');
        
        // Vérifier la structure : header > img + div.header-content
        $this->assertSelectorExists('header');
        $this->assertSelectorExists('header img#logo-ecole');
        $this->assertSelectorExists('header .header-content');
        $this->assertSelectorExists('header .header-content h1');
        $this->assertSelectorExists('header .header-content nav');
        
        // Vérifier l'attribut role de la navigation
        $nav = $crawler->filter('header nav');
        $this->assertEquals('navigation', $nav->attr('role'));
    }
    
    /**
     * Test : Vérifier la structure HTML du footer
     */
    public function testStructureHTMLDuFooter(): void
    {
        $client = static::createClient();
        $client->request('GET', '/');
        
        // Vérifier la structure : footer > p + small
        $this->assertSelectorExists('footer');
        $this->assertSelectorExists('footer p');
        $this->assertSelectorExists('footer small');
    }
    
    /**
     * Test : Vérifier que le header est présent sur la page enseignements
     * 
     * BONNE PRATIQUE : Utilisation du nom de route au lieu de l'URL
     */
    public function testHeaderPresentSurPageEnseignements(): void
    {
        $client = static::createClient();
        
        // Générer l'URL depuis le nom de la route (comme {{ path('app_enseignements') }})
        $url = $client->getContainer()->get('router')->generate('app_enseignements');
        
        echo "\n🔍 Test de la route: app_enseignements\n";
        echo "📍 URL générée: $url\n";
        
        $crawler = $client->request('GET', $url);
        
        // Vérifier que la page se charge
        $response = $client->getResponse();
        echo "📊 Status HTTP: " . $response->getStatusCode() . "\n";
        
        $this->assertResponseIsSuccessful('La page enseignements devrait se charger avec succès');
        
        // Compter les éléments pour debug
        echo "📌 Nombre de header trouvés: " . $crawler->filter('header')->count() . "\n";
        echo "📌 Nombre de footer trouvés: " . $crawler->filter('footer')->count() . "\n";
        
        // Vérifier le header
        $this->assertSelectorExists('header', 'Le header doit exister dans le DOM');
        $this->assertSelectorExists('header img#logo-ecole', 'Le logo doit être présent');
        $this->assertSelectorTextContains('header h1', 'La musique est bonne', 'Le h1 doit contenir le bon texte');
        
        // Le footer devrait être dans le HTML même si le CSS peut le cacher
        $footer = $crawler->filter('footer');
        $this->assertGreaterThan(0, $footer->count(), 'Le footer devrait être présent dans le DOM');
    }
}
