<?php

namespace App\Controller;

use App\Entity\Patient;
use App\Form\RendezVousType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class RendezVousController extends AbstractController
{
    #[Route('/rendez/vous', name: 'app_rendez_vous_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if ($this->isGranted('ROLE_ADMIN')) {
            $patients = $em->getRepository(Patient::class)->findAll();
        } else {
            $patients = $em->getRepository(Patient::class)->findBy(['user' => $user]);
        }

        return $this->render('rendez_vous/index.html.twig', [
            'rendez_vous' => $patients,
        ]);
    }

    #[Route('/rendez/vous/new', name: 'app_rendez_vous_new')]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $patient = new Patient();
        $patient->setUser($this->getUser());
        $patient->setDateRdv(new \DateTime());

        $form = $this->createForm(RendezVousType::class, $patient);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($patient);
            $em->flush();

            $this->addFlash('success', 'Rendez-vous créé avec succès !');
            return $this->redirectToRoute('app_rendez_vous_index');
        }

        return $this->render('rendez_vous/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
