<?php
declare(strict_types=1);
namespace App\Repositories;

use App\Config\Databases;
use App\Entities\Author;
use App\Entities\Article;
use App\Interfaces\RepositoryInterface;
use PDO;

class ArticleRepository implements RepositoryInterface{
    private PDO $db;
    
    public function __construct()
    {
        $this->db = Databases::getConnection();
    }

    public function findAll(): array
    {   
        $stmt = $this->db->query("CALL sp_article_list();");
        $rows = $stmt->fetchAll();
        $stmt->closeCursor();

        $out = [];
        foreach($rows as $r){
            $out[]=$this->hydrate($r);
        }
        return $out;
    }

    public function hydrate(array $row): Article
    {
        $article = new Article(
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
            $row['doi'],
            $row['abstract'],
            $row['keywords'],
            $row['indexation'],
            $row['magazine'],
            $row['acknowledge_area']
        );
        return $article;
    }
    public function create(object $entity): bool
    {
        if (!$entity instanceof Article) {
            throw new \InvalidArgumentException('Article expected');
        }
        $stmt = $this->db->prepare("CALL sp_create_article(:title, :description, 
        :publication_date, :author_id, :doi, :abstract, :keywords, :indexation, :magazine, :acknowledge_area)");
        $ok = $stmt->execute(
            [
                ':title' => $entity->getTitle(),
                ':description' => $entity->getDescription(),
                ':publication_date' => $entity->getPublicationDate()->format('Y-m-d'),
                ':author_id' => $entity->getAuthor()->getId(),
                ':doi' => $entity->getDoi(),
                ':abstract' => $entity->getAbstract(),
                ':keywords' => $entity->getKeywords(),
                ':indexation' => $entity->getIndexation(),
                ':magazine' => $entity->getMagazine(),
                ':acknowledge_area' => $entity->getAcknowledgeArea()
            ]);
        if ($ok) {
            $stmt->fetch();
        }
        $stmt->closeCursor();
        return $ok;
    }
    public function findById(int $id): ?object
    {
        $stmt = $this->db->prepare("CALL sp_find_article(:id)");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function update(object $entity): bool
    {
        if (!$entity instanceof Article) {
            throw new \InvalidArgumentException('Article expected');
        }

        $stmt = $this->db->prepare("CALL sp_update_article(:id, :title, :description, 
        :publication_date, :author_id, :doi, :abstract, :keywords, :indexation, :magazine, :acknowledge_area)");

        return $stmt->execute([
            ':id' => $entity->getId(),
            ':title' => $entity->getTitle(),
            ':description' => $entity->getDescription(),
            ':publication_date' => $entity->getPublicationDate()->format('Y-m-d'),
            ':author_id' => $entity->getAuthor()->getId(),
            ':doi' => $entity->getDoi(),
            ':abstract' => $entity->getAbstract(),
            ':keywords' => $entity->getKeywords(),
            ':indexation' => $entity->getIndexation(),
            ':magazine' => $entity->getMagazine(),
            ':acknowledge_area' => $entity->getAcknowledgeArea()
        ]);
    }
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("CALL sp_delete_article(:id)");
        return $stmt->execute([':id' => $id]);
    }
}

