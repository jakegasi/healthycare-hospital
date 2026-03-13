<?php

require 'config.php';

if(isset($_POST['update'])){
$patient_id  = $_POST['patient_id '];
$full_name = $_POST['full_name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$contact_number = $_POST['contact_number'];

$stmt = $healthycare_hospital->prepare("UPDATE patients SET full_name = ?, age = ?, gender = ? , contact_number = ? WHERE patient_id = ? ");
$stmt->execute([$full_name, $age, $gender, $contact_number, $patient_id]);

}



?>