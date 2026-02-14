<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Entity\Category;

final class CategoryController extends AbstractController
{
    #[Route('/category/{id}', name: 'category_show')]
    public function show(Category $category): Response
    {
        $articles = $category->getArticles(); // récupère tous les articles de cette catégorie

        return $this->render('/pages/category/show.html.twig', [
            'category' => $category,
            'articles' => $articles,
        ]);
    }
}
