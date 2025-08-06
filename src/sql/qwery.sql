/* 2025-07-17 18:01:39 [11 ms] */ 
CREATE DATABASE project_db
    DEFAULT CHARACTER SET = 'utf8mb4';
/* 2025-07-17 18:06:14 [43 ms] */ 
CREATE TABLE author(  
    id int PRIMARY KEY AUTO_INCREMENT,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL,
    orcid VARCHAR(20) NOT NULL,
    affiliation VARCHAR(50) NOT NULL
);

INSERT INTO author (first_name, last_name, username, email, password, orcid, affiliation)
VALUES




/* 2025-07-17 18:12:42 [52 ms] */ 
CREATE TABLE publication(
    id int PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description VARCHAR(100) NOT NULL,
    publication_date DATE NOT NULL,
    author_id int NOT NULL,
    type ENUM('book', 'article') NOT NULL,
        FOREIGN KEY (author_id) REFERENCES author(id)
        ON DELETE CASCADE

);

CREATE TABLE book(
    publication_id int AUTO_INCREMENT PRIMARY KEY,
    isbn VARCHAR(20) NOT NULL,
    genre VARCHAR(20) NOT NULL,
    edition INT NOT NULL,
    FOREIGN KEY (publication_id) REFERENCES publication(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE article(
    publication_id int AUTO_INCREMENT PRIMARY KEY,
    doi VARCHAR(20) NOT NULL,
    abstract VARCHAR(300) NOT NULL,
    keywords VARCHAR(50) NOT NULL,
    indexation VARCHAR(20) NOT NULL,
    magazine VARCHAR(100) NOT NULL,
    acknowledge_area VARCHAR(100) NOT NULL,
    FOREIGN KEY (publication_id) REFERENCES publication(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
)


INSERT INTO author (first_name, last_name, username, email, password, orcid, affiliation)
VALUES
    ('John', 'Doe', 'johndoe', 'johndoe@gmail.com', 'john1234', '0000-0002-1825-0097', 'University of Example'),
    ('Jane', 'Smith', 'janesmith', 'janesmith@outlook.com', 'jane2023', '0000-0003-1686-2850', 'Example Institute'),
    ('Michael', 'Johnson', 'michaeljohnson', 'michaeljohnson@gmail.com', 'michael987', '0000-0002-2872-3661', 'Tech University'),
    ('Emily', 'Davis', 'emilydavis', 'emilydavis@outlook.com', 'emily321', '0000-0001-5779-5206', 'Global Research Center');

SELECT * FROM author;

INSERT INTO publication (title, description, publication_date, author_id, type)
VALUES
    ('Impacto de la IA en la Educación', 'Un análisis del impacto de la inteligencia artificial en el sector educativo', '2025-03-15', 1, 'article'),
    ('Desarrollo de Aplicaciones con IA', 'Guía para el desarrollo de aplicaciones utilizando inteligencia artificial', '2025-02-10', 2, 'article'),
    ('Bases de Datos Distribuidas', 'Libro sobre conceptos y arquitecturas de bases de datos distribuidas', '2025-01-05', 3, 'book'),
    ('Programación en Python', 'Guía práctica para aprender programación en Python desde cero', '2025-01-01', 4, 'book')


SELECT * FROM publication;
ALTER TABLE book MODIFY genre VARCHAR(50);

SHOW COLUMNS FROM book;

INSERT INTO book (publication_id, isbn, genre, edition)
VALUES
    (7, '978-3-16-148410-0', 'Base de datos', 1),
    (8, '978-1-23456-789-7', 'Programación', 1);
SHOW COLUMNS FROM article;

INSERT INTO article (publication_id, doi, abstract, keywords, indexation, magazine, acknowledge_area)
VALUES
    (5, '10.3000/edu789', 'Este artículo analiza el impacto de la inteligencia artificial en la educación, abordando beneficios, desafíos y perspectivas futuras.', 'Educación, IA, Innovación', 'Scopus', 'Revista de Tecnología Educativa', 'Inteligencia Artificial en Educación'),
    (6, '10.2000/abc456', 'Este artículo trata sobre el desarrollo de aplicaciones con inteligencia artificial, incluyendo metodologías, herramientas y casos de uso.', 'Aplicaciones, IA, Desarrollo', 'ScienceDirect', 'Revista Internacional de Tecnología', 'Desarrollo de Aplicaciones con IA');

SELECT * FROM book;