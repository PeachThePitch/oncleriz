<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\AjoutRizType;
use App\Entity\Riz;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;

final class BaseController extends AbstractController
{
    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        return $this->render('base/index.html.twig', [
            
        ]);
    }
    #[Route('/ajoutriz', name: 'app_ajoutriz')]
    public function ajoutriz(Request $request, EntityManagerInterface $em): Response
    {
        $riz = new Riz();
        $form = $this->createForm(AjoutRizType::class, $riz);

        if($request->isMethod('POST')){
            $form->handleRequest($request);
            if($form->isSubmitted()&&$form->isValid()){
                $em->persist($riz);
                $em->flush();
                $this->addFlash('notice','Formulaire envoyé');
                return $this->redirectToRoute('app_ajoutriz');
            }
        }
        return $this->render('base/ajoutriz.html.twig', [
            'form' => $form->createView()
        ]);
    }
}
