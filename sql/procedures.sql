DELIMITER $$

-- Used to add a new book into the library system by saving its title, author, category, and quantity in the database.
CREATE PROCEDURE AddBook(
    IN t VARCHAR(200),
    IN a VARCHAR(100),
    IN c VARCHAR(100),
    IN q INT
)
BEGIN
    INSERT INTO books(title,author,category,quantity)
    VALUES(t,a,c,q);
END $$



-- Used when a member borrows a book; it records the borrowing details and decreases the available quantity of the book.
CREATE PROCEDURE BorrowBook(
    IN m INT,
    IN b INT
)
BEGIN
    INSERT INTO borrow(member_id,book_id,borrow_date,status)
    VALUES(m,b,CURDATE(),'Borrowed');

    UPDATE books SET quantity = quantity - 1 WHERE book_id=b;
END $$



-- Used when a member returns a book; it updates the status to returned, records the return date, and increases the book quantity back.
CREATE PROCEDURE ReturnBook(IN id INT)
BEGIN
    UPDATE borrow SET status='Returned', return_date=CURDATE()
    WHERE borrow_id=id;

    UPDATE books 
    SET quantity = quantity + 1
    WHERE book_id=(SELECT book_id FROM borrow WHERE borrow_id=id);
END $$

DELIMITER ;