<?php

namespace App\Tests\Service;

use App\Service\ProductService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use App\Entity\Product;

class ProductServiceTest extends KernelTestCase
{
    private ProductService $productService;
    private EntityManagerInterface $em;

    //on prepare les param que nos test auront besoin
    protected function setUp(): void
    {
        //démarre le kernel en mode test
        self::bootKernel();

        //on va recuperer nos service (et leurs injections de dependance) dans le container
        $container = static::getContainer();

        $this->productService = $container->get(ProductService::class);
        $this->em = $container->get(EntityManagerInterface::class);
    }

    //une methode pour tester que isAvailable renvois false quand le stock est a zero
    public function testIsAvailableReturnsFalseWhenStockIsZero(): void
    {
        //créer un vrais produit en db test
        $product = (new Product())
            ->setName('toto')
            ->setPrice(100)
            ->setStock(0);

        $this->em->persist($product);
        $this->em->flush();

        //act (trouver la methode a tester et lancer)
        $result = $this->productService->isAvaillible($product);

        //ASSERT
        $this->assertFalse($result);
    }

    //une methode pour tester que isAvailable renvois true quand le stock est a positif
    public function testIsAvailableReturnsTrueWhenStockIsPositif(): void
    {
        //créer un vrais produit en db test
        $product = (new Product())
            ->setName('toto')
            ->setPrice(100)
            ->setStock(5);


        //act (trouver la methode a tester et lancer)
        $result = $this->productService->isAvaillible($product);

        //ASSERT
        $this->assertTrue($result);
    }

    //nettoyer
    protected function tearDown(): void
    {
        //ferme le mode test
        parent::tearDown();

        $this->em->close();
    }

}