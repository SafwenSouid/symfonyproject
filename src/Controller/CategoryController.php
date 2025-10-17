<?php

namespace App\Controller;

use App\Entity\Category;
use App\Form\CategoryType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class CategoryController extends AbstractController
{

    #[Route('/listCategory', name: 'app_list_category')]
    public function listCategories(ManagerRegistry $doctrine): Response
    {
        $categoryRepo = $doctrine->getRepository(Category::class);
        $categories = $categoryRepo->findAll();

        return $this->render('category/list.html.twig', [
            'categories' => $categories,
        ]);
    }
    #[Route('/category/delete/{id}', name: 'app_delete_category')]
public function deleteCategory(int $id, ManagerRegistry $doctrine): Response
{
    $em = $doctrine->getManager();
    $category = $em->getRepository(Category::class)->find($id);

    if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }
    $em->remove($category);
    $em->flush();
    $this->addFlash('success', 'Category and all related books have been deleted.');

    return $this->redirectToRoute('app_list_category');
}

}
