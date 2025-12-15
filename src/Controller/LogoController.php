<?php
namespace App\Controller;

use App\Entity\Sponsor;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class LogoController extends AbstractController
{
    #[Route('/logo/{id}', name: 'app_sponsor_logo', methods: ['GET'])]
    public function showLogo(Sponsor $sponsor): Response
    {
        $logoData = $sponsor->getLogo();

        if ($logoData === null) {
            $defaultPath = $this->getParameter('kernel.project_dir') . '/public/img/default.png';

            $logoData = file_get_contents($defaultPath);
            $mimeType = 'image/png';
        } else {

            $mimeType = 'image/png';
        }

        return new Response(
            $logoData,
            Response::HTTP_OK,
            [
                'Content-Type' => $mimeType,
                'Content-Length' => strlen($logoData),
                'Content-Disposition' => 'inline; filename="logo-' . $sponsor->getId() . '.png"',
            ]
        );
    }
}
