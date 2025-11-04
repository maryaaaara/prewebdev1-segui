<?php
$name = $_POST['name'];
$membership = $_POST['membership'];
$months = $_POST['months'];
$options = $_POST['option'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Club Membership Fee Calculator</title>
    <style>
        body {
            font-family: 'Arial Narrow';
        }
        .result {
            width: 420px;
            margin: 0 auto;
            border: 1px solid #000;
            padding: 15px;
        }
        .result p {
            margin: 10px 0;
        }
        ul {
            margin: 5px 0 10px 25px;
        }
        .error {
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php
    if ($months < 1 || $months > 24) {
        echo '<div class="result">';
        echo '<p class="error">Error: Number of months must be between 1 and 24.</p>';
        echo '</div>';
        exit;
    }

    // membership fees
    $baseFees = [
        'adult' => 40,
        'child' => 20,
        'student' => 25,
        'senior' => 30
    ];

    // optional services and monthly fees
    $optionFees = [
        'yoga' => 10,
        'karate' => 30,
        'personal' => 50
    ];

    // membership labels
    $membershipLabels = [
        'adult' => 'Standard Adult',
        'child' => 'Child (age 12 and under)',
        'student' => 'Student',
        'senior' => 'Senior Citizen (age 65 and over)'
    ];

    $monthlyFee = $baseFees[$membership];
    $selectedOptions = [];

    foreach ($options as $option) {
        if (isset($optionFees[$option])) {
            $monthlyFee += $optionFees[$option];
            $selectedOptions[] = [
                'name' => ucfirst($option),
                'price' => $optionFees[$option]
            ];
        }
    }

    $totalFee = $monthlyFee * $months;

    // Display results
    echo '<div class="result">';
    echo '<p>Customer Name: ' . htmlspecialchars($name) . '</p>';
    echo '<p>Membership Type: ' . $membershipLabels[$membership] . '</p>';
    
    echo '<p>Optional Membership:</p>';
    if (empty($selectedOptions)) {
        echo '<ul><li>None</li></ul>';
    } else {
        echo '<ul>';
        foreach ($selectedOptions as $opt) {
            echo '<li>' . $opt['name'] . ' ($ ' . number_format($opt['price'], 2) . ' /Month)</li>';
        }
        echo '</ul>';
    }

    echo '<p>MONTHLY FEE: $ ' . number_format($monthlyFee, 2) . '</p>';
    echo '<p>TOTAL: $ ' . number_format($totalFee, 2) . '</p>';
    echo '</div>';
    ?>
</body>
</html>