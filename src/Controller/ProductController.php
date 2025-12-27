<?php
declare(strict_types=1);

namespace App\Controller;

use App\Form\OrderType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ProductController extends AbstractController
{
    #[Route("/orderproduct", name: "app_product")]
    public function index(Request $request): Response
    {
        $form = $this->createForm(OrderType::class);
        //handling request here if present (submitted and valid)
        return $this->render("product/index.html.twig", [
            "controller_name" => "ProductController",
            "form" => $form,
        ]);
    }
}
