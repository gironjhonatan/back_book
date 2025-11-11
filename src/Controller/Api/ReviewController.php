<?php

namespace App\Controller\Api;

use App\Entity\Review;
use App\Repository\ReviewRepository;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;

#[Route('/api/reviews', name: 'api_reviews_')]
class ReviewController extends AbstractController
{
    #[Route('', methods: ['GET'])]
    public function index(ReviewRepository $reviewRepository): JsonResponse
    {
        $reviews = $reviewRepository->findAll();
        $data = [];

        foreach ($reviews as $review) {
            $data[] = [
                'id' => $review->getId(),
                'book_id' => $review->getBook()->getId(),
                'rating' => $review->getRating(),
                'comment' => $review->getComment(),
                'created_at' => $review->getCreatedAt()->format('Y-m-d H:i:s'),
            ];
        }

        return $this->json($data);
    }

    #[Route('', methods: ['POST'])]
    public function create(
        Request $request,
        BookRepository $bookRepo,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        $book = $bookRepo->find($data['book_id'] ?? 0);
        if (!$book) {
            return $this->json(['error' => 'book_id no existe'], 400);
        }

        $review = (new Review())
            ->setBook($book)
            ->setRating($data['rating'] ?? null)
            ->setComment($data['comment'] ?? '');

        $errors = $validator->validate($review);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $em->persist($review);
        $em->flush();

        return $this->json([
            'id' => $review->getId(),
            'created_at' => $review->getCreatedAt()->format('Y-m-d H:i:s'),
        ], 201);
    }

    #[Route('/{id}', methods: ['GET'])]
    public function show(ReviewRepository $reviewRepository, int $id): JsonResponse
    {
        $review = $reviewRepository->find($id);

        if (!$review) {
            return $this->json(['error' => 'Review no encontrada'], 404);
        }

        return $this->json([
            'id' => $review->getId(),
            'book_id' => $review->getBook()->getId(),
            'rating' => $review->getRating(),
            'comment' => $review->getComment(),
            'created_at' => $review->getCreatedAt()->format('Y-m-d H:i:s'),
        ]);
    }

    #[Route('/{id}', methods: ['PUT', 'PATCH'])]
    public function update(
        int $id,
        Request $request,
        ReviewRepository $reviewRepository,
        EntityManagerInterface $em,
        ValidatorInterface $validator
    ): JsonResponse {
        $review = $reviewRepository->find($id);
        if (!$review) {
            return $this->json(['error' => 'Review no encontrada'], 404);
        }

        $data = json_decode($request->getContent(), true);
        if (isset($data['rating'])) $review->setRating($data['rating']);
        if (isset($data['comment'])) $review->setComment($data['comment']);

        $errors = $validator->validate($review);
        if (count($errors) > 0) {
            return $this->json(['errors' => (string) $errors], 400);
        }

        $em->flush();

        return $this->json(['message' => 'Review actualizada correctamente']);
    }

    #[Route('/{id}', methods: ['DELETE'])]
    public function delete(
        int $id,
        ReviewRepository $reviewRepository,
        EntityManagerInterface $em
    ): JsonResponse {
        $review = $reviewRepository->find($id);

        if (!$review) {
            return $this->json(['error' => 'Review no encontrada'], 404);
        }

        $em->remove($review);
        $em->flush();

        return $this->json(['message' => 'Review eliminada correctamente']);
    }
}
