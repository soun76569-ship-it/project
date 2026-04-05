<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Loan Calculator - PHP</title>
    <style>
        body { font-family: 'Hanuman', sans-serif; background-color: #27e0d7; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h2 { color: #2c3e50; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #333; }
        input[type="number"], input[type="date"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { background-color: #4923dd; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #2118ce; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { background-color: #3c1dd9; color: white; padding: 12px; }
        td { border: 1px solid #eee; padding: 10px; text-align: center; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .summary { margin-top: 20px; line-height: 1.6; font-weight: bold; }
    </style>
</head>
<body>

<div class="container">
    <h2>ការគណនាកម្ចី</h2>
    <form method="POST">
        <div class="form-group">
            <label>ទំហំឥណទាន ($)</label>
            <input type="number" name="amount" value="" step="0.01" required>
        </div>
        <div class="form-group">
            <label>អត្រាការប្រាក់ (%/ខែ)</label>
            <input type="number" name="rate" value="1" step="0.01" required>
        </div>
        <div class="form-group">
            <label>រយៈពេល (ឆ្នាំ)</label>
            <input type="number" name="years" value="1" required>
        </div>
        <div class="form-group">
            <label>កាលបរិច្ឆេទដំបូង</label>
            <input type="date" name="start_date" value="2026-05-01" required>
        </div>
        <button type="submit" name="calculate">គណនា/Calculate</button>
    </form>

    <?php
    if (isset($_POST['calculate'])) {
        $loanAmount = $_POST['amount'];
        $monthlyRatePercent = $_POST['rate'];
        $years = $_POST['years'];
        $startDate = $_POST['start_date'];

        $monthlyRate = $monthlyRatePercent / 100;
        $totalMonths = $years * 12;

        // រូបមន្តគណនាប្រាក់បង់ប្រចាំខែថេរ (PMT Formula)
        $monthlyPayment = $loanAmount * ($monthlyRate * pow(1 + $monthlyRate, $totalMonths)) / (pow(1 + $monthlyRate, $totalMonths) - 1);
        $monthlyPayment = round($monthlyPayment, 2);

        echo "<div class='summary'>";
        echo "Summary<br>";
        echo "ទំហំឥណទាន: $" . number_format($loanAmount, 2) . "<br>";
        echo "អត្រាការប្រាក់: $monthlyRatePercent%<br>";
        echo "រយៈពេល: $years years ($totalMonths ដង)<br>";
        echo "បង់ប្រចាំខែចំនួន: $" . number_format($monthlyPayment, 2) . "<br>";
        echo "ការបង់ដំបូងបង្អស់: $startDate<br>";
        echo "</div>";

        echo "<table>";
        echo "<tr>
                <th>ល.រ</th>
                <th>កាលបរិច្ឆេទ</th>
                <th>ទំហំឥណទាន</th>
                <th>ការប្រាក់</th>
                <th>បង់ប្រចាំខែ</th>
                <th>ប្រាក់ដើម</th>
                <th>ភីរុណនៅសល់</th>
              </tr>";

        $remainingBalance = $loanAmount;
        $totalInterest = 0;
        $currentDate = strtotime($startDate);

        for ($i = 1; $i <= $totalMonths; $i++) {
            $interestPayment = $remainingBalance * $monthlyRate;
            
            // ការពារការខុសគ្នាខ្ទង់សេននៅខែចុងក្រោយ
            if ($i == $totalMonths) {
                $principalPayment = $remainingBalance;
                $monthlyPayment = $principalPayment + $interestPayment;
            } else {
                $principalPayment = $monthlyPayment - $interestPayment;
            }

            $oldBalance = $remainingBalance;
            $remainingBalance -= $principalPayment;
            $totalInterest += $interestPayment;

            echo "<tr>
                    <td>$i</td>
                    <td>" . date('Y-m-d', $currentDate) . "</td>
                    <td>$" . number_format($oldBalance, 2) . "</td>
                    <td>$" . number_format($interestPayment, 2) . "</td>
                    <td>$" . number_format($monthlyPayment, 2) . "</td>
                    <td>$" . number_format($principalPayment, 2) . "</td>
                    <td>$" . number_format(abs($remainingBalance), 2) . "</td>
                  </tr>";
            
            $currentDate = strtotime("+1 month", $currentDate);
        }
        echo "</table>";
        echo "<p><b>សរុបការប្រាក់ត្រូវបង់: $" . number_format($totalInterest, 2) . "</b></p>";
    }
    ?>
</div>

</body>
</html>