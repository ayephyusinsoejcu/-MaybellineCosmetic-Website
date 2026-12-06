-- Schema inferred from the application's SQL queries.
-- Adjust column types as needed for your setup.
CREATE DATABASE IF NOT EXISTS maybellinenw_db CHARACTER SET utf8mb4;
USE maybellinenw_db;

CREATE TABLE product_tb (
  PID      INT AUTO_INCREMENT PRIMARY KEY,
  PName    VARCHAR(100) NOT NULL,
  Category VARCHAR(50),
  Instock  INT DEFAULT 0,
  Price    DECIMAL(10,2) NOT NULL,
  Image    VARCHAR(255)
);

CREATE TABLE customer_tb (
  CID      INT AUTO_INCREMENT PRIMARY KEY,
  CName    VARCHAR(100) NOT NULL,
  Address  VARCHAR(255),
  Email    VARCHAR(100),
  Phone    VARCHAR(30),
  Password VARCHAR(255)
);

CREATE TABLE order_tb (
  OID        INT AUTO_INCREMENT PRIMARY KEY,
  Order_date DATETIME DEFAULT CURRENT_TIMESTAMP,
  CID        INT,
  Remark     VARCHAR(255),
  FOREIGN KEY (CID) REFERENCES customer_tb(CID)
);

-- Column order matches: INSERT INTO order_detail_tb VALUES (?,?,?,?)
-- Verify against insertorders.php / checkout.php if you change it.
CREATE TABLE order_detail_tb (
  OID      INT,
  PID      INT,
  Quantity INT,
  Amount   DECIMAL(10,2),
  FOREIGN KEY (OID) REFERENCES order_tb(OID),
  FOREIGN KEY (PID) REFERENCES product_tb(PID)
);
