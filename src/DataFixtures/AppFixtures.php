<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $books = [
            ['El Arte de Programar', 'Donald Knuth', 1968],
            ['Clean Code', 'Robert C. Martin', 2008],
            ['Refactoring', 'Martin Fowler', 1999],
            ['Design Patterns', 'Erich Gamma', 1994],
        ];

        foreach ($books as [$title, $author, $year]) {
            $book = (new Book())
                ->setTitle($title)
                ->setAuthor($author)
                ->setPublishedYear($year);

            $manager->persist($book);

            for ($i = 0; $i < 2; $i++) {
                $review = (new Review())
                    ->setBook($book)
                    ->setRating(rand(1, 5))
                    ->setComment('Comentario de prueba #' . ($i + 1))
                    ->setCreatedAt(new \DateTimeImmutable());

                $manager->persist($review);
            }
        }

        $manager->flush();
    }
}
