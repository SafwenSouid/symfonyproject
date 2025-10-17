<?php

namespace App\Controller;

use App\Entity\Author;
use App\Entity\User;
use Doctrine\Migrations\Exception\ManagerRegestry;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    #[Route('/author', name: 'app_author')]
    public function index(): Response
    {
        return $this->render('author/index.html.twig', [
            'controller_name' => 'AuthorController',
        ]);
    }
    #[Route('/list', name: 'app_author_list')]
    public function listAuthors(): Response
    {
       // $authors=[];
        $authors = array(
array('id' => 1, 'picture' => '/images/Victor-Hugo.jpeg','username' => 'Victor Hugo', 'email' =>
'victor.hugo@gmail.com ', 'nb_books' => 100),
array('id' => 2, 'picture' => '/images/william-shakespeare.jpg','username' => ' William Shakespeare', 'email' =>
' william.shakespeare@gmail.com', 'nb_books' => 200 ),
array('id' => 3, 'picture' => '/images/Taha_Hussein.jpg','username' => 'Taha Hussein', 'email' =>
'taha.hussein@gmail.com', 'nb_books' => 300),
);
        return $this->render('author/list.html.twig', [
            'list'=>$authors,

        ]);
    }
 #[Route('/ch1', name: 'app_ch1')]
    public function test1(): Response
    {
        return $this->render('author/test1.html.twig', [
        ]);
    }
     #[Route('/ch2', name: 'app_ch2')]
    public function test2(): Response
    {
        return $this->render('author/test2.html.twig', [
        ]);
    }

    #[Route('/new', name: 'app_author_new')]
    public function newAuthor(ManagerRegistry$doctrine): Response
    {
        $Author = new Author();
        $Author->setUsername('Hayder');
        $Author->setEmail('hayder@esprit.tn');
        
        $em=$doctrine->getManager();
        $em->persist($Author);
        $em->flush();
        return new Response("Ajout effectué");
    }

   #[Route('/getAll', name: 'app_author_getAll')]
    public function getAllAuthor(ManagerRegistry $doctrine): Response
    {
       $repo=$doctrine->getRepository(Author::class);
       $authors=$repo->findAll();
       return $this->render('author/list.html.twig',[
         'list'=>$authors ]);
    }
     
}