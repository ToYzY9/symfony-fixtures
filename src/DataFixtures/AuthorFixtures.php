<?php

namespace App\DataFixtures;

use App\Entity\Author;
use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use \Faker\Factory;
use \FakerRestaurant\Provider\fr_FR\Restaurant;

class AuthorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {

        $faker = Factory::create('fr_FR');
        $faker->addProvider(new Restaurant($faker));

        $authors = [];
        
        for ($i=1; $i <= 10; $i++)
        {
            $author = new Author();
            $author->setName("Author{$i}");
            // $author->addBook($this->getReference('BOOK' . $faker->numberBetween(1, 50), Book::class));

            $manager->persist($author);

            $authors[] = $author;
            // ou
            // $this->addReference("AUTHOR{$i}", $author);
        }



        for ($i=1; $i <= 50; $i++) {
            $book = new Book();
            $book->setTitle("BOOK{$i}");
            $book->addAuthor($faker->randomElement($authors));

            // $books[] = $book;
            // ou
            $this->addReference("BOOK{$i}", $book);

            $manager->persist($book);
        }

        $manager->flush();
    }
}
