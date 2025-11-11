<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    public function getBooksWithAverageRating(): array
    {
        $qb = $this->createQueryBuilder('b')
            ->leftJoin('b.reviews', 'r')
            ->addSelect('r') 
            ->addSelect('AVG(r.rating) AS avg_rating')
            ->groupBy('b.id')
            ->getQuery()
            ->getResult();

        $result = [];

        foreach ($qb as $row) {
            $book = $row[0];
            $reviews = [];

            foreach ($book->getReviews() as $review) {
                $reviews[] = [
                    'id' => $review->getId(),
                    'rating' => $review->getRating(),
                    'comment' => $review->getComment(),
                    'created_at' => $review->getCreatedAt()?->format('Y-m-d H:i:s'),
                ];
            }

            $result[] = [
                'id' => $book->getId(),
                'title' => $book->getTitle(),
                'author' => $book->getAuthor(),
                'published_year' => $book->getPublishedYear(),
                'average_rating' => $row['avg_rating'] ? round($row['avg_rating'], 1) : null,
                'reviews' => $reviews, 
            ];
        }

        return $result;
    }
}
