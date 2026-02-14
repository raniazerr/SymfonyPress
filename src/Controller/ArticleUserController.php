<?php

namespace App\Controller;

use App\Entity\Article;
use App\Form\ArticleType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\String\Slugger\AsciiSlugger;

final class ArticleUserController extends AbstractController
{
    #[Route('/article/user/new', name: 'app_article_user_new', methods: ['GET', 'POST'])]
    public function userNew(Request $request, EntityManagerInterface $entityManager): Response
    {
        // Bloque l'accès si l'utilisateur n'est pas connecté
        $this->denyAccessUnlessGranted('IS_AUTHENTICATED');

        // Crée un nouvel article et le formulaire
        $article = new Article();
        $form = $this->createForm(ArticleType::class, $article);
        $slugger = new AsciiSlugger();
        $form->handleRequest($request);

        // Si le formulaire est soumis et valide, sauvegarde en base
        if ($form->isSubmitted() && $form->isValid()) {
        $article->setSlug($slugger->slug($article->getTitle()));
        $article->setCreatedAt(new \DateTime());
        $article->setUser($this->getUser());

        $entityManager->persist($article);
        $entityManager->flush();

        return $this->redirectToRoute(
            'app_article_user_index',
            ['id' => $this->getUser()->getId()]
        );
    }


        // Affiche le formulaire
        return $this->render('article_user/new.html.twig', [
            'article' => $article,
            'form' => $form,
        ]);
    }

   #[Route('/article/user/{id}', name: 'app_article_user_index', methods: ['GET'])]
    public function userIndex(EntityManagerInterface $entityManager): Response
    {
    $this->denyAccessUnlessGranted('IS_AUTHENTICATED');

    $userId = $this->getUser()->getId();

    $articles = $entityManager->getRepository(Article::class)->getArticlesByUserId($userId);

    return $this->render('article_user/show.html.twig', [
        'articles' => $articles,
    ]);
}

#[Route('/article/{id}/edit', name: 'app_article_user_edit', methods: ['GET', 'POST'])]
public function userEdit(Request $request, Article $article, EntityManagerInterface $entityManager): Response
{
    $this->denyAccessUnlessGranted('IS_AUTHENTICATED');

    // 🔒 Sécurité : article = user connecté ?
    if ($article->getUser() !== $this->getUser()) {
        throw $this->createAccessDeniedException();
    }

    $form = $this->createForm(ArticleType::class, $article);
    $form->handleRequest($request);

    if ($form->isSubmitted() && $form->isValid()) {
        $entityManager->flush();

        return $this->redirectToRoute('app_article_user_index', ['id' => $this->getUser()->getId()]);
    }

    return $this->render('article_user/edit.html.twig', [
        'article' => $article,
        'form' => $form,
    ]);
}


   #[Route('/article/{id}/delete', name: 'app_article_user_delete', methods: ['POST'])]
public function userDelete(Request $request, Article $article, EntityManagerInterface $entityManager): Response
{
    $this->denyAccessUnlessGranted('IS_AUTHENTICATED');

    // 🔒 Sécurité
    if ($article->getUser() !== $this->getUser()) {
        throw $this->createAccessDeniedException();
    }

    if ($this->isCsrfTokenValid('delete'.$article->getId(), $request->request->get('_token'))) {
        $entityManager->remove($article);
        $entityManager->flush();
    }

    return $this->redirectToRoute('app_article_user_index', ['id' => $this->getUser()->getId()]);
}



}
