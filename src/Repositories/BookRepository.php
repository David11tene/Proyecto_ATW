<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Config\Databases;
use App\Entities\Author;
use App\Entities\Book;
use App\Interfaces\RepositoryInterface;
use PDO;

class BookRepository implements RepositoryInterface{
    private PDO $db;
    private AuthorRepository $authorRepo;
    public function __construct()
    {
        $this->db = Databases::getConnection();
        $this->authorRepo = new AuthorRepository();
    }

    public function findAll(): array
    {   
        $stmt = $this->db->query("CALL sp_book_list();");
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();

        $out = [];
        foreach($rows as $r){
            $out[]=$this->hydrate($r);
        }
        return $out;
    }

    public function hydrate(array $row): Book
    {
        $book = new Book(
            (int)$row['id'],
            $row['title'],
            $row['description'],
            new \DateTime($row['publication_date']),
            new Author(
                (int)$row['author_id'],
                $row['first_name'],
                $row['last_name'],
                $row['username'],
                $row['email'],
                $row['password'],
                $row['orcid'],
                $row['affiliation']
            ),
            $row['isbn'],
            $row['genre'],
            (int)$row['edition']
        );
        return $book;
    }

    public function create(object $entity): bool
    {
        if (!$entity instanceof Book) {
            throw new \InvalidArgumentException('Book expected');
        }
        $stmt = $this->db->prepare("CALL sp_create_book(:title, :description, 
        :publication_date, :author_id, :isbn, :genre, :edition)");
        $ok = $stmt->execute(
            [
                ':title' => $entity->getTitle(),
                ':description' => $entity->getDescription(),
                ':publication_date' => $entity->getPublicationDate()->format('Y-m-d'),
                ':author_id' => $entity->getAuthor()->getId(),
                ':isbn' => $entity->getIsbn(),
                ':genre' => $entity->getGenre(),
                ':edition' => $entity->getEdition()
            ]);
        if ($ok) {
            $stmt->fetch();
        }
        $stmt->closeCursor();
        return $ok;
    }
    
    public function findById(int $id): ?object
    {
        $stmt = $this->db->prepare("CALL sp_find_book(:id)");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function update(object $entity): bool
    {
        if (!$entity instanceof Book) {
            throw new \InvalidArgumentException('Book expected');
        }

        $stmt = $this->db->prepare("CALL sp_update_book(:id, :title, :description, 
        :publication_date, :author_id, :isbn, :genre, :edition)");

        return $stmt->execute([
            ':id' => $entity->getId(),
            ':title' => $entity->getTitle(),
            ':description' => $entity->getDescription(),
            ':publication_date' => $entity->getPublicationDate()->format('Y-m-d'),
            ':author_id' => $entity->getAuthor()->getId(),
            ':isbn' => $entity->getIsbn(),
            ':genre' => $entity->getGenre(),
            ':edition' => $entity->getEdition()
        ]);
    }
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("CALL sp_delete_book(:id)");
        return $stmt->execute([':id' => $id]);
    }
}
