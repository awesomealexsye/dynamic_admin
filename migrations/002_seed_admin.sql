-- Default login for local development. Skipped if this admin already exists.
INSERT INTO admin (email, password, status)
SELECT 'arbaz@gmail.com', 'arbaz@123', 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM admin WHERE email = 'arbaz@gmail.com');
