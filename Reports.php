<?php
require 'db.php';
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
class Reports {

    public static function totalValue($conn) {
        return mysqli_query($conn, "
            SELECT SUM(original_price) AS total_value
            FROM book
        ");
    }

    public static function booksByAuthor($conn, $author_id) {
        $author_id = intval($author_id);
        return mysqli_query($conn, "
            SELECT b.title, b.category, b.book_type
            FROM bookauthor ba
            JOIN book b ON ba.book_id = b.book_id
            WHERE ba.author_id = $author_id
        ");
    }

    public static function borrowerHistory($conn, $borrower_id) {
        $borrower_id = intval($borrower_id);
        return mysqli_query($conn, "
            SELECT 'Loan' AS type, b.title, l.loan_date AS date
            FROM loan l
            JOIN book b ON l.book_id = b.book_id
            WHERE l.borrower_id = $borrower_id

            UNION

            SELECT 'Sale', b.title, s.sale_date
            FROM sale s
            JOIN book b ON s.book_id = b.book_id
            WHERE s.borrower_id = $borrower_id

            ORDER BY date
        ");
    }

    public static function currentLoans($conn) {
        return mysqli_query($conn, "
            SELECT l.loan_id, b.title, br.first_name, br.last_name, l.due_date
            FROM loan l
            JOIN book b ON l.book_id = b.book_id
            JOIN borrower br ON l.borrower_id = br.borrower_id
            WHERE l.return_date IS NULL
        ");
    }

    public static function booksByCountry($conn, $country) {
        $countryEsc = mysqli_real_escape_string($conn, $country);
        return mysqli_query($conn, "
            SELECT b.title, p.name AS publisher, p.country
            FROM book b
            JOIN publisher p ON b.publisher_id = p.publisher_id
            WHERE p.country = '$countryEsc'
        ");
    }

    public static function neverBorrowed($conn) {
        return mysqli_query($conn, "
            SELECT br.borrower_id, br.first_name, br.last_name
            FROM borrower br
            WHERE br.borrower_id NOT IN (SELECT DISTINCT borrower_id FROM loan)
              AND br.borrower_id NOT IN (SELECT DISTINCT borrower_id FROM sale)
        ");
    }

    public static function multipleAuthors($conn) {
        return mysqli_query($conn, "
            SELECT b.title, COUNT(ba.author_id) AS authors_count
            FROM bookauthor ba
            JOIN book b ON ba.book_id = b.book_id
            GROUP BY ba.book_id, b.title
            HAVING COUNT(ba.author_id) > 1
        ");
    }

    public static function soldBooks($conn) {
        return mysqli_query($conn, "
            SELECT b.title, s.sale_price, s.sale_date
            FROM sale s
            JOIN book b ON s.book_id = b.book_id
        ");
    }

    public static function availableBooks($conn) {
        return mysqli_query($conn, "
            SELECT title, category, book_type
            FROM book
            WHERE available = 1
        ");
    }

    public static function loanHistory($conn, $borrower_id) {
        $borrower_id = intval($borrower_id);
        return mysqli_query($conn, "
            SELECT b.title, l.loan_date, l.due_date, l.return_date
            FROM loan l
            JOIN book b ON l.book_id = b.book_id
            WHERE l.borrower_id = $borrower_id
            ORDER BY l.loan_date
        ");
    }

    public static function booksPerCategory($conn) {
        return mysqli_query($conn, "
            SELECT category, COUNT(*) AS total_books
            FROM book
            GROUP BY category
        ");
    }
}
?>
