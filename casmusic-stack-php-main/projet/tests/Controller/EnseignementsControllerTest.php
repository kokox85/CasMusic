<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class EnseignementsControllerTest extends WebTestCase
{
    public function testSomething(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/enseignements');

        $this->assertResponseIsSuccessful();
        // $this->assertSelectorTextContains('h1', 'Hello World');
    }

    public function testTitreCartesEnseignements(): void
    {
        $client = static::createClient();
        $crawler = $client->request('GET', '/enseignements');

        $this->assertResponseIsSuccessful();
        $this->assertAnySelectorTextContains('h2', 'labo');
        $this->assertAnySelectorTextContains('h2', 'éveil');
        $this->assertAnySelectorTextContains('h2', 'parcours individuel');


    }
}
