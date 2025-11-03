CREATE DATABASE IF NOT EXISTS user_trans;
USE user_trans
/* User Table */
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fullname VARCHAR(255),
    username VARCHAR(255) UNIQUE NOT NULL,
    balance DECIMAL(10, 2) DEFAULT 0
);

/* Trabsactions Table */
CREATE TABLE IF NOT EXISTS transactions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sender INT,
    recipient INT,
    amount DECIMAL(10, 2),
    FOREIGN KEY (sender) REFERENCES users(id),
    FOREIGN KEY (recipient) REFERENCES users(id)
);

/*Insert default records to the database tables*/
INSERT INTO users (id, fullname, username, balance)
    VALUES (1, 'Thomas Path', 'thomas24', 10000.00), 
        (2, 'Emerson Loyal', 'loyal65', 50000.00), 
        (3, 'Dev Hack', 'hack39', 1000000.00);

INSERT INTO transactions (id, sender, recipient, amount)
    VALUES (1, 2, 1, 5000.00), 
        (2, 3, 1, 6000.00), 
        (3, 3, 2, 55000.00),
        (4, 1, 3, 1000.00),
        (5, 3, 3, 1065000.00);