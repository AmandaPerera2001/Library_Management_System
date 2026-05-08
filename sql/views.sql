-- Shows a combined list of borrowed books with details(book title, member name, borrow date, status) by joining the borrow, books, and members tables.
-- It displays who borrowed which book and its status in a readable format.
CREATE VIEW borrowed_books AS
SELECT b.title, m.name, br.borrow_date, br.status
FROM borrow br
JOIN books b ON br.book_id=b.book_id
JOIN members m ON br.member_id=m.member_id;



-- Provides a summary of books by category and shows how many books are available in each category using grouping.
-- It shows the total number of books in each category.
CREATE VIEW book_summary AS
SELECT category, COUNT(*) total FROM books GROUP BY category;