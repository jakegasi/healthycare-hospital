<?php  
    require 'config.php';

    if(isset($_POST['add'])) {

        
        $full_name= isset($_POST['full_name']) ? $_POST['full_name'] : '';
        $age = isset($_POST['age']) ? $_POST['age'] : '';
        $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
        $contact_number = isset($_POST['contact_number']) ? $_POST['contact_number'] : '';
        $doctor_name = isset($_POST['doctor_name']) ? $_POST['doctor_name'] : '';
        $diagnosis= isset($_POST['diagnosis']) ? $_POST['diagnosis'] : ''; 
        $consultation_date = isset($_POST['consultation_date']) ? $_POST['consultation_date'] : '';     
        $treatment= isset($_POST['	treatment']) ? $_POST['	treatment'] : '';

      
        if(empty($full_name) || empty($age) || empty($gender) || empty($contact_number)
            || empty($doctor_name) || empty($diagnosis) || empty($consultation_date ) || empty($treatment)) {
            echo "All fields are required!";
            exit;
        }

      
        $stmt = $healthycare_hospital->prepare("INSERT INTO patients (full_name, age, gender, contact_number ) VALUES (?, ?, ?)");
        $stmt->execute([$full_name, $age, $gender, $contact_number]);

        $patient_id = $healthycare_hospital->lastInsertId();  

        $stmt2 = $healthycare_hospital->prepare("INSERT INTO consultations (doctor_name, diagnosis, consultation_date,treatment) VALUES (?, ?, ?)");
        $stmt2->execute([ $doctor_name, $diagnosis, $consultation_date, $treatment]);  
        $consultation_id = $healthycare_hospital->lastInsertId();
        echo "User and Order Added successfully";
       

        
      
    }
?>  