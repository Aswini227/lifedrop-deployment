CREATE TABLE donors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  email VARCHAR(100),
  phone VARCHAR(20),
  blood_group VARCHAR(5),
  age INT,
  gender VARCHAR(10),
  address TEXT,
  city VARCHAR(50),
  state VARCHAR(50),
  pincode VARCHAR(10),
  role VARCHAR(10),
  password VARCHAR(100)
);
