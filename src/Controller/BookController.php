<?php

namespace App\Controller;
use App\Entity\Category;
use App\Entity\Book;
use App\Form\BookType;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class BookController extends AbstractController
{
    #[Route('/addbook', name: 'app_book_add')]
    public function addBook(Request $request, ManagerRegistry $doctrine): Response
    {
        $book = new Book();
        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em = $doctrine->getManager();
            $em->persist($book);
            $em->flush();

            $this->addFlash('success', 'Book added successfully!');
            return $this->redirectToRoute('app_book_list');
        }

        return $this->render('book/add.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/editbook/{id}', name: 'app_book_edit')]
    public function updateBook(int $id, Request $request, ManagerRegistry $doctrine): Response
    {
        $em = $doctrine->getManager();
        $book = $em->getRepository(Book::class)->find($id);

        if (!$book) {
            throw $this->createNotFoundException('Book not found');
        }

        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Book updated successfully!');
            return $this->redirectToRoute('app_book_list');
        }

        return $this->render('book/edit.html.twig', [
            'form' => $form->createView(),
            'book' => $book,
        ]);
    }

    #[Route('/book/delete/{id}', name: 'app_book_delete')]
    public function deleteBook(int $id, ManagerRegistry $doctrine): Response
    {
        $em = $doctrine->getManager();
        $book = $em->getRepository(Book::class)->find($id);

        if (!$book) {
            throw $this->createNotFoundException('Book not found');
        }

        $em->remove($book);
        $em->flush();

        $this->addFlash('success', 'Book deleted successfully!');
        return $this->redirectToRoute('app_book_list');
    }
    #[Route('/getAllBooks', name: 'app_book_list')]
public function listBooks(ManagerRegistry $doctrine): Response
{
    $books = $doctrine->getRepository(Book::class)->findAll();

    return $this->render('book/list.html.twig', [
        'books' => $books,
    ]);
}
  #[Route('/categoryBook/{name}', name: 'app_books_by_category')]
public function booksByCategory(string $name, ManagerRegistry $doctrine): Response
{
    $categoryRepo = $doctrine->getRepository(Category::class);
    $bookRepo = $doctrine->getRepository(Book::class);

    $category = $categoryRepo->findOneBy(['name' => $name]);

    if (!$category) {
        throw $this->createNotFoundException('Category not found');
    }

    $books = $bookRepo->findBy(['category' => $category, 'enabled' => true]);

    return $this->render('book/by_category.html.twig', [
        'category' => $category,
        'books' => $books,
    ]);
}



}
