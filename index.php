<?php

require 'cred.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>PayPal Transactions | Florida Garrison</title>
<link rel="icon" type="image/png" href="https://www.fl501st.com/assets/images/logo.png">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&amp;family=Barlow:wght@400;500&amp;display=swap">
<!-- The look comes from the main site (flg-website), so changes there show up here too. -->
<link rel="stylesheet" href="https://www.fl501st.com/assets/css/main.css">
<link rel="stylesheet" href="https://www.fl501st.com/assets/css/custom.css">
<style>
.date-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    align-items: end;
    gap: 20px;
}

.date-form label {
    display: block;
    margin-bottom: 10px;
    color: var(--text-bright);
}

.date-form input[type="date"] {
    width: 100%;
    height: 54px;
    padding: 12px 14px;
    border: 1px solid #4b6d89;
    border-radius: 0;
    background: var(--hull-raised);
    color: var(--text-bright);
    color-scheme: dark;
}

.date-form input:focus-visible {
    outline: 3px solid var(--blue-bright);
    outline-offset: 3px;
}

.date-form .button-large {
    height: 54px;
    padding: 0 38px;
    border: 0;
    color: #fff;
    cursor: pointer;
}

/* The angled corners would cut off an outline drawn outside the button */
.date-form .button-large:focus-visible {
    outline-color: #fff;
    outline-offset: -5px;
}

.note {
    margin: 24px 0 0;
}

.report-period {
    margin: 0;
}

.transaction-list {
    margin: 0;
}

.transaction-item {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 6px 24px;
    margin-bottom: 12px;
    padding: 14px 18px;
    border: 1px solid var(--line);
    border-left: 4px solid var(--amount);
    background: var(--hull-raised);
}

.transaction-item.credit { --amount: #4fd18b; }
.transaction-item.debit { --amount: #ff8585; }

.transaction-info {
    flex: 1 1 200px;
    color: var(--text-bright);
    overflow-wrap: anywhere;
}

.transaction-date {
    display: block;
    color: var(--text);
    font-size: 0.9em;
}

.transaction-amount {
    color: var(--amount);
    font-family: var(--display);
    font-size: 1.5em;
    font-weight: 600;
    letter-spacing: 0.03em;
}

#content .balance-section {
    text-align: center;
}

.balance-label {
    color: var(--blue-bright);
    font-family: var(--display);
    font-size: 1.35em;
    font-weight: 600;
    letter-spacing: 0.14em;
    text-transform: uppercase;
}

.balance-amount {
    color: var(--text-bright);
    font-family: var(--display);
    font-size: 4em;
    font-weight: 700;
    line-height: 1.1;
}

@media (max-width: 736px) {
    .date-form {
        grid-template-columns: 1fr;
    }
}
</style>
<script>
// JavaScript function to validate date range
function validateDateRange() {
    var startDate = new Date(document.getElementById("start_date").value);
    var endDate = new Date(document.getElementById("end_date").value);
    var timeDiff = endDate - startDate;
    var daysDiff = timeDiff / (1000 * 3600 * 24);

    if (startDate > endDate) {
        alert("The start date must be less than or equal to the end date.");
        return false; // Prevent form submission
    }

    if (daysDiff > 31) {
        alert("The date range cannot be more than 31 days.");
        return false; // Prevent form submission
    }
    return true; // Allow form submission
}

// JavaScript function to set default dates
function setDefaultDates() {
    var endDate = new Date(); // Current date
    var startDate = new Date();
    startDate.setDate(endDate.getDate() - 31); // 31 days before current date

    // Format dates as YYYY-MM-DD
    document.getElementById("start_date").value = startDate.toISOString().split('T')[0];
    document.getElementById("end_date").value = endDate.toISOString().split('T')[0];
}

// Set default dates on page load
window.onload = setDefaultDates;
</script>
</head>

<body>
<a class="skip-link" href="#content">Skip to content</a>
<div id="page-wrapper">

    <section id="header">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h1><a href="https://www.fl501st.com/" id="logo"><img src="https://www.fl501st.com/assets/images/logo.png" alt="Florida Garrison home" width="100" height="100"></a></h1>
                    <nav id="nav" aria-label="Main">
                        <a href="https://www.fl501st.com/">Home</a>
                        <a href="https://www.fl501st.com/index.php?page=join">Join</a>
                        <a href="https://www.fl501st.com/index.php?page=groups">Squads</a>
                        <a href="https://www.fl501st.com/index.php?page=roster">Roster</a>
                        <a href="https://www.fl501st.com/boards/">Forums</a>
                        <a href="https://tracker.fl501st.com/">Troop Tracker</a>
                        <a href="https://www.501st.com/">501st Legion</a>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <section id="content">
        <div class="container">
<?php

// Function to get the access token
function getAccessToken($clientId, $clientSecret, $authUrl) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $authUrl);
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_USERPWD, $clientId . ":" . $clientSecret);
    curl_setopt($ch, CURLOPT_POSTFIELDS, "grant_type=client_credentials");
    
    $result = curl_exec($ch);
    if(empty($result)) {
        die("Error: No response.");
    } else {
        $json = json_decode($result);
        return $json->access_token;
    }

    curl_close($ch);
}

// Function to get the transactions
function getTransactions($accessToken, $transactionsUrl, $startDate, $endDate) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $transactionsUrl . "?start_date=$startDate&end_date=$endDate&fields=all");
    curl_setopt($ch, CURLOPT_HEADER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        "Content-Type: application/json",
        "Authorization: Bearer $accessToken"
    ));

    $result = curl_exec($ch);
    if(empty($result)) {
        die("Error: No response.");
    } else {
        $json = json_decode($result, true);
        return $json;
    }

    curl_close($ch);
}

// Step 1: Get the access token
$accessToken = getAccessToken($clientId, $clientSecret, $authUrl);

// Set default values if no date is selected
if (!isset($_GET['start_date'])) {
    $startDate = date("Y-m-d", strtotime("-31 days"));
} else {
    $startDate = $_GET['start_date'];
}

if (!isset($_GET['end_date'])) {
    $endDate = date("Y-m-d");
} else {
    $endDate = $_GET['end_date'];
}

// Convert selected dates to ISO 8601 format with UTC timezone for API
$startDateISO = $startDate . "T00:00:00Z";
$endDateISO = $endDate . "T23:59:59Z";

// Convert dates to a more readable format
$readableStartDate = date("l, F j, Y", strtotime($startDate)); // e.g., Monday, August 22, 2024
$readableEndDate = date("l, F j, Y", strtotime($endDate));     // e.g., Monday, September 28, 2024

// Display the form with date selection and validation
echo '
<section>
    <header>
        <h2>PayPal Transaction Report</h2>
        <p>Florida Garrison - Financial Overview</p>
    </header>
    <form class="date-form" method="GET" action="" onsubmit="return validateDateRange()">
        <div>
            <label for="start_date">Start Date</label>
            <input type="date" id="start_date" name="start_date" required>
        </div>
        <div>
            <label for="end_date">End Date</label>
            <input type="date" id="end_date" name="end_date" required>
        </div>
        <button type="submit" class="button-large">Load Transactions</button>
    </form>
    <p class="note">Due to PayPal API limitations, only 31 days of transactions can be displayed at a time.</p>
</section>';

// Step 3: Get the transactions based on selected dates
$transactions = getTransactions($accessToken, $transactionsUrl, $startDateISO, $endDateISO);

$transactions = array_filter($transactions, 'is_array');

echo '<section>
    <header>
        <h2>Transactions</h2>
        <p class="report-period"><strong>Report Period:</strong> ' . $readableStartDate . ' to ' . $readableEndDate . '</p>
    </header>
    <ul class="transaction-list">';

// Step 4: Loop through transactions and display
$total = 0; // Initialize total balance

foreach ($transactions as $transaction) {
    foreach ($transaction as $key => $object) {
        if(!empty($object['payer_info']['payer_name'])) {
            $transactionDate = date("l, F j, Y g:iA", strtotime($object['transaction_info']['transaction_initiation_date']));
            $amount = $object['transaction_info']['transaction_amount']['value'];
            
            if($amount < 0) {
                // Debit/Outgoing transaction
                $name = $object['payer_info']['payer_name']['alternate_full_name'];
                echo '<li class="transaction-item debit">
                    <div class="transaction-info">
                        <span class="transaction-date">' . $transactionDate . '</span>
                        <strong>Payment to:</strong> ' . htmlspecialchars($name) . '
                    </div>
                    <div class="transaction-amount">-$' . number_format(abs($amount), 2) . '</div>
                </li>';
            } else {
                // Credit/Incoming transaction
                $transactionId = $object['transaction_info']['transaction_id'];
                echo '<li class="transaction-item credit">
                    <div class="transaction-info">
                        <span class="transaction-date">' . $transactionDate . '</span>
                        <strong>Transaction ID:</strong> ' . htmlspecialchars($transactionId) . '
                    </div>
                    <div class="transaction-amount">+$' . number_format($amount, 2) . '</div>
                </li>';
            }
        }

        if(isset($object['transaction_info']['available_balance']['value'])) {
            $total = $object['transaction_info']['available_balance']['value'];
        }
    }
}

echo '</ul>
</section>';

echo '<section class="balance-section">
    <div class="balance-label">Total Account Balance</div>
    <div class="balance-amount">$' . number_format($total, 2) . '</div>
</section>';
?>
        </div>
    </section>

    <div id="copyright">
        &copy; The 501st Legion is a worldwide Star Wars costuming organization comprised of and operated by Star Wars fans. <br>While it is not sponsored by Lucasfilm Ltd., it is Lucasfilm's preferred Imperial costuming group. <br>Star Wars, its characters, costumes, and all associated items are the intellectual property of Lucasfilm. &copy; &amp; &trade; Lucasfilm Ltd. All rights reserved. Used under authorization.
    </div>

</div>

<!-- The main site's scripts build the phone menu -->
<script src="https://www.fl501st.com/assets/js/jquery.min.js"></script>
<script src="https://www.fl501st.com/assets/js/browser.min.js"></script>
<script src="https://www.fl501st.com/assets/js/breakpoints.min.js"></script>
<script src="https://www.fl501st.com/assets/js/util.js"></script>
<script src="https://www.fl501st.com/assets/js/main.js"></script>
</body>
</html>
