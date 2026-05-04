
<?php
SESSION_START() ;
// echo "<pre>";
// print_r($_REQUEST);

$fullName = $_REQUEST['full_name'] ;
$email = $_REQUEST['email'] ;  
$phone = $_REQUEST['phone'] ;
$address = $_REQUEST['address'] ;
$age = $_REQUEST['age'] ;
$dob= $_REQUEST['dob'] ;
$payment_gateway= $_REQUEST['payment_gateway'] ?? 'cash' ;
$bikash_trx_id = $_REQUEST['bikash_trx_id'] ?? 'N/A' ;
$errors = [] ;

// validation
if(empty($fullName)){
    $errors['name_error'] = "Full name is required!";
    } else if(is_numeric($fullName)){
    $errors['name_error'] = "Name cannot be a number!";
    } else if (strlen($fullName) < 3){
    $errors['name_error'] = "Name must be at least 3 characters long!";
    } else if (strlen($fullName) > 50){
    $errors['name_error'] = "Name must be at most 50 characters long!";
    }



//  Email validation
if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email_error'] = "Invalid email format!";
}

// phone validation
if(empty($phone) || !is_numeric($phone)){
    $errors['phone_error'] = "Invalid phone number! Must be 11 digits and start with 013-019.";
} else if (strlen($phone) != 11 || !preg_match('/^01[3-9][0-9]{8}$/', $phone)) {
    $errors['phone_error'] = "Invalid phone number! Must be 11 digits and start with 013-019.";
}

// address validation

if (strlen($address) > 200) {
    $errors['address_error'] = "Address cannot exceed 200 characters!";
}
// age validation
if ($age < 18) {
    $errors['age_error'] = "You must be at least 18 years old!";
}

// payment gateway validation
if ($payment_gateway == "bikash") {

    if (empty($bikash_trx_id)) {
        $errors['payment_error'] = "Transaction ID is required for bKash payment!";
    }
} 




// print_r($errors);
if (count($errors)>0){
    $_SESSION['form_err'] = $errors;
    header("Location:../index.php");
}else{
    // store inside db
    // crud => create, read, update, delete
    $query = "INSERT INTO `students`(`id`, `full_name`, `email`, `phone`, `address`, `age`, `dob`, `payment_method`,
    `trx_id`, `is_paid`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]','[value-10]')";
}



