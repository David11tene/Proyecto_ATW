<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use App\Config\Databases;
use App\Entities\Author;
use PDO;

class AuthorRepository implements RepositoryInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Databases::getConnection();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query("SELECT * FROM author"); //salida sql
        $list = [];
        while ($row=$stmt->fetch())
        {
            $list[]=$this->hydrate($row); //row -> fila sql
        }
        return $list;
    }

    public function findById(int $id): ?object
    {
        $sql = "SELECT * FROM author WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? $this->hydrate($row) : null; //si hay fila, la convierte a Author
    }

    public function create(object $entity): bool
    {
        if(!$entity instanceof Author){
            throw new \InvalidArgumentException('Author expected');
        }

        $sql = "INSERT INTO author (first_name, last_name, username, email, password, orcid, affiliation) 
                VALUES (:fn, :ln, :usrn, :email, :passwd, :orcid, :aff)";
        
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':fn'       => $entity->getFirstName(),
            ':ln'       => $entity->getLastName(),
            ':usrn'     => $entity->getUsername(),
            ':email'    => $entity->getEmail(),
            ':passwd'   => password_hash($entity->getPassword(), PASSWORD_DEFAULT),
            ':orcid'    => $entity->getOrcid(),
            ':aff'      => $entity->getAffiliation()
        ]);
    }

    public function update(object $entity): bool
    {
        if(!$entity instanceof Author){
            throw new \InvalidArgumentException('Author expected');
        }

        $sql = "UPDATE author SET first_name = :fn, last_name = :ln, username = :usrn, email = :email, 
                password = :passwd, orcid = :orcid, affiliation = :aff WHERE id = :id";
        
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            ':fn'       => $entity->getFirstName(),
            ':ln'       => $entity->getLastName(),
            ':usrn'     => $entity->getUsername(),
            ':email'    => $entity->getEmail(),
            ':passwd'   => password_hash($entity->getPassword(), PASSWORD_DEFAULT),
            ':orcid'    => $entity->getOrcid(),
            ':aff'      => $entity->getAffiliation(),
            ':id'       => $entity->getId()
        ]);
    }

    public function delete(int $id): bool
    {
        $sql = "DELETE FROM author WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    //convierte fila sql a Author
    public function hydrate(array $row): Author
    {
        $author = new Author(
            (int)$row['id'],
            $row['first_name'],
            $row['last_name'],
            $row['username'],
            $row['email'],
            $row['password'],
            $row['orcid'],
            $row['affiliation']
        );

        //Reemplazar hash sin regenerar
        $ref = new \ReflectionClass($author);
        $prop = $ref->getProperty('password');
        $prop->setAccessible(true);
        $prop->setValue($author, $row['password']);

        return $author;
    }
}