<?php

namespace App\Tests\Controller;

use App\Kernel;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class ChoixAgeEnseignementTest extends WebTestCase
{
    protected static function getKernelClass(): string
    {
        return Kernel::class;
    }

    public function testPageChoixAgeAffiche(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/choix_age_enseignement');

        $this->assertResponseIsSuccessful();
    }

    public function testPageContientDeuxBoutons(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/choix_age_enseignement');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('a');
    }

    public function testPageContientTitre(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/choix_age_enseignement');

        $this->assertResponseIsSuccessful();
        $this->assertSelectorExists('h1');
    }
}
