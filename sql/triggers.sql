DELIMITER $$

-- Checks the availability of a book before a borrow record is inserted. 
-- If the book quantity is zero or less, it stops the borrowing process and shows an error message saying “Book not available.”
-- t prevents borrowing a book when no copies are available in stock.
CREATE TRIGGER check_quantity
BEFORE INSERT ON borrow
FOR EACH ROW
BEGIN
    DECLARE qty INT;
    SELECT quantity INTO qty FROM books WHERE book_id=NEW.book_id;

    IF qty <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT='Book not available';
    END IF;
END $$

