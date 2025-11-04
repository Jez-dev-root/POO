<?php
require __DIR__ . '/../src/Autoload.php';

use Repositories\{BookRepository, AuthorRepository, CategoryRepository, UserRepository, LoanRepository};
use Services\Library;

function h1($t){ echo "\n=== $t ===\n"; }
function row($x){ echo json_encode($x, JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT) . "\n"; }

$lib = new Library(
    new BookRepository(),
    new AuthorRepository(),
    new CategoryRepository(),
    new UserRepository(),
    new LoanRepository()
);

// Seed mínimo
h1('Seed de autores, categorías, usuarios, libros');
$a1 = $lib->addAuthor('Gabriel García Márquez');
$a2 = $lib->addAuthor('J. K. Rowling');
$c1 = $lib->addCategory('Realismo mágico');
$c2 = $lib->addCategory('Fantasía');
$u1 = $lib->addUser('Ana');
$u2 = $lib->addUser('Carlos');

$b1 = $lib->addBook('Cien años de soledad', [$a1['id']], $c1['id'], 2);
$b2 = $lib->addBook('El amor en los tiempos del cólera', [$a1['id']], $c1['id'], 1);
$b3 = $lib->addBook('Harry Potter y la piedra filosofal', [$a2['id']], $c2['id'], 3);

row(['authors'=>$lib->listAuthors()]);
row(['categories'=>$lib->listCategories()]);
row(['books'=>$lib->listBooks()]);
row(['users'=>$lib->listUsers()]);

// Búsquedas
h1('Búsqueda por título: "harry"');
row($lib->searchBooksByTitle('harry'));

h1('Búsqueda por autor: "garcía"');
row($lib->searchBooksByAuthor('garcía'));

h1('Búsqueda por categoría: "fantasía"');
row($lib->searchBooksByCategory('Fant'));

// Préstamos
h1('Préstamo de "Cien años..." para Ana');
$loan = $lib->borrow($b1['id'], $u1['id']);
row($loan);
h1('Stock tras préstamo');
row($lib->listBooks());

h1('Devolución del préstamo');
$back = $lib->returnLoan($loan['id']);
row($back);
h1('Stock tras devolución');
row($lib->listBooks());

// Edición y eliminación
h1('Editar título del libro de HP');
$lib->editBook($b3['id'], 'Harry Potter y la piedra filosofal (Ed. 25 aniversario)');
row($lib->listBooks());

h1('Eliminar "El amor en los tiempos del cólera"');
$lib->deleteBook($b2['id']);
row($lib->listBooks());

echo "\nListo. Ejecución demo finalizada.\n";
