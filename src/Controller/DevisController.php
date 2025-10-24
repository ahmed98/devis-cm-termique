<?php
namespace App\Controller;

// src/Controller/DevisController.php
use App\Entity\Devis;
use App\Entity\Client;
use App\Form\DevisType;
use App\Service\PdfGenerator;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpKernel\KernelInterface;

class DevisController extends AbstractController
{
    private KernelInterface $kernel;

    public function __construct(KernelInterface $kernel)
    {
        $this->kernel = $kernel;
    }
    #[Route('/devis', name: 'app_devis_index')]
    public function index(EntityManagerInterface $em): Response
    {
        // Récupérer tous les devis
        $devisList = $em->getRepository(Devis::class)->findBy([], ['date' => 'DESC']);

        return $this->render('devis/index.html.twig', [
            'devisList' => $devisList,
        ]);
    }

    #[Route('/devis/new', name: 'app_devis_new')]
    public function new(Request $request, EntityManagerInterface $em, PdfGenerator $pdfGenerator, ): Response
    {
        $devis = new Devis();
        $form = $this->createForm(DevisType::class, $devis);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Si un nouveau client est saisi
            /** @var Client $newClientData */
            $newClientData = $form->get('newClient')->getData();

            if ($newClientData && $newClientData->getNom() && $newClientData->getEmail()) {
                // Vérifier si un client avec cet email existe déjà
                $existingClient = $em->getRepository(Client::class)->findOneBy([
                    'email' => $newClientData->getEmail()
                ]);

                if ($existingClient) {
                    // Utiliser le client existant
                    $devis->setClient($existingClient);
                } else {
                    // Persister le nouveau client
                    $em->persist($newClientData);
                    $devis->setClient($newClientData);
                }
            }

            // Calcul du total
            $total = 0;
            foreach ($devis->getItems() as $item) {
                $item->setTotal($item->getTotalTTC());
                $total += $item->getTotalTTC();
            }
            $devis->setTotal($total);

            $em->persist($devis);
            $em->flush();
            $logoPath = realpath($this->kernel->getProjectDir() . '/public/images/logo.png');
            // Génération du PDF
            $pdf = $pdfGenerator->generateFromTemplate('devis/pdf.html.twig', [
                'devis' => $devis,
                'logo_path' => $logoPath
            ]);

            return new Response($pdf, 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'inline; filename="devis.pdf"',
            ]);
        }

        return $this->render('devis/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/devis/{id}/edit', name: 'app_devis_edit')]
    public function edit(Request $request, Devis $devis, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(DevisType::class, $devis, [
            'edit_mode' => true
        ]);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            // Recalcul du total
            $total = 0;
            foreach ($devis->getItems() as $item) {
                $item->setTotal($item->getTotalTTC());
                $total += $item->getTotalTTC();
            }
            $devis->setTotal($total);

            $em->flush();
            $this->addFlash('success', '✅ Devis mis à jour avec succès');

            return $this->redirectToRoute('app_devis_index');
        }

        return $this->render('devis/edit.html.twig', [
            'form' => $form->createView(),
            'devis' => $devis
        ]);
    }

    #[Route('/devis/{id}/delete', name: 'app_devis_delete', methods: ['POST'])]
    public function delete(Request $request, Devis $devis, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$devis->getId(), $request->request->get('_token'))) {
            $em->remove($devis);
            $em->flush();
        }

        return $this->redirectToRoute('app_devis_index');
    }
    #[Route('/devis/{id}/pdf', name: 'app_devis_pdf', methods: ['GET'])]
    public function generatePdf(Devis $devis, PdfGenerator $pdfGenerator): Response
    {
        $logoPath = realpath($this->kernel->getProjectDir() . '/public/images/logo.png');

        $pdf = $pdfGenerator->generateFromTemplate('devis/pdf.html.twig', [
            'devis' => $devis,
            'logo_path' => $logoPath
        ]);

        return new Response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="devis_'.$devis->getNumero().'.pdf"',
        ]);
    }

}
