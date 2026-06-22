<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use App\Service\ProductService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/product')]
final class ProductController extends AbstractController
{

    #[Route('/', name: 'app_products')]
    public function index(ProductService $productService): Response
    {
        //l'autowiring
        $products = $productService->getAllProducts();

        return $this->render('product/index.html.twig', ['products' => $products]);
    }  

    #[Route ('/new', name: 'app_product_new', methods: ['GET', 'POST'])]
    public function new(
        Request $request, 
        EntityManagerInterface $em
    ): Response
    {
        if($request->isMethod('POST')){
            $product = new Product();
            $product
                ->setName($request->request->get('name'))
                ->setPrice((float) $request->request->get('price'))
                ->setStock((int) $request->request->get('stock'));

            $em->persist($product);
            $em->flush();

            return $this->redirectToRoute('app_products');
        }

        return $this->render('product/new.html.twig');
    }

    #[Route('/{id}/edit', name:'app_product_edit', methods: ['GET', 'POST'])]
    public function edit(int $id, Request $request, ProductService $productService, EntityManagerInterface $em): Response
    {
        $product = $productService->getProductById($id);

        if(!$product){
            throw $this->createNotFoundException('produit introuvable');
        }

        if($request->isMethod('POST')){
            $product
                ->setName($request->request->get('name'))
                ->setPrice((float) $request->request->get('price'))
                ->setStock((int) $request->request->get('stock'));

            $em->flush();

            return $this->redirectToRoute('app_products');
        }

        return $this->render('product/edit.html.twig', [
            'product' => $product
        ]);
    }

    #[Route('/{id}/delete', name:'app_product_delete', methods: ['GET'])]
    public function delete(int $id, ProductService $productService, EntityManagerInterface $em): Response
    {
        $product = $productService->getProductById($id);

        if($product) {
            $em->remove($product);
            $em->flush();
        }

        return $this->redirectToRoute('app_products');
    }

    #[Route('/{id}', name: 'app_product', methods: ['GET'])]
    public function show(int $id, ProductService $productService): Response
    {
        $product = $productService->getProductById($id);
        
        if(!$product){
            throw $this->createNotFoundException('produit introuvable');
        }

        return $this->render('product/show.html.twig', [
            'product' => $product,
            'isAvaillible' => $productService->isAvaillible($product)
        ]);
    }

   

}
