USE bibliotech_php; 

INSERT INTO users (name, email, password) VALUES
('Mohamed', 'mohamed@example.com', 'Mohamed@123'),
('Admin', 'admin@example.com', 'Admin@456'),
('Sara', 'sara@example.com', 'Sara@789'),
('Youssef', 'youssef@example.com', 'Youssef@321');


INSERT INTO adherents (nom, prenom, email, telephone) VALUES
('Hrymaz', 'Mohamed', 'mohamed.member@gmail.com', '0612345678'),
('Amrani', 'Youssef', 'youssef.member@gmail.com', '0623456789'),
('Alaoui', 'Sara', 'sara.member@gmail.com', '0634567890'),
('Benali', 'Hamza', 'hamza.member@gmail.com', '0645678901'),
('Tazi', 'Salma', 'salma.member@gmail.com', '0656789012'),
('Idrissi', 'Omar', 'omar.member@gmail.com', '0667890123'),
('Fassi', 'Nadia', 'nadia.member@gmail.com', '0678901234'),
('Karimi', 'Anas', 'anas.member@gmail.com', '0689012345'),
('Bennani', 'Imane', 'imane.member@gmail.com', '0690123456'),
('Saidi', 'Adam', 'adam.member@gmail.com', '0601234567');


INSERT INTO ouvrages 
(titre, auteur, ISBN, annee_publication, nombre_exemplaires) VALUES
('Clean Code', 'Robert C. Martin', '9780132350884', 2008, 5),
('Atomic Habits', 'James Clear', '9780735211292', 2018, 8),
('The Pragmatic Programmer', 'David Thomas', '9780135957059', 2019, 4),
('Learning SQL', 'Alan Beaulieu', '9781492057611', 2020, 6),
('Rich Dad Poor Dad', 'Robert Kiyosaki', '9781612680194', 1997, 7),
('The Alchemist', 'Paulo Coelho', '9780062315007', 1988, 5),
('Deep Work', 'Cal Newport', '9781455586691', 2016, 4),
('Think and Grow Rich', 'Napoleon Hill', '9781585424337', 1937, 3),
('The Psychology of Money', 'Morgan Housel', '9780857197689', 2020, 6),
('Introduction to Algorithms', 'Thomas H. Cormen', '9780262046305', 2022, 2),
('1984', 'George Orwell', '9780451524935', 1949, 5),
('The Lean Startup', 'Eric Ries', '9780307887894', 2011, 4),
('Start with Why', 'Simon Sinek', '9781591846444', 2009, 3),
('Zero to One', 'Peter Thiel', '9780804139298', 2014, 4),
('Clean Architecture', 'Robert C. Martin', '9780134494166', 2017, 3),
('Eloquent JavaScript', 'Marijn Haverbeke', '9781593279509', 2018, 5),
('JavaScript: The Good Parts', 'Douglas Crockford', '9780596517748', 2008, 4),
('PHP and MySQL Web Development', 'Luke Welling', '9780133038637', 2016, 3),
('The Hobbit', 'J.R.R. Tolkien', '9780547928227', 1937, 6),
('The Lord of the Rings', 'J.R.R. Tolkien', '9780544003415', 1954, 5);


INSERT INTO categories (libelle, description_book) VALUES
('Programming', 'Books about programming and software development'),
('Database', 'Books about databases and SQL'),
('Web Development', 'Books about web technologies'),
('Business', 'Books about business and entrepreneurship'),
('Personal Development', 'Books about self-improvement'),
('Psychology', 'Books about human behavior and psychology'),
('Fiction', 'Fiction and imaginary stories'),
('Science', 'Scientific and technical books'),
('Algorithms', 'Books about algorithms and data structures'),
('Fantasy', 'Fantasy and adventure books');

INSERT INTO ouvrage_categories (ouvrage_id, categorie_id) VALUES
(1, 1),
(1, 3),
(2, 5),
(3, 1),
(4, 2),
(5, 4),
(6, 7),
(7, 5),
(8, 4),
(9, 6),
(10, 9),
(11, 7),
(12, 4),
(13, 4),
(14, 4),
(15, 1),
(16, 3),
(17, 1),
(18, 3),
(19, 10),
(20, 10);


INSERT INTO prets
(date_sortie, date_retour, date_retour_reelle, adherent_id, ouvrage_id) VALUES
('2026-12-01', '2026-12-15', '2026-12-14', 1, 1),
('2026-12-02', '2026-12-16', NULL, 2, 2),
('2026-12-03', '2026-12-17', '2026-12-18', 3, 3),
('2026-12-04', '2026-12-18', NULL, 4, 4),
('2026-12-05', '2026-12-19', '2026-12-19', 5, 5),
('2026-12-06', '2026-12-20', NULL, 6, 6),
('2026-12-07', '2026-12-21', NULL, 7, 7),
('2026-12-08', '2026-12-22', '2026-12-21', 8, 8),
('2026-12-09', '2026-12-23', NULL, 9, 9),
('2026-12-10', '2026-12-24', NULL, 10, 10),
('2026-12-11', '2026-12-25', '2026-12-24', 1, 11),
('2026-12-12', '2026-12-26', NULL, 2, 12),
('2026-12-13', '2026-12-27', '2026-12-26', 3, 13),
('2026-12-14', '2026-12-28', NULL, 4, 14),
('2026-12-15', '2026-12-29', NULL, 5, 15);

