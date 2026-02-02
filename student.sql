-- Create unified user table
CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    firstname VARCHAR(50),
    lastname VARCHAR(50),
    mail VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    gender VARCHAR(20),
    countryid INT,
    cityid INT
);

-- Default Accounts
INSERT INTO user (username, firstname, lastname, mail, password, role) 
VALUES 
('system_admin', 'System', 'Admin', 'admin@sams.com', '$2y$10$AARRAa4l81sK5zCsArk6suqELTBQ9sElqv4jhFtAoFCvzTl6wsEjG', 'admin'),
('teacher_demo', 'Demo', 'Teacher', 'teacher@sams.com', '$2y$10$AARRAa4l81sK5zCsArk6suqELTBQ9sElqv4jhFtAoFCvzTl6wsEjG', 'teacher'),
('student_demo', 'Demo', 'Student', 'student@sams.com', '$2y$10$AARRAa4l81sK5zCsArk6suqELTBQ9sElqv4jhFtAoFCvzTl6wsEjG', 'student')
ON DUPLICATE KEY UPDATE username=VALUES(username), password=VALUES(password);

-- Create Student table
CREATE TABLE IF NOT EXISTS student (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    register_no VARCHAR(10) NOT NULL,
    roll_no VARCHAR(7) NOT NULL,
    year VARCHAR(5) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    father VARCHAR(100) NOT NULL,
    mother VARCHAR(100) NOT NULL,
    aadhar VARCHAR(12) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    dist VARCHAR(50) NOT NULL,
    pincode VARCHAR(6) NOT NULL,
    file VARCHAR(255) NOT NULL,
    image VARCHAR(255) NOT NULL,
    uploaded DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Batch insert 75 students (15 for each year I, II, III, IV, V)
INSERT INTO student (first_name, last_name, register_no, roll_no, year, email, phone, address, father, mother, aadhar, dob, gender, dist, pincode, file, image, uploaded) VALUES
-- Year I (15 Students)
('Aarav', 'Sharma', 'REG101', 'RL101', 'I', 'aarav1@sams.com', '9876543101', 'Delhi', 'Father A', 'Mother A', '100000000001', '2005-01-01', 'Male', 'Delhi', '110001', 'doc.pdf', 'img.png', NOW()),
('Ishani', 'Verma', 'REG102', 'RL102', 'I', 'ishani1@sams.com', '9876543102', 'Mumbai', 'Father B', 'Mother B', '100000000002', '2005-02-01', 'Female', 'Mumbai', '400001', 'doc.pdf', 'img.png', NOW()),
('Vihaan', 'Gupta', 'REG103', 'RL103', 'I', 'vihaan1@sams.com', '9876543103', 'Bangalore', 'Father C', 'Mother C', '100000000003', '2005-03-01', 'Male', 'Bangalore', '560001', 'doc.pdf', 'img.png', NOW()),
('Ananya', 'Patel', 'REG104', 'RL104', 'I', 'ananya1@sams.com', '9876543104', 'Ahmedabad', 'Father D', 'Mother D', '100000000004', '2005-04-01', 'Female', 'Ahmedabad', '380001', 'doc.pdf', 'img.png', NOW()),
('Kabir', 'Singh', 'REG105', 'RL105', 'I', 'kabir1@sams.com', '9876543105', 'Chandigarh', 'Father E', 'Mother E', '100000000005', '2005-05-01', 'Male', 'Chandigarh', '160001', 'doc.pdf', 'img.png', NOW()),
('Saanvi', 'Reddy', 'REG106', 'RL106', 'I', 'saanvi1@sams.com', '9876543106', 'Hyderabad', 'Father F', 'Mother F', '100000000006', '2005-06-01', 'Female', 'Hyderabad', '500001', 'doc.pdf', 'img.png', NOW()),
('Arjun', 'Iyer', 'REG107', 'RL107', 'I', 'arjun1@sams.com', '9876543107', 'Chennai', 'Father G', 'Mother G', '100000000007', '2005-07-01', 'Male', 'Chennai', '600001', 'doc.pdf', 'img.png', NOW()),
('Myra', 'Kapoor', 'REG108', 'RL108', 'I', 'myra1@sams.com', '9876543108', 'Gurgaon', 'Father H', 'Mother H', '100000000008', '2005-08-01', 'Female', 'Gurgaon', '122001', 'doc.pdf', 'img.png', NOW()),
('Reyansh', 'Malhotra', 'REG109', 'RL109', 'I', 'reyansh1@sams.com', '9876543109', 'Pune', 'Father I', 'Mother I', '100000000009', '2005-09-01', 'Male', 'Pune', '411001', 'doc.pdf', 'img.png', NOW()),
('Zoya', 'Khan', 'REG110', 'RL110', 'I', 'zoya1@sams.com', '9876543110', 'Lucknow', 'Father J', 'Mother J', '100000000010', '2005-10-01', 'Female', 'Lucknow', '226001', 'doc.pdf', 'img.png', NOW()),
('Advait', 'Joshi', 'REG111', 'RL111', 'I', 'advait1@sams.com', '9876543111', 'Jaipur', 'Father K', 'Mother K', '100000000011', '2005-11-01', 'Male', 'Jaipur', '302001', 'doc.pdf', 'img.png', NOW()),
('Kyra', 'Mehta', 'REG112', 'RL112', 'I', 'kyra1@sams.com', '9876543112', 'Surat', 'Father L', 'Mother L', '100000000012', '2005-12-01', 'Female', 'Surat', '395001', 'doc.pdf', 'img.png', NOW()),
('Dhruv', 'Nair', 'REG113', 'RL113', 'I', 'dhruv1@sams.com', '9876543113', 'Kochi', 'Father M', 'Mother M', '100000000013', '2006-01-01', 'Male', 'Kochi', '682001', 'doc.pdf', 'img.png', NOW()),
('Diya', 'Das', 'REG114', 'RL114', 'I', 'diya1@sams.com', '9876543114', 'Kolkata', 'Father N', 'Mother N', '100000000014', '2006-02-01', 'Female', 'Kolkata', '700001', 'doc.pdf', 'img.png', NOW()),
('Atharv', 'Bose', 'REG115', 'RL115', 'I', 'atharv1@sams.com', '9876543115', 'Patna', 'Father O', 'Mother O', '100000000015', '2006-03-01', 'Male', 'Patna', '800001', 'doc.pdf', 'img.png', NOW()),

-- Year II (15 Students)
('Aryan', 'Kulkarni', 'REG201', 'RL201', 'II', 'aryan2@sams.com', '9876543201', 'Pune', 'Father P', 'Mother P', '200000000001', '2004-01-01', 'Male', 'Pune', '411002', 'doc.pdf', 'img.png', NOW()),
('Isha', 'Desai', 'REG202', 'RL202', 'II', 'isha2@sams.com', '9876543202', 'Surat', 'Father Q', 'Mother Q', '200000000002', '2004-02-01', 'Female', 'Surat', '395002', 'doc.pdf', 'img.png', NOW()),
('Vedant', 'Rao', 'REG203', 'RL203', 'II', 'vedant2@sams.com', '9876543203', 'Bangalore', 'Father R', 'Mother R', '200000000003', '2004-03-01', 'Male', 'Bangalore', '560002', 'doc.pdf', 'img.png', NOW()),
('Avni', 'Goyal', 'REG204', 'RL204', 'II', 'avni2@sams.com', '9876543204', 'Delhi', 'Father S', 'Mother S', '200000000004', '2004-04-01', 'Female', 'Delhi', '110002', 'doc.pdf', 'img.png', NOW()),
('Karan', 'Chawla', 'REG205', 'RL205', 'II', 'karan2@sams.com', '9876543205', 'Amritsar', 'Father T', 'Mother T', '200000000005', '2004-05-01', 'Male', 'Amritsar', '143001', 'doc.pdf', 'img.png', NOW()),
('Shreya', 'Banerjee', 'REG206', 'RL206', 'II', 'shreya2@sams.com', '9876543206', 'Kolkata', 'Father U', 'Mother U', '200000000006', '2004-06-01', 'Female', 'Kolkata', '700002', 'doc.pdf', 'img.png', NOW()),
('Rohan', 'Swamy', 'REG207', 'RL207', 'II', 'rohan2@sams.com', '9876543207', 'Mysore', 'Father V', 'Mother V', '200000000007', '2004-07-01', 'Male', 'Mysore', '570001', 'doc.pdf', 'img.png', NOW()),
('Megha', 'Bhatt', 'REG208', 'RL208', 'II', 'megha2@sams.com', '9876543208', 'Ahmedabad', 'Father W', 'Mother W', '200000000008', '2004-08-01', 'Female', 'Ahmedabad', '380002', 'doc.pdf', 'img.png', NOW()),
('Samvit', ' Hegde', 'REG209', 'RL209', 'II', 'samvit2@sams.com', '9876543209', 'Hubli', 'Father X', 'Mother X', '200000000009', '2004-09-01', 'Male', 'Hubli', '580001', 'doc.pdf', 'img.png', NOW()),
('Tanya', 'Sarin', 'REG210', 'RL210', 'II', 'tanya2@sams.com', '9876543210', 'Noida', 'Father Y', 'Mother Y', '200000000010', '2004-10-01', 'Female', 'Noida', '201301', 'doc.pdf', 'img.png', NOW()),
('Utkarsh', 'Mishra', 'REG211', 'RL211', 'II', 'utkarsh2@sams.com', '9876543211', 'Kanpur', 'Father Z', 'Mother Z', '200000000011', '2004-11-01', 'Male', 'Kanpur', '208001', 'doc.pdf', 'img.png', NOW()),
('Pooja', 'Aggarwal', 'REG212', 'RL212', 'II', 'pooja2@sams.com', '9876543212', 'Ludhiana', 'Father AA', 'Mother AA', '200000000012', '2004-12-01', 'Female', 'Ludhiana', '141001', 'doc.pdf', 'img.png', NOW()),
('Nakul', 'Soni', 'REG213', 'RL213', 'II', 'nakul2@sams.com', '9876543213', 'Nashik', 'Father AB', 'Mother AB', '200000000013', '2005-01-01', 'Male', 'Nashik', '422001', 'doc.pdf', 'img.png', NOW()),
('Riya', 'Tiwari', 'REG214', 'RL214', 'II', 'riya2@sams.com', '9876543214', 'Bhopal', 'Father AC', 'Mother AC', '200000000014', '2005-02-01', 'Female', 'Bhopal', '462001', 'doc.pdf', 'img.png', NOW()),
('Soham', 'Parikh', 'REG215', 'RL215', 'II', 'soham2@sams.com', '9876543215', 'Vadodara', 'Father AD', 'Mother AD', '200000000015', '2005-03-01', 'Male', 'Vadodara', '390001', 'doc.pdf', 'img.png', NOW()),

-- Year III (15 Students)
('Vivaan', 'Pande', 'REG301', 'RL301', 'III', 'vivaan3@sams.com', '9876543301', 'Indore', 'Father AE', 'Mother AE', '300000000001', '2003-01-01', 'Male', 'Indore', '452001', 'doc.pdf', 'img.png', NOW()),
('Navya', 'Sahay', 'REG302', 'RL302', 'III', 'navya3@sams.com', '9876543302', 'Gwalior', 'Father AF', 'Mother AF', '300000000002', '2003-02-01', 'Female', 'Gwalior', '474001', 'doc.pdf', 'img.png', NOW()),
('Kabir', 'Merchant', 'REG303', 'RL303', 'III', 'kabir3@sams.com', '9876543303', 'Mumbai', 'Father AG', 'Mother AG', '300000000003', '2003-03-01', 'Male', 'Mumbai', '400003', 'doc.pdf', 'img.png', NOW()),
('Aavya', 'Rana', 'REG304', 'RL304', 'III', 'aavya3@sams.com', '9876543304', 'Shimla', 'Father AH', 'Mother AH', '300000000004', '2003-04-01', 'Female', 'Shimla', '171001', 'doc.pdf', 'img.png', NOW()),
('Rishi', 'Kadam', 'REG305', 'RL305', 'III', 'rishi3@sams.com', '9876543305', 'Pune', 'Father AI', 'Mother AI', '300000000005', '2003-05-01', 'Male', 'Pune', '411003', 'doc.pdf', 'img.png', NOW()),
('Aditi', 'Prasad', 'REG306', 'RL306', 'III', 'aditi3@sams.com', '9876543306', 'Ranchi', 'Father AJ', 'Mother AJ', '300000000006', '2003-06-01', 'Female', 'Ranchi', '834001', 'doc.pdf', 'img.png', NOW()),
('Manan', 'Srivastava', 'REG307', 'RL307', 'III', 'manan3@sams.com', '9876543307', 'Allahabad', 'Father AK', 'Mother AK', '300000000007', '2003-07-01', 'Male', 'Allahabad', '211001', 'doc.pdf', 'img.png', NOW()),
('Kavya', 'Jha', 'REG308', 'RL308', 'III', 'kavya3@sams.com', '9876543308', 'Patna', 'Father AL', 'Mother AL', '300000000008', '2003-08-01', 'Female', 'Patna', '800002', 'doc.pdf', 'img.png', NOW()),
('Yash', 'Dube', 'REG309', 'RL309', 'III', 'yash3@sams.com', '9876543309', 'Varanasi', 'Father AM', 'Mother AM', '300000000009', '2003-09-01', 'Male', 'Varanasi', '221001', 'doc.pdf', 'img.png', NOW()),
('Tara', 'Gill', 'REG310', 'RL310', 'III', 'tara3@sams.com', '9876543310', 'Jalandhar', 'Father AN', 'Mother AN', '300000000010', '2003-10-01', 'Female', 'Jalandhar', '144001', 'doc.pdf', 'img.png', NOW()),
('Ayaan', 'Grover', 'REG311', 'RL311', 'III', 'ayaan3@sams.com', '9876543311', 'Rohtak', 'Father AO', 'Mother AO', '300000000011', '2003-11-01', 'Male', 'Rohtak', '124001', 'doc.pdf', 'img.png', NOW()),
('Sara', 'Dubey', 'REG312', 'RL312', 'III', 'sara3@sams.com', '9876543312', 'Jabalpur', 'Father AP', 'Mother AP', '300000000012', '2003-12-01', 'Female', 'Jabalpur', '482001', 'doc.pdf', 'img.png', NOW()),
('Ranvir', 'Oza', 'REG313', 'RL313', 'III', 'ranvir3@sams.com', '9876543313', 'Rajkot', 'Father AQ', 'Mother AQ', '300000000013', '2004-01-01', 'Male', 'Rajkot', '360001', 'doc.pdf', 'img.png', NOW()),
('Meher', 'Bahl', 'REG314', 'RL314', 'III', 'meher3@sams.com', '9876543314', 'Dehradun', 'Father AR', 'Mother AR', '300000000014', '2004-02-01', 'Female', 'Dehradun', '248001', 'doc.pdf', 'img.png', NOW()),
('Jai', 'Meher', 'REG315', 'RL315', 'III', 'jai3@sams.com', '9876543315', ' रायपुर', 'Father AS', 'Mother AS', '300000000015', '2004-03-01', 'Male', 'Raipur', '492001', 'doc.pdf', 'img.png', NOW()),

-- Year IV (15 Students)
('Reyan', 'Pandey', 'REG401', 'RL401', 'IV', 'reyan4@sams.com', '9876543401', 'Indore', 'Father AT', 'Mother AT', '400000000001', '2002-01-01', 'Male', 'Indore', '452002', 'doc.pdf', 'img.png', NOW()),
('Zoya', 'Kapoor', 'REG402', 'RL402', 'IV', 'zoya4@sams.com', '9876543402', 'Mumbai', 'Father AU', 'Mother AU', '400000000002', '2002-02-01', 'Female', 'Mumbai', '400004', 'doc.pdf', 'img.png', NOW()),
('Aayush', 'Saxena', 'REG403', 'RL403', 'IV', 'aayush4@sams.com', '9876543403', 'Lucknow', 'Father AV', 'Mother AV', '400000000003', '2002-03-01', 'Male', 'Lucknow', '226002', 'doc.pdf', 'img.png', NOW()),
('Anvi', 'Khanna', 'REG404', 'RL404', 'IV', 'anvi4@sams.com', '9876543404', 'Delhi', 'Father AW', 'Mother AW', '400000000004', '2002-04-01', 'Female', 'Delhi', '110004', 'doc.pdf', 'img.png', NOW()),
('Shaurya', 'Malik', 'REG405', 'RL405', 'IV', 'shaurya4@sams.com', '9876543405', 'Meerut', 'Father AX', 'Mother AX', '400000000005', '2002-05-01', 'Male', 'Meerut', '250001', 'doc.pdf', 'img.png', NOW()),
('Kiara', 'Advani', 'REG406', 'RL406', 'IV', 'kiara4@sams.com', '9876543406', 'Pune', 'Father AY', 'Mother AY', '400000000006', '2002-06-01', 'Female', 'Pune', '411006', 'doc.pdf', 'img.png', NOW()),
('Rishi', 'Vora', 'REG407', 'RL407', 'IV', 'rishi4@sams.com', '9876543407', 'Surat', 'Father AZ', 'Mother AZ', '400000000007', '2002-07-01', 'Male', 'Surat', '395007', 'doc.pdf', 'img.png', NOW()),
('Shanaya', 'Irani', 'REG408', 'RL408', 'IV', 'shanaya4@sams.com', '9876543408', 'Nagpur', 'Father BA', 'Mother BA', '400000000008', '2002-08-01', 'Female', 'Nagpur', '440001', 'doc.pdf', 'img.png', NOW()),
('Aadil', 'Suri', 'REG409', 'RL409', 'IV', 'aadil4@sams.com', '9876543409', 'Agra', 'Father BB', 'Mother BB', '400000000009', '2002-09-01', 'Male', 'Agra', '282001', 'doc.pdf', 'img.png', NOW()),
('Inaya', 'Taneja', 'REG410', 'RL410', 'IV', 'inaya4@sams.com', '9876543410', 'Coimbatore', 'Father BC', 'Mother BC', '400000000010', '2002-10-01', 'Female', 'Coimbatore', '641001', 'doc.pdf', 'img.png', NOW()),
('Yuvraj', 'Goel', 'REG411', 'RL411', 'IV', 'yuvraj4@sams.com', '9876543411', 'Gurgaon', 'Father BD', 'Mother BD', '400000000011', '2002-11-01', 'Male', 'Gurgaon', '122002', 'doc.pdf', 'img.png', NOW()),
('Gia', 'Oberoi', 'REG412', 'RL412', 'IV', 'gia4@sams.com', '9876543412', 'Chennai', 'Father BE', 'Mother BE', '400000000012', '2002-12-01', 'Female', 'Chennai', '600002', 'doc.pdf', 'img.png', NOW()),
('Darsh', 'Thakkar', 'REG413', 'RL413', 'IV', 'darsh4@sams.com', '9876543413', 'Jamnagar', 'Father BF', 'Mother BF', '400000000013', '2003-01-01', 'Male', 'Jamnagar', '361001', 'doc.pdf', 'img.png', NOW()),
('Pari', 'Gomes', 'REG414', 'RL414', 'IV', 'pari4@sams.com', '9876543414', 'Panaji', 'Father BG', 'Mother BG', '400000000014', '2003-02-01', 'Female', 'Panaji', '403001', 'doc.pdf', 'img.png', NOW()),
('Kabir', 'Dosanjh', 'REG415', 'RL415', 'IV', 'kabir4@sams.com', '9876543415', 'Chandigarh', 'Father BH', 'Mother BH', '400000000015', '2003-03-01', 'Male', 'Chandigarh', '160004', 'doc.pdf', 'img.png', NOW()),

-- Year V (15 Students)
('Vivaan', 'Luthra', 'REG501', 'RL501', 'V', 'vivaan5@sams.com', '9876543501', 'Mysore', 'Father BI', 'Mother BI', '500000000001', '2001-01-01', 'Male', 'Mysore', '570002', 'doc.pdf', 'img.png', NOW()),
('Avya', 'Bansal', 'REG502', 'RL502', 'V', 'avya5@sams.com', '9876543502', 'Ambala', 'Father BJ', 'Mother BJ', '500000000002', '2001-02-01', 'Female', 'Ambala', '133001', 'doc.pdf', 'img.png', NOW()),
('Arnav', 'Rastogi', 'REG503', 'RL503', 'V', 'arnav5@sams.com', '9876543503', 'Bareilly', 'Father BK', 'Mother BK', '500000000003', '2001-03-01', 'Male', 'Bareilly', '243001', 'doc.pdf', 'img.png', NOW()),
('Sia', 'Bhasin', 'REG504', 'RL504', 'V', 'sia5@sams.com', '9876543504', 'Delhi', 'Father BL', 'Mother BL', '500000000004', '2001-04-01', 'Female', 'Delhi', '110005', 'doc.pdf', 'img.png', NOW()),
('Ishaan', 'Malhotra', 'REG505', 'RL505', 'V', 'ishaan5@sams.com', '9876543505', 'Ghaziabad', 'Father BM', 'Mother BM', '500000000005', '2001-05-01', 'Male', 'Ghaziabad', '201001', 'doc.pdf', 'img.png', NOW()),
('Dia', 'Sood', 'REG506', 'RL506', 'V', 'dia5@sams.com', '9876543506', 'Shimla', 'Father BN', 'Mother BN', '500000000006', '2001-06-01', 'Female', 'Shimla', '171002', 'doc.pdf', 'img.png', NOW()),
('Kushal', 'Taneja', 'REG507', 'RL507', 'V', 'kushal5@sams.com', '9876543507', 'Indore', 'Father BO', 'Mother BO', '500000000007', '2001-07-01', 'Male', 'Indore', '452003', 'doc.pdf', 'img.png', NOW()),
('Anaya', 'Grover', 'REG508', 'RL508', 'V', 'anaya5@sams.com', '9876543508', 'Ajmer', 'Father BP', 'Mother BP', '500000000008', '2001-08-01', 'Female', 'Ajmer', '305001', 'doc.pdf', 'img.png', NOW()),
('Ziyan', 'Khan', 'REG509', 'RL509', 'V', 'ziyan5@sams.com', '9876543509', 'Mangalore', 'Father BQ', 'Mother BQ', '500000000009', '2001-09-01', 'Male', 'Mangalore', '575001', 'doc.pdf', 'img.png', NOW()),
('Riya', 'Patil', 'REG510', 'RL510', 'V', 'riya5@sams.com', '9876543510', 'Solapur', 'Father BR', 'Mother BR', '500000000010', '2001-10-01', 'Female', 'Solapur', '413001', 'doc.pdf', 'img.png', NOW()),
('Kabir', 'Vats', 'REG511', 'RL511', 'V', 'kabir5@sams.com', '9876543511', 'Bikaner', 'Father BS', 'Mother BS', '500000000011', '2001-11-01', 'Male', 'Bikaner', '334001', 'doc.pdf', 'img.png', NOW()),
('Alisha', 'Sidhu', 'REG512', 'RL512', 'V', 'alisha5@sams.com', '9876543512', 'Patiala', 'Father BT', 'Mother BT', '500000000012', '2001-12-01', 'Female', 'Patiala', '147001', 'doc.pdf', 'img.png', NOW()),
('Rohan', 'Negi', 'REG513', 'RL513', 'V', 'rohan5@sams.com', '9876543513', 'Haridwar', 'Father BU', 'Mother BU', '500000000013', '2002-01-01', 'Male', 'Haridwar', '249401', 'doc.pdf', 'img.png', NOW()),
('Kavya', 'Garg', 'REG514', 'RL514', 'V', 'kavya5@sams.com', '9876543514', 'Roorkee', 'Father BV', 'Mother BV', '500000000014', '2002-02-01', 'Female', 'Roorkee', '247667', 'doc.pdf', 'img.png', NOW()),
('Aayush', 'Bansal', 'REG515', 'RL515', 'V', 'aayush5@sams.com', '9876543515', 'Karnal', 'Father BW', 'Mother BW', '500000000015', '2002-03-01', 'Male', 'Karnal', '132001', 'doc.pdf', 'img.png', NOW());

-- Create Teacher table
CREATE TABLE IF NOT EXISTS teacher (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(200) NOT NULL
);

-- Dummy Teacher Data (15 records)
INSERT INTO teacher (first_name, last_name, email, phone, address) VALUES
('Dr. Ramesh', 'Kumar', 'ramesh@sams.com', '9812345670', 'Academic Block A, Campus'),
('Prof. Sunita', 'Williams', 'sunita@sams.com', '9812345671', 'Science Dept, South Wing'),
('Mr. Alok', 'Nath', 'alok@sams.com', '9812345672', 'Arts Building, Room 101'),
('Ms. Priya', 'Sethi', 'priya@sams.com', '9812345673', 'Commerce block, Room 202'),
('Dr. Amit', 'Shah', 'amit@sams.com', '9812345674', 'Physics Lab, Ground Floor'),
('Mrs. Geeta', 'Bali', 'geeta@sams.com', '9812345675', 'English Dept, 1st Floor'),
('Mr. Vikram', 'Sarabhai', 'vikram@sams.com', '9812345676', 'Maths block, Room 303'),
('Ms. Neha', 'Kakkar', 'neha@sams.com', '9812345677', 'Music Room, Arts Wing'),
('Dr. APJ', 'Abdul', 'apj@sams.com', '9812345678', 'Rocket Science Dept'),
('Mr. Shashi', 'Tharoor', 'shashi@sams.com', '9812345679', 'Literature Hall, Floor 2'),
('Ms. Kiran', 'Bedi', 'kiran@sams.com', '9812345680', 'Law Dept, Admin Block'),
('Dr. Manmohan', 'Singh', 'manmohan@sams.com', '9812345681', 'Economics Building'),
('Mr. Ratan', 'Tata', 'ratan@sams.com', '9812345682', 'Business School, Room 4'),
('Mrs. Sudha', 'Murthy', 'sudha@sams.com', '9812345683', 'Social Work Dept'),
('Dr. CV', 'Raman', 'raman@sams.com', '9812345684', 'Optics Lab, Science Wing');

-- Create Admin table
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(200) NOT NULL
);

-- Default Admin Profile
INSERT INTO admin (first_name, last_name, email, phone, address)
VALUES ('System', 'Admin', 'admin@sams.com', '0000000000', 'SAMS Main Office')
ON DUPLICATE KEY UPDATE first_name=first_name;

-- Create city table
CREATE TABLE IF NOT EXISTS city (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    country INT
);

-- Schema for city
INSERT INTO city (id, name, country) VALUES
(1, 'Madurai', 1),
(2, 'Mumbai', 1),
(3, 'Chennai', 1);

-- Create countries table
CREATE TABLE IF NOT EXISTS countries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100)
);

-- Schema for countries
INSERT INTO countries (id, name) VALUES
(1, 'India'),
(2, 'USA'),
(3, 'UK');

-- Create post table (for Achieve module)
CREATE TABLE IF NOT EXISTS post (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userid INT NOT NULL,
    content TEXT NOT NULL,
    post_date DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Dummy Posts
INSERT INTO post (userid, content) VALUES
(1, 'Welcome to SAMS Achievement portal! We are excited to see your progress.'),
(2, 'I just finished my first project in Java! It was challenging but fun.'),
(3, 'Great work everyone! Keep pushing your limits.'),
(1, 'Reminder: The annual sports meet is next week.'),
(2, 'Looking for teammates for the upcoming hackathon.');

-- Create following table (for Achieve module)
CREATE TABLE IF NOT EXISTS following (
    id INT AUTO_INCREMENT PRIMARY KEY,
    userid INT NOT NULL,
    followingid INT NOT NULL
);

-- Dummy Following
INSERT INTO following (userid, followingid) VALUES
(1, 2), (1, 3), (2, 1), (2, 3), (3, 1), (3, 2);

-- Create Achievement table
CREATE TABLE IF NOT EXISTS Achievement (
    achievement_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    achievement_title VARCHAR(100) NOT NULL,
    achievement_description VARCHAR(500) NOT NULL,
    date_achieved DATE NOT NULL,
    FOREIGN KEY (student_id) REFERENCES student(student_id)
);

-- Dummy Achievements
INSERT INTO Achievement (student_id, achievement_title, achievement_description, date_achieved) VALUES
(1, 'Coding Champion', 'First place in Intra-college coding competition', '2023-09-15'),
(2, 'Sports Star', 'Gold medal in 100m sprint', '2023-10-20'),
(3, 'Mathlete', 'Scored full marks in University Math Olympiad', '2023-11-05');

-- Create Subject table
CREATE TABLE IF NOT EXISTS Subject (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) NOT NULL
);

-- Dummy Subjects
INSERT INTO Subject (subject_name, subject_code) VALUES
('Mathematics', 'MAT101'),
('Physics', 'PHY101'),
('Computer Science', 'CS101'),
('English', 'ENG101'),
('Chemistry', 'CHM101');

-- Create Mark table
CREATE TABLE IF NOT EXISTS Mark (
    mark_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    mark_obtained DECIMAL(5, 2) NOT NULL,
    exam_date DATE NOT NULL,
    FOREIGN KEY (student_id) REFERENCES student(student_id),
    FOREIGN KEY (subject_id) REFERENCES Subject(subject_id)
);

-- Dummy Marks
INSERT INTO Mark (student_id, subject_id, mark_obtained, exam_date) VALUES
(1, 1, 95.00, '2023-12-01'), (1, 2, 88.00, '2023-12-02'), (1, 3, 98.00, '2023-12-03'),
(2, 1, 75.00, '2023-12-01'), (2, 2, 82.00, '2023-12-02'), (2, 3, 85.00, '2023-12-03'),
(3, 1, 99.00, '2023-12-01'), (3, 2, 92.00, '2023-12-02'), (3, 3, 96.00, '2023-12-03');

-- Create Attendance table
CREATE TABLE IF NOT EXISTS Attendance (
    attendance_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    attendance_date DATE NOT NULL,
    is_present BOOLEAN NOT NULL,
    FOREIGN KEY (student_id) REFERENCES student(student_id),
    FOREIGN KEY (subject_id) REFERENCES Subject(subject_id)
);

-- Dummy Attendance
INSERT INTO Attendance (student_id, subject_id, attendance_date, is_present) VALUES
(1, 1, CURDATE(), 1), (2, 1, CURDATE(), 1), (3, 1, CURDATE(), 0),
(1, 2, CURDATE(), 1), (2, 2, CURDATE(), 0), (3, 2, CURDATE(), 1);