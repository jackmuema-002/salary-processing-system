CREATE DATABASE salary_database;
USE salary_database;

CREATE TABLE employees (
employee_id INT AUTO_INCREMENT PRIMARY KEY,
full_name VARCHAR(100) NOT NULL,
phone VARCHAR(20),
email VARCHAR(100),
job_position VARCHAR(50),
date_joined DATE,
status VARCHAR(20) DEFAULT 'Active' );

CREATE TABLE services (
service_id INT AUTO_INCREMENT PRIMARY KEY,
service_name VARCHAR(100) NOT NULL,
service_price DECIMAL(10,2) NOT NULL );

CREATE TABLE daily_washes (
wash_id INT AUTO_INCREMENT PRIMARY KEY,
employee_id int not null,
service_id int not null,
wash_date date not null,
quantity int default 1,
total_amount decimal (10,2) not null,

FOREIGN KEY (employee_id)
References employees(employee_id),

FOREIGN KEY (service_id)
References services(service_id) );

CREATE TABLE commissions (
commission_id INT AUTO_INCREMENT PRIMARY KEY,
employee_id int not null,
commission_date date not null,
commission_amount decimal (10,2) not null,

FOREIGN KEY (employee_id) References employees(employee_id) );

CREATE TABLE salary_payments (
payment_id INT AUTO_INCREMENT PRIMARY KEY,
employee_id int not null,
payment_date date not null,
total_commission decimal (10,2)not null,
deductions decimal (10,2) default 0,
final_pay decimal (10,2) not null,
payment_status ENUM('Pending' ,'Paid')
default 'Pending',

FOREIGN KEY (employee_id) REFERENCES employees(employee_id) );

SHOW TABLES;
