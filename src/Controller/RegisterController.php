<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

final class RegisterController extends AbstractController
{
    #[Route('/register', name: 'app_register')]
    public function index(
        Request $request,
        UserPasswordHasherInterface $passwordHasher,
        EntityManagerInterface $entityManager
    ): Response {
        if ($request->isMethod('POST')) {
            $user = new User();

            $email = $request->request->get('email');
            $plainPassword = $request->request->get('password');

            $user->setEmail($email);

            $hashedPassword = $passwordHasher->hashPassword(
                $user,
                $plainPassword
            );

            $user->setPassword($hashedPassword);

           $entityManager->persist($user);
            $entityManager->flush();

            $this->addFlash(
                'success',
                'Inscription réussie 🎉 Vous pouvez maintenant vous connecter.'
            );

        return $this->redirectToRoute('app_login');

        }

        return $this->render('register/index.html.twig');
    }
}
