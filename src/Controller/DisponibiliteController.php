<?php

namespace App\Controller;

use App\Entity\Disponibilite;
use App\Form\DisponibiliteType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class DisponibiliteController extends AbstractController
{
    #[Route('/admin/disponibilite', name: 'app_disponibilite_index')]
    public function index(EntityManagerInterface $em)
    {
        $list = $em->getRepository(Disponibilite::class)->findAll();

        return $this->render('disponibilite/index.html.twig', [
            'dispos' => $list
        ]);
    }

    #[Route('/admin/disponibilite/new', name: 'app_disponibilite_new')]
    public function new(Request $request, EntityManagerInterface $em)
    {
        $disp = new Disponibilite();
        $form = $this->createForm(DisponibiliteType::class, $disp);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->persist($disp);
            $em->flush();

            return $this->redirectToRoute('app_disponibilite_index');
        }

        return $this->render('disponibilite/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/admin/disponibilite/edit/{id}', name: 'app_disponibilite_edit')]
    public function edit($id, Request $request, EntityManagerInterface $em)
    {
        $disp = $em->getRepository(Disponibilite::class)->find($id);

        $form = $this->createForm(DisponibiliteType::class, $disp);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $em->flush();
            return $this->redirectToRoute('app_disponibilite_index');
        }

        return $this->render('disponibilite/new.html.twig', [
            'form' => $form->createView()
        ]);
    }

    #[Route('/admin/disponibilite/delete/{id}', name: 'app_disponibilite_delete')]
    public function delete($id, EntityManagerInterface $em)
    {
        $disp = $em->getRepository(Disponibilite::class)->find($id);

        $em->remove($disp);
        $em->flush();

        return $this->redirectToRoute('app_disponibilite_index');
    }
}
