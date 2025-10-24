<?php

namespace App\Service;

use Dompdf\Dompdf;
use Dompdf\Options;
use Twig\Environment;

class PdfGenerator
{
    private Environment $twig;

    public function __construct(Environment $twig)
    {
        $this->twig = $twig;
    }

    /**
     * Génère un PDF à partir d’un template Twig et renvoie le contenu binaire.
     */
    public function generateFromTemplate(string $template, array $data = []): string
    {
        // 1️⃣ Générer le HTML avec Twig
        $html = $this->twig->render($template, $data);

        // 2️⃣ Configurer Dompdf
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans'); // supporte UTF-8
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true); // pour les images externes
        $options->set('isRemoteEnabled', true);
        $options->set('enable_remote', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        // 3️⃣ Retourner le PDF binaire
        return $dompdf->output();
    }
}
