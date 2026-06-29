<?php
include "conn.php";
include "header.php";

// 1. MONTH AUR YEAR FILTER (Default current month aur year hoga)
$selected_month = isset($_GET['month']) ? $_GET['month'] : date('m');
$selected_year = isset($_GET['year']) ? $_GET['year'] : date('Y');
$per_day_salary = [
    'manager'    => 1200,
    'supervisor' => 800,
    'washer'     => 500,
    'cleaner'    => 400
];

// 3. SQL QUERY: Employee details aur unke Present days ka count
// Hum COUNT tabhi karenge jab attendance.value = 'present' ho
$sql = "SELECT 
            e.id, 
            e.name, 
            e.role,
            COUNT(CASE WHEN a.value = 'present' THEN 1 END) AS total_presents
        FROM employe e
        LEFT JOIN attendance a ON e.id = a.emp_id 
            AND MONTH(a.date) = '$selected_month' 
            AND YEAR(a.dat e) = '$selected_year'
        GROUP BY e.id";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<main >
  <nav class="navbar navbar-expand-lg bg-30 sticky-top py-3 shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand text-white text-60" href="#">
                Employe salary management  
            </a>
        </div>
    </nav>

    <div class="card col-8 p-3   m-3 mb-4 shadow-sm bg-light">
        <form method="GET" action="" class="row g-3 align-items-center">
            <div class="col-auto">
                <label class="fw-bold">Select Month & Year:</label>
            </div>
            <div class="col-auto">
                <select name="month" class="form-select">
                    <?php
                    for ($m = 1; $m <= 12; $m++) {
                        $month_val = str_pad($m, 2, "0", STR_PAD_LEFT);
                        $month_name = date('F', mktime(0, 0, 0, $m, 1));
                        $selected = ($month_val == $selected_month) ? 'selected' : '';
                        echo "<option value='$month_val' $selected>$month_name</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-auto">
                <select name="year" class="form-select">
                    <?php
                    $current_year = date('Y');
                    for ($y = $current_year - 2; $y <= $current_year + 2; $y++) {
                        $selected = ($y == $selected_year) ? 'selected' : '';
                        echo "<option value='$y' $selected>$y</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">Calculate Salary</button>
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>SN</th>
                    <th>Name</th>
                    <th>Role / Post</th>
                    <th>Rate Per Day</th>
                    <th>Basic</th>
                    <th>HRA</th>
                    <th>TA</th>
                    <th>DA</th>
                    <th>TAX</th>
                    <th>Other</th>
                    <th>Days Present</th>
                    <th>Total Salary</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $s = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    // Role ko lowercase mein convert kar rhe hain taaki array key se match ho sake
                    $role_key = strtolower(trim($row['role']));
                    
                    // Agar database ka role array mein nahi milta toh default 0 rate
                    $rate = isset($per_day_salary[$role_key]) ? $per_day_salary[$role_key] : 0;
                    
                    $presents = $row['total_presents'];
                    
                    // SALARY CALCULATION: Rate * Present Days
                    $total_salary = $rate * $presents;
                ?>
                    <tr>
                        <td><?= $s++; ?></td>
                        <td class="fw-bold"><?= $row['name']; ?></td>
                        <td class="text-capitalize"><span class="badge bg-info text-dark"><?= $row['role']; ?></span></td>
                        <td>₹<?= number_format($rate); ?></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td class="text-success fw-bold"><?= $presents; ?> Days</td>
                        <td class="fw-bold text-primary">₹<?= number_format($total_salary); ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</main>

<?php include "footer.php"; ?>