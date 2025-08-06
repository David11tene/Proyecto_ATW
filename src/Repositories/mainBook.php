<?php
require_once '../../vendor/autoload.php';

use App\Repositories\BookRepository;
use App\Entities\Book;

try {

    $bookRepository = new BookRepository();
/*=====================================BUSQUEDA TOTAL==============================================================*/ 
    echo "=== PRUEBA 2 del método findAll() de BookRepository ===\n\n";
    echo "Obteniendo todos los libros...\n";
    $books = $bookRepository->findAll(); 
    if (empty($books)) {
        echo "No se encontraron libros en la base de datos.\n";
    } else {
        echo "Se encontraron " . count($books) . " libro(s):\n\n";
        
        foreach ($books as $index => $book) {
            echo "--- Libro " . ($index + 1) . " ---\n";
            echo "ID: " . $book->getId() . "\n";
            echo "Título: " . $book->getTitle() . "\n";
            echo "Descripción: " . $book->getDescription() . "\n";
            echo "Fecha de publicación: " . $book->getPublicationDate()->format('Y-m-d') . "\n";
            echo "Autor: " . $book->getAuthor()->getFirstName() . " " . $book->getAuthor()->getLastName() . "\n";
            echo "ISBN: " . $book->getIsbn() . "\n";
            echo "Género: " . $book->getGenre() . "\n";
            echo "Edición: " . $book->getEdition() . "\n";
            echo "\n";
        }
    }
    
/*=====================================BUSQUEDA MEDIANTE ID==============================================================*/ 
    echo "\n=== PRUEBA 2 del método findById() de BookRepository ===\n\n";
    $id = 8;
    echo "Buscando libro con ID: $id...\n"; 
    $foundBook = $bookRepository->findById($id);
    if ($foundBook) {
        echo "Libro encontrado:\n";
        echo "ID: " . $foundBook->getId() . "\n";
        echo "Título: " . $foundBook->getTitle() . "\n";
        echo "Descripción: " . $foundBook->getDescription() . "\n";
        echo "Fecha de publicación: " . $foundBook->getPublicationDate()->format('Y-m-d') . "\n";
        echo "Autor: " . $foundBook->getAuthor()->getFirstName() . " " . $foundBook->getAuthor()->getLastName() . "\n";
        echo "ISBN: " . $foundBook->getIsbn() . "\n";
        echo "Género: " . $foundBook->getGenre() . "\n";
        echo "Edición: " . $foundBook->getEdition() . "\n";
    } else {
        echo "No se encontró el libro con ID: $id\n";
    }

/*=====================================CREACION DE LIBRO==============================================================*/ 

    echo "\n=== PRUEBA 2 del método create() de BookRepository ===\n\n";
    
    try {

        $authorId = 1; 
        
        $authorRepo = new \App\Repositories\AuthorRepository();
        $author = $authorRepo->findById($authorId);
        
        if (!$author) {
            echo "No se encontró el autor con ID: $authorId\n";
            echo "Cambia el valor de \$authorId por un ID válido.\n";
        } else {
            $newBook = new Book(
                0,
                'Libro de PRUEBA 2 - PHP Testing',
                'Este es un libro de PRUEBA 2 creado desde PHP para verificar el método create.',
                new \DateTime('2025-08-01'),
                $author,
                '978-1-23456-789-0',
                'Programación',
                1
            );
            
            echo "Creando nuevo libro...\n";
            echo "Título: " . $newBook->getTitle() . "\n";
            echo "Autor: " . $author->getFirstName() . " " . $author->getLastName() . " (ID: $authorId)\n";
            echo "ISBN: " . $newBook->getIsbn() . "\n";
            
            $result = $bookRepository->create($newBook);
            
            if ($result) {
                echo "Libro creado exitosamente!\n";
                echo "Verificando que se creó correctamente...\n";                
                $booksAfterCreate = $bookRepository->findAll();
                echo "Total de libros después de crear: " . count($booksAfterCreate) . "\n";
                
            } else {
                echo "Error al crear el libro\n";
            }
        }
        
    } catch (Exception $createError) {
        echo "Error durante la creación: " . $createError->getMessage() . "\n";
    }

 /*=====================================ELIMINACION DE LIBRO==============================================================*/ 
    echo "\n=== PRUEBA 2 del método delete() de BookRepository ===\n\n";
    
    try {
        $deleteId = 13; 
        
        echo "Intentando eliminar libro con ID: $deleteId...\n";
        
        $bookToDelete = $bookRepository->findById($deleteId);
        
        if ($bookToDelete) {
            echo "Libro encontrado para eliminar:\n";
            echo "Título: " . $bookToDelete->getTitle() . "\n";
            echo "Autor: " . $bookToDelete->getAuthor()->getFirstName() . " " . $bookToDelete->getAuthor()->getLastName() . "\n";
            
            $booksBeforeDelete = $bookRepository->findAll();
            echo "Total de libros antes de eliminar: " . count($booksBeforeDelete) . "\n";
            
            $deleteResult = $bookRepository->delete($deleteId);
            
            if ($deleteResult) {
                echo "Libro eliminado exitosamente!\n";
                
                $booksAfterDelete = $bookRepository->findAll();
                echo "Total de libros después de eliminar: " . count($booksAfterDelete) . "\n";
                
                $deletedBook = $bookRepository->findById($deleteId);
                if (!$deletedBook) {
                    echo "Confirmado: El libro ya no existe en la base de datos.\n";
                } else {
                    echo " Error: El libro aún existe después de eliminar.\n";
                }
                
            } else {
                echo " Error al eliminar el libro\n";
            }
            
        } else {
            echo " No se encontró el libro con ID: $deleteId\n";
            echo "Cambia el valor de \$deleteId por un ID válido.\n";
            echo "IDs disponibles basados en findAll(): ";
            $currentBooks = $bookRepository->findAll();
            foreach ($currentBooks as $book) {
                echo $book->getId() . " ";
            }
            echo "\n";
        }
        
    } catch (Exception $deleteError) {
        echo " Error durante la eliminación: " . $deleteError->getMessage() . "\n";
    }

 /*=====================================ACTUALIZACION DE LIBRO==============================================================*/ 
    echo "\n=== PRUEBA 2 del método update() de BookRepository ===\n\n";
    
    try {
        $updateId = 1;
        echo "Intentando actualizar libro con ID: $updateId...\n";
        $bookToUpdate = $bookRepository->findById($updateId);
        
        if ($bookToUpdate) {
            echo "Libro encontrado para actualizar:\n";
            echo "Título actual: " . $bookToUpdate->getTitle() . "\n";
            echo "Descripción actual: " . $bookToUpdate->getDescription() . "\n";
            echo "Género actual: " . $bookToUpdate->getGenre() . "\n";
            echo "Edición actual: " . $bookToUpdate->getEdition() . "\n";
            echo "\n";
            
            $updatedBook = new Book(
                $updateId, 
                'LIBRO ACTUALIZADO - ' . $bookToUpdate->getTitle(),
                'DESCRIPCIÓN ACTUALIZADA: ' . $bookToUpdate->getDescription(),
                new \DateTime('2025-12-31'), 
                $bookToUpdate->getAuthor(),
                $bookToUpdate->getIsbn(), 
                'Ciencia Ficción',
                $bookToUpdate->getEdition() + 1 
            );
            
            echo "Actualizando con nuevos datos:\n";
            echo "Nuevo título: " . $updatedBook->getTitle() . "\n";
            echo "Nueva descripción: " . $updatedBook->getDescription() . "\n";
            echo "Nueva fecha: " . $updatedBook->getPublicationDate()->format('Y-m-d') . "\n";
            echo "Nuevo género: " . $updatedBook->getGenre() . "\n";
            echo "Nueva edición: " . $updatedBook->getEdition() . "\n";
            echo "\n";
            

            $updateResult = $bookRepository->update($updatedBook);
            
            if ($updateResult) {
                echo "Libro actualizado exitosamente!\n";
                $verifyBook = $bookRepository->findById($updateId);
                if ($verifyBook) {
                    echo "Verificación de actualización:\n";
                    echo "ID: " . $verifyBook->getId() . "\n";
                    echo "Título: " . $verifyBook->getTitle() . "\n";
                    echo "Descripción: " . $verifyBook->getDescription() . "\n";
                    echo "Fecha: " . $verifyBook->getPublicationDate()->format('Y-m-d') . "\n";
                    echo "Género: " . $verifyBook->getGenre() . "\n";
                    echo "Edición: " . $verifyBook->getEdition() . "\n";
                    echo "Actualización confirmada!\n";
                } else {
                    echo "Error: No se pudo verificar la actualización\n";
                }
                
            } else {
                echo "Error al actualizar el libro\n";
            }
            
        } else {
            echo "No se encontró el libro con ID: $updateId\n";
            echo "Cambia el valor de \$updateId por un ID válido.\n";
            echo "IDs disponibles: ";
            $currentBooks = $bookRepository->findAll();
            foreach ($currentBooks as $book) {
                echo $book->getId() . " ";
            }
            echo "\n";
        }
        
    } catch (Exception $updateError) {
        echo "Error durante la actualización: " . $updateError->getMessage() . "\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
}


echo "\n=== Fin de la PRUEBA 2 ===\n";