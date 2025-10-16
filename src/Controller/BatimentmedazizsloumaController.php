<?php

namespace App\Controller;

use App\Entity\Batimentmedazizslouma;
use Symfony\Component\HttpFoundation\Request;
use App\Form\AddEditBatimentType;
use App\Repository\BatimentmedazizsloumaRepository;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BatimentmedazizsloumaController extends AbstractController
{
    #[Route('/batimentmedazizslouma', name: 'app_batimentmedazizslouma')]
    public function index(): Response
    {
        return $this->render('batimentmedazizslouma/index.html.twig', [
            'controller_name' => 'BatimentmedazizsloumaController',
        ]);
    }
    #[Route('/batimentmedazizslouma/list', name: 'app_batimentmedazizslouma_list')]
    public function list(BatimentmedazizsloumaRepository $batimentRepository): Response
    {
        $batimentsDB = $batimentRepository->findAll();
        return $this->render('batimentmedazizslouma/list.html.twig', [
            'batiments' => $batimentsDB,
        ]);
    }
    #[Route('/batimentmedazizslouma/details/{id}', name: 'app_batimentmedazizslouma_details')]
    public function details($id, BatimentmedazizsloumaRepository $batimentRepository): Response{
        $batiment = $batimentRepository->find($id);
        return $this->render('batimentmedazizslouma/details.html.twig', [
            "batiment" => $batiment,
            "title" => "Batiment Details",
        ]);
    }
    #[Route('/batimentmedazizslouma/create', name:'app_batimentmedazizslouma_create')]
    public function createBatiment(Request $request, EntityManagerInterface $em): Response
    {
        $batiment = new Batimentmedazizslouma();
        $form = $this->createForm(AddEditBatimentType::class, $batiment);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            $em->persist($batiment);
            $em->flush();
            return $this->redirectToRoute('app_batimentmedazizslouma_list');
        }
        return $this->render('batimentmedazizslouma/form.html.twig', [
            "title" => "Create Batiment",
            "form" => $form
        ]);
    }
    #[Route('/batimentmedazizslouma/edit/{id}', name:'app_batimentmedazizslouma_edit')]
    public function editBatiment($id, EntityManagerInterface $em, BatimentmedazizsloumaRepository $batimentRepository){
        $batiment = $batimentRepository->find($id);
        $batiment->setNbBooks(150);
        //$em->persist($batiment);
        $em->flush();
        dd($batiment);
    }
    #[Route('/batimentmedazizslouma/update/{id}', name:'app_batimentmedazizslouma_update')]
    public function updateBatiment($id, Request $request, BatimentmedazizsloumaRepository $batimentRepository, EntityManagerInterface $em){
        $batiment = $batimentRepository->find($id);
        
        $form= $this->createForm(AddEditBatimentType::class, $batiment);
        $form->handleRequest($request);
        if($form->isSubmitted()){
            //$em->persist($batiment);
            $em->flush();
            return $this->redirectToRoute('app_batimentmedazizslouma_list');
        }
        return $this->render('batimentmedazizslouma/form.html.twig', [
            "title" => "Update Batiment",
            "form" => $form
        ]);
    }
    #[Route('/batimentmedazizslouma/delete/{id}', name:'app_batimentmedazizslouma_delete')]
    public function deleteBatiment($id, EntityManagerInterface $em, BatimentmedazizsloumaRepository $batimentRepository){
        $batiment = $batimentRepository->find($id);
        $em->remove($batiment);
        $em->flush();
        return $this->redirectToRoute('app_batimentmedazizslouma_list');
        //dd("Batiment Deleted");
    }
}
