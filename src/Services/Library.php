<?php
namespace Services;

use Entities\{Book, Author, Category, User, Loan};
use Repositories\{BookRepository, AuthorRepository, CategoryRepository, UserRepository, LoanRepository};

class Library {
    public function __construct(
        private BookRepository $books,
        private AuthorRepository $authors,
        private CategoryRepository $categories,
        private UserRepository $users,
        private LoanRepository $loans
    ) {}

    // Utilidades
    private function uid(): string { return bin2hex(random_bytes(6)); }

    // ====== Autores / Categorías / Usuarios ======
    public function addAuthor(string $name): array {
        $a = new Author($this->uid(), $name);
        return $this->authors->add($a->toArray());
    }
    public function addCategory(string $name): array {
        $c = new Category($this->uid(), $name);
        return $this->categories->add($c->toArray());
    }
    public function addUser(string $name): array {
        $u = new User($this->uid(), $name);
        return $this->users->add($u->toArray());
    }

    // ====== Libros ======
    public function addBook(string $title, array $authorIds, string $categoryId, int $totalCopies=1): array {
        $b = new Book($this->uid(), $title, $authorIds, $categoryId, $totalCopies);
        return $this->books->add($b->toArray());
    }
    public function editBook(string $id, ?string $title=null, ?array $authorIds=null, ?string $categoryId=null): ?array {
        $current = $this->books->getById($id);
        if (!$current) return null;
        if ($title !== null) $current['title'] = $title;
        if ($authorIds !== null) $current['authorIds'] = $authorIds;
        if ($categoryId !== null) $current['categoryId'] = $categoryId;
        return $this->books->update($id, $current);
    }
    public function deleteBook(string $id): bool {
        return $this->books->delete($id);
    }

    // ====== Búsqueda de libros ======
    public function searchBooksByTitle(string $q): array {
        $q = mb_strtolower($q);
        return $this->books->search(fn($b) => str_contains(mb_strtolower($b['title']), $q));
    }
    public function searchBooksByAuthor(string $authorName): array {
        $authorName = mb_strtolower($authorName);
        $authorIds = array_map(fn($a)=>$a['id'],
            $this->authors->search(fn($a)=>str_contains(mb_strtolower($a['name']), $authorName))
        );
        return $this->books->search(fn($b)=>count(array_intersect($b['authorIds'], $authorIds))>0);
    }
    public function searchBooksByCategory(string $categoryName): array {
        $categoryName = mb_strtolower($categoryName);
        $cat = $this->categories->search(fn($c)=>str_contains(mb_strtolower($c['name']), $categoryName));
        $catIds = array_map(fn($c)=>$c['id'], $cat);
        return $this->books->search(fn($b)=>in_array($b['categoryId'], $catIds, true));
    }

    // ====== Préstamos ======
    public function borrow(string $bookId, string $userId): ?array {
        $bArr = $this->books->getById($bookId);
        $uArr = $this->users->getById($userId);
        if (!$bArr || !$uArr) return null;

        $book = Book::fromArray($bArr);
        if (!$book->borrowOne()) return null; // no disponible

        // persistir stock actualizado
        $this->books->update($bookId, $book->toArray());

        $loan = new Loan(
            id: $this->uid(),
            bookId: $bookId,
            userId: $userId,
            dateOut: date('Y-m-d'),
            dateDue: date('Y-m-d', strtotime('+14 days'))
        );
        return $this->loans->add($loan->toArray());
    }

    public function returnLoan(string $loanId): ?array {
        $ln = $this->loans->getById($loanId);
        if (!$ln || $ln['returnedAt']) return null;
        $ln['returnedAt'] = date('Y-m-d');
        $this->loans->update($loanId, $ln);

        // devolver al stock
        $bArr = $this->books->getById($ln['bookId']);
        if ($bArr) {
            $book = Book::fromArray($bArr);
            $book->returnOne();
            $this->books->update($book->getId(), $book->toArray());
        }
        return $ln;
    }

    // Helpers para mostrar
    public function listBooks(): array { return $this->books->all(); }
    public function listAuthors(): array { return $this->authors->all(); }
    public function listCategories(): array { return $this->categories->all(); }
    public function listUsers(): array { return $this->users->all(); }
    public function listLoans(): array { return $this->loans->all(); }
}
