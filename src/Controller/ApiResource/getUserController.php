<?php

namespace App\Controller\ApiResource;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

class getUserController extends AbstractController{
    #[Route('/api/resource/get/user', name: 'app_api_resource_get_user')]
    public function index(): JsonResponse
    {
      $this->json([
        'message'=>''
      ],200);    }
}

?>