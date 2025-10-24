<?php

namespace App\Controller;

use App\Entity\Devis;
use App\Entity\Facture;
use App\Service\PdfGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;

class FactureController extends AbstractController
{
    #[Route('/devis/{id}/facturer', name: 'app_facture_from_devis')]
    public function facturer(Devis $devis, EntityManagerInterface $em, PdfGenerator $pdfGenerator): Response
    {
        // Vérifier si une facture existe déjà pour ce devis
        $existingFacture = $em->getRepository(Facture::class)->findOneBy(['devis' => $devis]);

        if ($existingFacture) {
            $facture = $existingFacture;
        } else {
            $facture = new Facture();
            $facture->setDevis($devis);
            $facture->setDate(new \DateTime());
            $facture->setNumero('FAC-' . date('Ymd') . '-' . rand(100, 999));

            $em->persist($facture);
            $em->flush();
        }

        $pdf = $pdfGenerator->generateFromTemplate('facture/pdf.html.twig', [
            'facture' => $facture
        ]);

        return new Response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="facture_'.$devis->getNumero().'.pdf"',
        ]);
    }

    #[Route('/factures', name: 'app_facture_index')]
    public function index(EntityManagerInterface $em): Response
    {
        $factures = $em->getRepository(Facture::class)->findBy([], ['date' => 'DESC']);

        return $this->render('facture/index.html.twig', [
            'factures' => $factures,
        ]);
    }

    #[Route('/facture/{id}', name: 'app_facture_show')]
    public function show(Facture $facture): Response
    {
        return $this->render('facture/show.html.twig', [
            'facture' => $facture
        ]);
    }


    #[Route('/facture/{id}/pdf', name: 'app_facture_pdf')]
    public function pdf(Facture $facture, PdfGenerator $pdfGenerator): Response
    {
        $pdfContent = $pdfGenerator->generateFromTemplate('facture/pdf.html.twig', [
            'facture' => $facture,
            'devis' => $facture->getDevis()
        ]);

        return new Response(
            $pdfContent,
            Response::HTTP_OK,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="facture-'.$facture->getNumero().'.pdf"'
            ]
        );
    }
}
