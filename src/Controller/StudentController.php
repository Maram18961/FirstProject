<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class StudentController extends AbstractController
{
    #[Route('/student', name: 'app_student')]
    public function index(): Response
    {
        return $this->render('student/index.html.twig', [
            'controller_name' => 'StudentController',
        ]);
    }




#[Route('/Liststudent/{var}', name: 'app_liststudent')]
public function Liststudent($var)
{
    return new Response ("salut" .$var);
}


#[Route('/show', name: 'app_show')]
public function show ()
{
    return $this->render('student/show.html.twig');
}
#[Route('/goToIndex', name: 'goToIndex')]
public function goToindex()
{
    return $this->redirectToRoute(route:"app_student");
} 
}

