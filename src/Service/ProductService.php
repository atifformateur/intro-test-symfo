<?php

namespace App\Service;

use App\Entity\Product;
use App\Repository\ProductRepository;

class ProductService
{
    //repository

    //construct avec injection de dépendance, pour avoir la flexibilité de faire des mock en test
    public function __construct(private ProductRepository $repository)
    {
    }

    public function getAllProducts(): array
    {
        return $this->repository->findAll();
    } 

    public function getProductById($id): ?Product
    {
        return $this->repository->find($id);
    }

    public function isAvaillible(Product $product): bool
    {
        return $product->getStock() > 0;
    }

}

//exo
//en autonomie
//le test de isavaillible
//pas de kernel test case, mais simplement avec test case directement 
//on couvre au moins un test nominal / de limite / d'erreur
//3 personne presente et explique leur tests ! 
// a l'aide de petites slide (intro (contexte), présentation, explication, etc ...)