<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\ArticleRepository;
use App\Repository\CategoryRepository;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(ArticleRepository $articleRepository, CategoryRepository $categoryRepository): Response
    {
        $articles = $articleRepository->getArticles(); // tes articles existants
        $categories = $categoryRepository->findAll();  // toutes les catégories

        return $this->render('pages/home/index.html.twig', [
            'controller_name' => 'HomeController',
            'articles' => $articles,
            'categories' => $categories,
        ]);
    }
}
