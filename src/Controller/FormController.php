<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use App\Form\Type\ProduitType; // استدعاء الفورم ديالك

final class FormController extends AbstractController
{
    #[Route('/form', name: 'app_form')]
    public function index(Request $request): Response
    {
        // إنشاء الفورم
        $form = $this->createForm(ProduitType::class);

        // معالجة البيانات اللي جايه من الفورم
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            // هنا البيانات ديال الفورم موجودة فـ $data
            // مثلا $data['quantity'], $data['color']

            $this->addFlash('success', 'Produit ajouté avec succès !');
        }

        return $this->render('form/index.html.twig', [
            'form' => $form->createView()
        ]);
    }
}
