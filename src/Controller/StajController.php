<?php
// src/Controller/StajController.php
namespace App\Controller;

use App\Entity\Kun;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class StajController extends AbstractController
{
    // 1. CHEAT: Rychlé vytvoření koní
    #[Route('/setup', name: 'app_setup')]
    public function setup(EntityManagerInterface $em): Response
    {
        // Kůň 1
        $kun1 = new Kun();
        $kun1->setJmeno('Klepna');
        $kun1->setCenaZaDen(50);
        $kun1->setJeKlepna(true);
        $kun1->setDatumNarozeni(new \DateTime('2015-05-10'));
        $kun1->setVybaveni(['sedlo', 'brašny']);
        $em->persist($kun1);

        // Kůň 2
        $kun2 = new Kun();
        $kun2->setJmeno('Vichr');
        $kun2->setCenaZaDen(120);
        $kun2->setJeKlepna(false);
        $kun2->setDatumNarozeni(new \DateTime('2020-01-01'));
        $kun2->setVybaveni(['zlaté otěže']);
        $em->persist($kun2);

        $em->flush();

        return new Response('Koně byli přidáni do stáje! Jdi na <a href="/katalog">Katalog</a>');
    }

    // 2. KATALOG: Výpis
    #[Route('/katalog', name: 'app_katalog')]
    public function index(EntityManagerInterface $em): Response
    {
        $kone = $em->getRepository(Kun::class)->findAll();

        return $this->render('staj/index.html.twig', [
            'kone' => $kone,
        ]);
    }

    // 3. OBJEDNÁVKA
    #[Route('/objednat/{id}', name: 'app_objednat')]
    public function objednat(Kun $kun): Response
    {
        return new Response(
            '<html><body><h1>Hotovo!</h1><p>Úspěšně sis pronajal koně: <strong>' . $kun->getJmeno() . '</strong>.</p><a href="/katalog">Zpět do stáje</a></body></html>'
        );
    }
}