USE employee_management;

CREATE TABLE provider(
firm_id INT,
firm_name VARCHAR(30),
firm_code VARCHAR(20)
	
);
ALTER TABLE provider
ADD PRIMARY KEY(firm_id);

INSERT INTO provider (firm_id, firm_name, firm_code) VALUES
(1, 'Tech Solutions Inc.', 'TS-001'),
(2, 'Global Logistics', 'GL-002'),
(3, 'Creative Designs Co.', 'CD-003'),
(4, 'Alpha Finance Group', 'AFG-004'),
(5, 'MediCare Services', 'MCS-005'),
(6, 'Innovate Labs', 'IL-006'),
(7, 'Eco-Friendly Products', 'EFP-007'),
(8, 'Future Tech Systems', 'FTS-008'),
(9, 'Retail Solutions', 'RS-009'),
(10, 'Health & Wellness', 'HW-010');

CREATE TABLE USER (
  id INT,
  email VARCHAR(20),
  username VARCHAR(20),
  password VARCHAR(20),
  mobile VARCHAR(20),
  ADMIN TINYINT,
  DownloadRights TINYINT,
  DeleteRights TINYINT,
  INACTIVE TINYINT,
  provider_id INT,
  FOREIGN KEY (provider_id) REFERENCES provider(firm_id)
);

INSERT INTO user(id,email,username,PASSWORD,mobile,ADMIN,DownloadRights,DeleteRights,INACTIVE,provider_id)
VALUE 
(1,'Madhav@rtac.in','Madhav','Rtac','1234567890',1,1,1,0,1),
(1,'Susha@rtac.in','Susha','Rtac','1234567890',1,1,1,0,2);

SELECT *FROM user;
SELECT *FROM provider;

SELECT p.firm_code, u.name, u.password 
                        FROM user u
                        JOIN provider p ON u.providerid = p.firm_id
                        WHERE p.firm_code=11 AND u.name =''  AND u.password ='' ;
                        
CREATE TABLE user (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL COLLATE 'utf8mb3_general_ci',
    password VARCHAR(255) NOT NULL COLLATE 'utf8mb3_general_ci',
    admin BIT(1) NOT NULL DEFAULT b'0',
    downloadrights BIT(1) NOT NULL DEFAULT b'0',
    deleterights BIT(1) NOT NULL DEFAULT b'0',
    inactive BIT(1) NOT NULL DEFAULT b'1',
    email VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb3_general_ci',
    mobile VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb3_general_ci',
    providerid INT(11) NOT NULL,
    NAME2 VARCHAR(50) NULL DEFAULT NULL COLLATE 'utf8mb3_general_ci',
    PRIMARY KEY (id) USING BTREE,
    FOREIGN KEY (providerid) REFERENCES provider(firm_id)
);                  

INSERT INTO user (name, password, admin, downloadrights, deleterights, inactive, email, mobile, providerid, NAME2) VALUES
('Admin', '$a', b'1', b'1', b'1', b'0', 'admin@example.com', '1234567890', 1, 'AdminName'); 
INSERT INTO user (name, password, admin, downloadrights, deleterights, inactive, email, mobile, providerid, NAME2) VALUES
('Standard User', '$a', b'0', b'0', b'0', b'0', 'user@example.com', '0987654321', 1, 'StandardName'); 
SELECT *FROM user;  

CREATE TABLE login (
    id INT(11) NOT NULL AUTO_INCREMENT,
    guid BLOB NOT NULL, -- or BINARY(16) for fixed-length GUIDs
    userid INT(11) NOT NULL,
    ip_address VARCHAR(45) NULL DEFAULT NULL,
    login_time DATETIME NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (id) USING BTREE,
    UNIQUE INDEX guid (guid(16)) USING BTREE,
    INDEX userid (userid) USING BTREE,
    CONSTRAINT FK_login_user FOREIGN KEY (userid) REFERENCES user(id) ON UPDATE NO ACTION ON DELETE NO ACTION
);
SELECT *FROM login;

DESCRIBE provider;

SELECT u.id, u.name, u.password, u.email, u.admin, u.downloadrights, u.deleterights, 
                      p.firm_id, p.firm_code, p.firm_name
                      FROM user u
                      JOIN provider p ON u.providerid = p.firm_id
                      WHERE p.firm_code = 11 AND u.name ='Admin';
                      
INSERT INTO user (name, password, admin, downloadrights, deleterights, inactive, email, mobile, providerid, NAME2) VALUES
('sushant', '$sushant09', b'0', b'1', b'1', b'1', 'sush123@.com', '9878654345', 1, 'sush'),
('rishabh', '$rishabh12', b'0', b'1', b'1', b'1', 'rishabh456@.com', '9876543234', 1, 'rish');

INSERT INTO user (name, password, admin, downloadrights, deleterights, inactive, email, mobile, providerid, NAME2) VALUES
('Vivek', 'vivek098', b'1', b'1', b'1', b'0', 'vivek@.com', '9878604345', 1, 'vivya'),
('Yuvraj', 'yuvraj090', b'0', b'1', b'1', b'1', 'yuvi@.com', '9878614345', 1, 'yuvi');

