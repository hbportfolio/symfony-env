<?php

namespace App\Tests\Controller;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class HomeControllerTest extends WebTestCase
{
    public function testIndex(): void
    {
        $client = HomeControllerTest::createClient();
        $client->request('GET', '/home');

        self::assertResponseIsSuccessful();
    }
}
