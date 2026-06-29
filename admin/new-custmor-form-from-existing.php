<?php
include "conn.php";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $mobile  = $_POST['mobile'];
    $address = $_POST['address'];
    $brand   = $_POST['brand'];
    $model   = $_POST['model'];
    $color   = $_POST['color'];

    $sql = "INSERT INTO Customer(name,email,mobile,address,brand,model,color)
    VALUES ('$name','$email','$mobile','$address','$brand','$model','$color')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        header('location:existing-customer.php');
    } else {
        die(mysqli_error($conn));
    }
}
include 'header.php';
?>
<main>
    <h1 class="bg-primary text-white text-center ">Add new customer</h1>

    <a href="existing-customer.php" class="btn btn-primary ms-3">BACK</a>

    <div class="container ">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Vehicle Information Form</h3>
                    </div>

                    <div class="card-body">
                        <form method="POST">

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Mobile Number</label>
                                <input type="tel" class="form-control" name="mobile" maxlength="10" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <textarea class="form-control" name="address" rows="3"></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Car Brand</label>
                                <select class="form-select" name="brand">
                                    <option value="">Select Brand</option>

                                    <option>Maruti Suzuki</option>
                                    <option>Tata Motors</option>
                                    <option>Mahindra</option>
                                    <option>Force Motors</option>
                                    <option>Hyundai</option>
                                    <option>Kia</option>
                                    <option>Toyota</option>
                                    <option>Honda</option>
                                    <option>Renault</option>
                                    <option>Nissan</option>
                                    <option>Volkswagen</option>
                                    <option>Skoda</option>
                                    <option>MG Motor</option>
                                    <option>Citroen</option>
                                    <option>BMW</option>
                                    <option>Mercedes-Benz</option>
                                    <option>Audi</option>
                                    <option>Volvo</option>
                                    <option>Jaguar</option>
                                    <option>Land Rover</option>
                                    <option>Lexus</option>
                                    <option>Porsche</option>
                                    <option>Mini</option>
                                    <option>Ferrari</option>
                                    <option>Lamborghini</option>
                                    <option>Bentley</option>
                                    <option>Rolls-Royce</option>
                                    <option>Maserati</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Model</label>
                                    <input type="text" class="form-control" name="model">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Color</label>
                                    <input type="text" class="form-control" name="color">
                                </div>
                            </div>

                            <div class="text-end">
                                <button type="submit" class="btn btn-primary">
                                    Submit
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</main>

<?php include "footer.php"; ?>