<?php
require_once '../../vendor/autoload.php';

use App\Repositories\ArticleRepository;

try{
    echo "=== Prueba del método findAll() de ArticleRepository ===\n\n";    
    $articleRepository = new ArticleRepository();
    
    echo "Obteniendo todos los artículos...\n";
    $articles = $articleRepository->findAll();
    
    if (empty($articles)) {
        echo "No se encontraron artículos en la base de datos.\n";
    } else {
        echo "Se encontraron " . count($articles) . " artículo(s):\n\n";
        
        foreach ($articles as $index => $article) {
            echo "--- Artículo " . ($index + 1) . " ---\n";
            echo "ID: " . $article->getId() . "\n";
            echo "Título: " . $article->getTitle() . "\n";
            echo "Descripción: " . $article->getDescription() . "\n";
            echo "Fecha de publicación: " . $article->getPublicationDate()->format('Y-m-d') . "\n";
            echo "Autor: " . $article->getAuthor()->getFirstName() . " " . $article->getAuthor()->getLastName() . "\n";
            echo "DOI: " . $article->getDoi() . "\n";
            echo "Resumen: " . $article->getAbstract() . "\n";
            echo "Palabras clave: " . $article->getKeywords() . "\n";
            echo "Indexación: " . $article->getIndexation() . "\n";
            echo "Revista: " . $article->getMagazine() . "\n";
            echo "Área de reconocimiento: " . $article->getAcknowledgeArea() . "\n";
            echo "\n";
        }
    }
    
    echo "\n=== Prueba del método findById() de ArticleRepository ===\n\n";
    
    $id = 5; 
    
    echo "Buscando artículo con ID: $id...\n";
    
    $foundArticle = $articleRepository->findById($id);
    
    if ($foundArticle) {
        echo "Artículo encontrado:\n";
        echo "ID: " . $foundArticle->getId() . "\n";
        echo "Título: " . $foundArticle->getTitle() . "\n";
        echo "Descripción: " . $foundArticle->getDescription() . "\n";
        echo "Fecha de publicación: " . $foundArticle->getPublicationDate()->format('Y-m-d') . "\n";
        echo "Autor: " . $foundArticle->getAuthor()->getFirstName() . " " . $foundArticle->getAuthor()->getLastName() . "\n";
        echo "DOI: " . $foundArticle->getDoi() . "\n";
        echo "Resumen: " . $foundArticle->getAbstract() . "\n";
        echo "Palabras clave: " . $foundArticle->getKeywords() . "\n";
        echo "Indexación: " . $foundArticle->getIndexation() . "\n";
        echo "Revista: " . $foundArticle->getMagazine() . "\n";
        echo "Área de reconocimiento: " . $foundArticle->getAcknowledgeArea() . "\n";
    } else {
        echo "No se encontró el artículo con ID: $id\n";
    }
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
} catch (Error $e) {
    echo "Error fatal: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . "\n";
    echo "Línea: " . $e->getLine() . "\n";
}

echo "\n=== Fin de la prueba ===\n";