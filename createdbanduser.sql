/* mysql -u root -p */

CREATE DATABASE proven DEFAULT CHARACTER SET utf8 DEFAULT COLLATE utf8_general_ci;

/* ALTER DATABASE proven DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci; */

/* windows */
CREATE USER 'provenusr'@'localhost' IDENTIFIED BY 'Provenpass1.';
GRANT ALL PRIVILEGES ON proven.* TO 'provenusr'@'localhost';

/* linux */
CREATE USER 'provenusr' IDENTIFIED BY 'Provenpass1.';
GRANT ALL PRIVILEGES ON proven.* TO 'provenusr';
