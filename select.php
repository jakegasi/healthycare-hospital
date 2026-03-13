<?php   
require 'config.php';

$stmt = $healthycare_hospital->query("SELECT * FROM customer");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmtOrders = $healthycare_hospital->query("
    SELECT c.consultation_id, c.patient_id, c.doctor_name, c.consultation_date, c.diagnosis, c.treatment, p.fullname, 
    p.age, p.gender, p.contact_number 
    FROM consultations c 
    JOIN patients p ON p.patient_id = p.patient_id 
    
    ORDER BY c.consultation_id DESC
");



?>