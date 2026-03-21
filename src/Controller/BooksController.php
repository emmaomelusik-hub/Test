<?php

namespace App\Controller;

use App\Entity\Books;
use App\Entity\User;
use App\Form\BooksType;
use App\Form\FiltrationType;
use App\Form\LoginToAccountType;
use App\Form\UserType;
use App\Model\Book;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;


class BooksController extends AbstractController
{
    #[Route('/book/{id}', name: 'actions', requirements: ['id' => '\d+'], defaults: ['id' => null])]
    public function addition(Request $request, EntityManagerInterface $em, ?int $id = null,): Response
    {
        if ($id === null) {
            $book = new Books();
        }else{
            $book = $em->getRepository(Books::class)->find($id);
        }

        $form = $this->createForm(BooksType::class, $book);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $newBook = $form->getData();
            $em->persist($newBook);
            $em->flush();

            if ($id) {
                $message = 'Книга обновлена!';
            } else {
                $message = 'Книга создана!';
            }
            $this->addFlash('success', $message);

            if ($id === null) {
                return $this->redirectToRoute('actions');
            }
        }

        return $this->render('books/book.html.twig', [
            'id' => $id,
            'form' => $form->createView()
        ]);
    }


    #[Route('/delete/{id}/', name: 'delete')]
    public function delete(Request $request,EntityManagerInterface $em, int $id): Response
    {
        $page = $request->query->get('page', 1);
        $book = $em->getRepository(Books::class)->find($id);

        if($book){
            $em->remove($book);
            $em->flush();
        }

        return $this->redirectToRoute('all_books', [
            'page' => $page,
        ]);
    }


    #[Route('/admin/all-books/{page}', name: 'all_books', defaults: ['page' => 1])]
    public function pagination(Request $request, int $page, EntityManagerInterface $em,): Response
    {

        $book = new Book();
        $limit = 4;
        $offset = max(0,($page - 1) * $limit);

        $qb = $em->getRepository(Books::class)->createQueryBuilder('b');

        $filterForm = $this->createForm(FiltrationType::class, $book);
        $filterForm->handleRequest($request);
        if ($filterForm->isSubmitted() && $filterForm->isValid()) {
            $newBook = $filterForm->getData();
            
            $search = $newBook->getSearch();

            if($search){
                $qb
                    ->andWhere('b.title  LIKE :search')
                    ->setParameter('search', '%' .  $search . '%');
            }

            $author = $newBook->getAuthor();
            if($author){
                $qb
                    ->andWhere('a.name LIKE :authorName')
                    ->setParameter('authorName', '%' .  $author . '%');
            }

            $searchEverywhere = $newBook->getSearchEverywhere();
            if($searchEverywhere){
                $qb
                    ->andWhere(
                        'b.title LIKE :searchEverywhere OR a.name LIKE :searchEverywhere OR c.name LIKE :searchEverywhere OR g.name IN (:searchGenre)'
                    )
                    ->setParameter('searchEverywhere', '%' . $searchEverywhere . '%')
                    ->setParameter('searchGenre', $searchEverywhere);
            }

            $genres = $newBook->getGenres();
            if(count($genres) > 0){
                $qb
                    ->andWhere('g.id IN (:selectedGenres)')
                    ->setParameter('selectedGenres', $genres);
            }

            $sort = $newBook->getSort();
            if($sort) {
                $qb
                    ->orderBy('a.name', $sort);
            }else{
                $qb
                    ->orderBy('b.id', 'DESC');
            }
        }

        $totalBooks = $qb
            ->select('COUNT(DISTINCT b.id)')
            ->leftJoin('b.author', 'a')
            ->leftJoin('b.genre', 'g')
            ->leftJoin('b.city', 'c')
            ->getQuery()
            ->getSingleScalarResult();

        $books=  $qb
            ->select('b')
            ->groupBy('b.id')
            ->setMaxResults($limit)
            ->setFirstResult($offset)
            ->getQuery()
            ->getResult();

        $maxPages = (int)ceil($totalBooks / $limit);

        $session = $request->getSession();
        if($session->get('book')){
            $count = count($session->get('book'));
        }

              return $this->render('books/all-books.html.twig', [
            'books' => $books,
            'max_pages' => $maxPages,
            'page' => $page,
            'filterForm' => $filterForm->createView(),
            'count' => $count ?? 0,

        ]);
    }

    #[Route('/favorites/{id}', name: 'favorites')]
    public function addFavorites(int $id, Request $request): Response
    {
        $page = $request->query->get('page', 1);
        $session = $request->getSession();

        if($id){
            $ids = $session->get('book', []);
            if (!in_array($id, $ids)) {
                $ids[] = $id;
                $session->set('book', $ids);
            }else{
                $ids = array_diff($ids, [$id]);
                $session->set('book', $ids);
            }
        }

        return $this->redirectToRoute('all_books', [
            'page' => $page,
        ]);
    }

    #[Route('/allFavorites', name: 'allFavorites',)]
    public function allFavorites(Request $request,EntityManagerInterface $em, ): Response
    {
        $session = $request->getSession();

        $ids = $session->get('book', []);

        $books = $em->getRepository(Books::class)->findBy([
            'id' => $ids
        ]);

        return $this->render('books/favorites.html.twig', [
            'books' => $books,
        ]);
    }

    #[Route('/removeFavorites/{id}', name: 'removeFavorites',)]
    public function removeFavorites(Request $request,int $id): Response
    {
        $session = $request->getSession();

        if($id){
            $ids = $session->get('book', []);
            if (in_array($id, $ids)) {
                $ids = array_diff($ids, [$id]);
                $session->set('book', $ids);
            }
        }

        return $this->redirectToRoute('allFavorites', []);
    }



}