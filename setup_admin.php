<?php
// Run this ONCE after importing database.sql, then delete this file.
require_once 'config.php';
$username = 'admin';
$password = 'ChangeMe123!';
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = db()->prepare("INSERT INTO admins(username,password) VALUES(?,?)");
try { $stmt->execute([$username,$hash]); echo "Admin created. Username: admin | Password: ChangeMe123!<br>Delete setup_admin.php now and change your password by updating the admins table."; }
catch(PDOException $e) { echo "Admin may already exist. " . e($e->getMessage()); }
