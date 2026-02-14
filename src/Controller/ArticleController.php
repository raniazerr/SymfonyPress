<?php

namespace App\Controller;

use App\Entity\Article;
use App\Form\ArticleType;
use App\Repository\ArticleRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


final class ArticleController extends AbstractController
{
    #[Route('/article/{slug}', name: 'app_article')]
    public function index(string $slug, ArticleRepository $articleRepository): Response
    {
        $article = $articleRepository->getArticlebySlug($slug);
        if (!$article) {
            throw $this->createNotFoundException('Article not found');
        }
        return $this->render('pages/article/home.html.twig', [
            'controller_name' => 'ArticleController',
            'article' => $article[0],
        ]);
    }
    #[Route('/admin/article', name: 'app_article_index', methods: ['GET'])]
    public function indexGet(ArticleRepository $articleRepository): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED');
        return $this->render('article/index.html.twig', [
            'articles' => $articleRepository->findAll(),
        ]);
    }

 #[Route('/admin/article/new', name: 'app_article_new', methods: ['GET', 'POST'])]
public function new(Request $request, EntityManagerInterface $entityManager): Response
{
    $this->denyAccessUnlessGranted('IS_AUTHENTICATED');
    $article = new Article();
    $form = $this->createForm(ArticleType::class, $article);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        // Générer le slug automatiquement à partir du titre
        $slugger = new \Symfony\Component\String\Slugger\AsciiSlugger();
        $article->setSlug($slugger->slug($article->getTitle())->lower());

            // Ajouter la date de création
        $article->setCreatedAt(new \DateTime());
        $article->setUser($this->getUser());

        $entityManager->persist($article);
        $entityManager->flush();

        return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
    }

    return $this->render('article/new.html.twig', [
        'article' => $article,
        'form' => $form,
    ]);
}

    #[Route('/admin/article/{id}', name: 'app_article_show', methods: ['GET'])]
    public function show(Article $article): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED');
        return $this->render('article/show.html.twig', [
            'article' => $article,
        ]);
    }

#[Route('/admin/article/{id}/edit', name: 'app_article_edit', methods: ['GET', 'POST'])]
public function edit(Request $request, Article $article, EntityManagerInterface $entityManager): Response
{
    $this->denyAccessUnlessGranted('IS_AUTHENTICATED');
    $form = $this->createForm(ArticleType::class, $article);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $slugger = new \Symfony\Component\String\Slugger\AsciiSlugger();
        $article->setSlug($slugger->slug($article->getTitle())->lower());

        if (!$article->getCreatedAt()) {
            $article->setCreatedAt(new \DateTimeImmutable());
        }

        $entityManager->flush();

        return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
    }

    return $this->render('article/edit.html.twig', [
        'article' => $article,
        'form' => $form,
    ]);
}


    #[Route('/admin/article/{id}', name: 'app_article_delete', methods: ['POST'])]
    public function delete(Request $request, Article $article, EntityManagerInterface $entityManager): Response
    {
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED');
        if ($this->isCsrfTokenValid('delete'.$article->getId(), 
            $request->getPayload()->getString('_token'))) {
            $entityManager->remove($article);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_article_index', [], Response::HTTP_SEE_OTHER);
    }


}
