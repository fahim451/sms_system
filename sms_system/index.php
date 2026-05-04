<?php
SESSION_START() ;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Admission System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; padding-top: 50px; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        .hidden-field { display: none; }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="form-container">
                <h3 class="text-center mb-4">Student Admission Form</h3>
                
                <form action="./contralles/admission.php" method="POST" id="admissionForm">
                    <div class="mb-3">
                        <label for="studentName" class="form-label">Full Name*</label>
                        <input type="text" class="form-control" id="studentName" name="full_name" placeholder="Enter full name" >
                        <span class="text-danger">
                            <?= $_SESSION['form_err']['name_error'] ?? null; ?>
                        </span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name ="email" placeholder="name@example.com">
                            <span class="text-danger">                           
                            <?= $_SESSION['form_err']['email_error'] ?? null; ?>
                        </span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">Phone*</label>
                            <input type="tel" class="form-control" id="phone"name="phone" placeholder="017XXXXXXXX" required>
                            <span class="text-danger">
                            <?= $_SESSION['form_err']['phone_error'] ?? null; ?>
                        </span>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address*</label>
                        <textarea class="form-control" id="address" rows="2" name="address" placeholder="Full Address" ></textarea>
                        <span class="text-danger">
                            <?= $_SESSION['form_err']['address_error'] ?? null; ?>
                        </span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="age" class="form-label">Age*</label>
                        <input type="number" name="age" class="form-control" id="age" >
                        <span class="text-danger">
                            <?= $_SESSION['form_err']['age_error'] ?? null; ?>
                        </span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="dob" class="form-label">Date of Birth*</label>
                            <input type="date" name="dob" class="form-control" id="dob" required>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="mb-3">
                        <label for="paymentGateway" class="form-label">Payment Method*</label>
                        <select class="form-select" id="paymentGateway" name="payment_gateway"  onchange="toggleBikashField()">
                            <option value="" selected disabled>Choose...</option>
                            <option value="cash">Cash</option>
                            <option value="bikash">bKash</option>
                        </select>
                    </div>

                    <div class="mb-3 hidden-field" id="bikashTransactionArea">
                        <label for="transactionId" class="form-label">bKash Transaction ID*</label>
                        <input type="text" class="form-control" id="transactionId" name="bikash_trx_id" placeholder="Enter TrxID">
                        <span class="text-danger">
                            <?= $_SESSION['form_err']['payment_error'] ?? null; ?>
                        </span>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mt-3">Submit Admission</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleBikashField() {
        const paymentMethod = document.getElementById('paymentGateway').value;
        const trxField = document.getElementById('bikashTransactionArea');
        const trxInput = document.getElementById('transactionId');

        if (paymentMethod === 'bikash') {
            trxField.classList.remove('hidden-field');
            trxInput.setAttribute('required', 'required');
        } else {
            // trxField.classList.add('hidden-field');
            // trxInput.removeAttribute('required');
            // trxInput.value = ''; // Clear input if switched back to cash
        }
    }

    // Basic form submission handler
    // document.getElementById('admissionForm').addEventListener('submit', function(e) {
    //     e.preventDefault();
    //     alert('Form submitted successfully!');
    // });
</script>

</body>
</html>