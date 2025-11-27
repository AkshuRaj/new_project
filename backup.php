<html>
<head>  
  <script src="jquery-3.7.1.min.js"></script>
  <style>


    .outer1 {
      position: relative;
      width: 50%;
      height: 92%;
      top:1%;
      margin: auto;
      background-color:#555 ;
      padding: 20px;
    }

   .outer2 {
    position: relative;
    width: 60%;
    height: 62%;
    background-color: #444;
    padding: 20px;
    left: 2%;
    top: 2%;
    }

    .screen {
      position: absolute;
    top: 13%;
    left: 9%;
    margin: auto;
    border-style: outset;
    height: 60%;
    width: 80%;
    display: inline-block;
    background-image: url(neon.jpg);
    background-size: cover;
    background-repeat: no-repeat;
    }


   #bt1{
    height:30px;
    position:absolute ;
    width:40px;
    background-color:white;
    border-color:black;
    border-width:2px;
    top:20%;
    left:1%;
    
    border-style:solid;
    
    
    }
    
    #bt2{
    height:30px;
    position:absolute ;
    width:40px;
    background-color:white;
    border-color:black;
    border-width:2px;
    top:40%;
    left:1%;
    
    border-style:solid;
    
    
    }

    #bt3{
    height:30px;
    position:absolute ;
    width:40px;
    background-color:white;
    border-color:black;
    border-width:2px;
    top:60%;
    left:1%;
    
    border-style:solid;
    
    
    }

    #bt4{
    height:30px;
    position:absolute ;
    width:40px;
    background-color:white;
    border-color:black;
    border-width:2px;
    top:20%;
    left:90%;
    border-style:solid;
    
    }

    #bt5{
    height:30px;
    position:absolute ;
    width:40px;
    background-color:white;
    border-color:black;
    border-width:2px;
    top:40%;
    left:90%;
    border-style:solid;
    
    
    }

    #bt6{
    height:30px;
    position:absolute ;
    width:40px;
    background-color:white;
    border-color:black;
    border-width:2px;
    top:60%;
    left:90%;
    border-style:solid;
    
    
    }



    #wlcm1{
        transform: rotateX(20deg);

     }

    .keypad {
    position: absolute;
    bottom:-44%;
    left: 0%;
    margin: auto;
    border-style: outset;
    height: 32%;
    width: 92%;
    background-color:black;
    }

    .keys {
    position: absolute;
    top: 2%;
    left: 25%;
    margin: auto;
    height: 86%;
    width: 70%;
    
   }

   .keypad {
    background-color: #333;
    padding: 20px;
    border-radius: 15px;
   }

.keys {
    display: inblock;
   

}

.keys input[type="button"] {
    width: 40px;
    height: 25px;
    font-size: 18px;
    border: none;
    border-radius: 10px;
    background-color: #444;
    color: white;
    cursor: pointer;
    transition: background-color 0.3s;
}

.keys input[type="button"]:hover {
    background-color: #555;
}

.keys input[type="button"]:active {
    background-color: #666;
}

.keys input[type="button"]#enter {
    height:30px;
    width:63px;
    background-color: #4CAF50;
}

.keys input[type="button"]#enter:hover {
    background-color: #45A049;
}

.keys input[type="button"]#clear {
    height:30px;
    width:63px;
    background-color: #f44336;
}

.keys input[type="button"]#clear:hover {
    background-color: #e53935;
}

.keys input[type="button"]#cancel {
    height:30px;
    width:63px;
    background-color: #ff9800;
}

.keys input[type="button"]#cancel:hover {
    background-color: #fb8c00;
}

.keys input[type="button"][disabled] {
    background-color: transparent;
    cursor: default;
}

    input[type=password], input[type=number] ,input[type=text] {
      border: none;
      border-bottom: 2px solid lightblue;
      background-color: transparent;
      color:white;
    }

    input[type=password]:focus, input[type=tel]:focus , input[type=text]:focus{
      border: none;
      background-color: transparent;
    }

    #next a {
      display: inline-block;
      width: 100%;
      height: 100%;
      color: black;
    }

    

    .error {
      position:absolute;
      top:6%;
      left:10%;
      font-size:18px;
      color: red;
    }

    .main {
    height: 28vh;
    width: 98%;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
}
h1{
  text-align:center;
  text-transform: uppercase;
  color: red; 
  font-size: 2rem;
}

.wlcm
{

  color: #fff;
  animation: glow 1s ease-in-out infinite alternate;
}
@keyframes glow {
  from {
    text-shadow: 0 0 5px #fff, 0 0 10px #fff, 0 0 15px #0073e6, 0 0 20px #0073e6, 0 0 25px #0073e6, 0 0 30px #0073e6, 0 0 35px #0073e6;
  }
  to {
    text-shadow: 0 0 10px #fff, 0 0 20px #fff, 0 0 30px #0073e6, 0 0 40px #0073e6, 0 0 50px #0073e6, 0 0 60px #0073e6, 0 0 70px #0073e6;
  }
}


.roller{
  height: 4.125rem;
  line-height: 4rem;
  position: relative;
  overflow: hidden; 
  width: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  color: #fff;
  animation: glow 1s ease-in-out infinite alternate;

  color: #1D3557;
}


#insert{
  font-size: 0.8rem;
  font-style: italic;
  letter-spacing: 0.2rem;
  margin-top: 0;
  color:red;
color: #fff;
  animation: glow 1s ease-in-out infinite alternate;

  
}

.roller #rolltext {
  position: absolute;
  top: 0;
  animation: slide 5s infinite;  
}

@keyframes slide {
  0%{
    top:0;
  }
  25%{
    top: -4rem;    
  }
  50%{
    top: -8rem;
  }
  75.5%{
    top: -12.25rem;
  }
}

@media screen and (max-width: 600px){
  h1{
  text-align:center;
  text-transform: uppercase;
  color: pink; 
  font-size: 2.125rem;
}
  
  .roller{
  height: 2.9rem; 
  line-height: 2rem;  
  }
  
  #insert {
    color:red;
    font-size: 2rem;
    
  }
  
  .roller #rolltext {  
  animation: slide-mob 5s infinite;  
}
  
  @keyframes slide-mob {
  0%{
    top:0;
  }
  25%{
    top: -2.125rem;    
  }
  50%{
    top: -4.25rem;
  }
  72.5%{
    top: -6.375rem;
  }
}
}


  

  #enter_pin{
   color:white;
   font-size:12px;
   
}

  #wdr,#pnchnge,#stmnt{
    position:absolute;
    right:10%;
    top:15%;
}
    #wdr,#dep,#otr,#pnchnge,#trnsfr,#statement-btn,#stmnt{
    display: inline-block;
                outline: 0;
                border: 0;
                background-image: linear-gradient(to right,#e052a0,#f15c41);
                cursor: pointer;
                border-radius: 2px;
                color: #fff;
                font-weight: 500;
                text-align: center;
                height: 35px;
                line-height: 36px;
                padding: 0 10px;
                font-size: 14px;

}

 #wdr:hover, #dep:hover,#otr:hover,#pnchnge:hover,#trnsfr:hover,#statement-btn:hover,#stmnt{
                    background-image: linear-gradient(to right,#3ec7e0,#526bf4);
                }
                

   #dep,#trnsfr{
    position:absolute;
    right:10%;
    top:43%;
    
}

  
   #otr,#statement-btn{
    position:absolute;
    right:10%;
    top:70%;
}

#withdraw{
color:white;
}

#back1,#back2,#back3,#back4,#back5,#back6,#back7,#back8,#back9,#back0{
position:absolute;
bottom:15%;
left:10%;
display: inline-block;
cursor: pointer;
font-size: 14px;
border-radius: 500px;
transition-property: background-color,border-color,color,box-shadow,filter;
 transition-duration: .3s;
 border: 1px solid transparent;
 min-width: 50px;                  
 color: #fff;
 background-color: #1ED760;
 height: 35px;
 width: 10px;
}
            
#back1,#back2:hover,#back3:hover,#back4:hover,#back5:hover,#back6:hover,#back7:hover,#back8:hover,#back9:hover,#back0:hover{
                        transform: scale(1.04);
                        background-color: #21e065;
                    }


.wdr_cash{
position:absolute;
border:2px solid white;
top:60%;
left:70%;
width:25%;
height:5%;
}

.receipt_slot {
    position: absolute;
    top: 37%;
    left: 12%;
    border-radius: 3px;
    width: 120px;
    height: 10px;
    background-color: #222;
}
.atm-container{
position:absolute;
border:2px solid white;
top:30%;
left:72%;
width:20%;
height:20%;
background-color: #444;
border-radius: 25px;
box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
perspective: 200px;
}

.atm-slot{
 position:absolute;
 top:30%;
 left:14%;
 border-radius: 3px;
 width: 100px;
 height: 18px;
 background-color: #222;
}
 
.atm-card {
 position: absolute;
 width: 90px;
 height: 120px;
 background-color: #007bff;
 border-radius: 5px;
 top: 20px; /* Initial position, partially visible */
 left: 4.5px;
 transition: all 0.7s ease; 
 transform-style: preserve-3d;
 transform: rotateX(40deg);
}

.cash_slot{
 position:absolute;
 bottom:30%;
 left:7%;
 border-radius: 3px;
 width: 250px;
 height: 18px;
 background-color:#222;
}


.dep_cash{
position:absolute;
border:2px solid white;
top:80%;
left:13%;
width:70%;
height:10%;
}
.inserted 
{
 top: 0;
}

     .money_paper {
      background: #cfeed4;
      display: inline-block;
      padding: 12px 0px;
      position: relative;
      left:16%;
    }
    .money_paper::before,
    .money_paper::after {
      content: "";
      width: 10px;
      height: 10px;
      background: rgba(0, 0, 0, 0.08);
      display: inline-block;
      vertical-align: middle;
      border-radius: 50%;
      margin: 0 20px;
    }

    .moneys {
      padding: 12px 10px;
      font-weight: bold;
      font-size: 30px;
      color: rgba(0, 0, 0, 0.7);
      border-top: 4px solid rgba(0, 0, 0, 0.08);
      border-bottom: 4px solid rgba(0, 0, 0, 0.08);
      display: inline-block;
      vertical-align: middle;
      position: relative;
      font-variant-numeric: tabular-nums;
    }
    .moneys::before {
      content: attr(data-currency);
      position: absolute;
      top: 12px;
      left: -8px;
      font-size: 20px;
    }
    .moneys::after {
      content: attr(data-cent);
      font-size: 22px;
      color: rgba(0, 0, 0, 0.5);
      font-variant-numeric: tabular-nums;
    }

    .paper_shadow {
      width: 100%;
      height: 100%;
      position: absolute;
      top: 0;
      left: 0;
      z-index: -2;
    }
    .paper_shadow::before,
    .paper_shadow::after {
      content: "";
      position: absolute;
      width: 100%;
      height: 100%;
    }
    .paper_shadow::before {
      background: #a3c4a9;
      top: 20px;
      left: -10px;
      animation: pulsing1 0.9s infinite alternate cubic-bezier(0.22, 0.61, 0.36, 1);
    }
    .paper_shadow::after {
      background: #bbd9c0;
      top: 10px;
      left: 10px;
      animation: pulsing2 0.9s infinite alternate cubic-bezier(0.22, 0.61, 0.36, 1);
    }

    .animation-stop .paper_shadow::before,
    .animation-stop .paper_shadow::after {
      animation: none;
    }

    .hidden {
      display: none;
    }

    @keyframes pulsing1 {
      0% {
        top: 0;
        left: 0;
      }
      100% {
        top: 12px;
        left: -6px;
      }
    }
    @keyframes pulsing2 {
      0% {
        top: 0;
        left: 0;
      }
      100% {
        top: 6px;
        left: 6px;
      }
    }

    #wdr_rcpt {
      position: absolute;
    top: 130%;
    left: 121%;
    background-color: white;
    width: 50%;
    height: 76%;
    font-size:12px;


}

#dep_rcpt {
    position: absolute;
    top: 130%;
    left: 121%;
    background-color: white;
    width: 50%;
    height: 76%;
    font-size:12px;

}

#receipt {
    position: absolute;
    top: 130%;
    left: 121%;
    background-color: white;
    width: 68%;
    height: 76%;
    font-size: 12px;
}

  </style>
</head>

<body>
 
     <div class="outer1">
        <div class=wdr_cash>
         <div class=receipt_slot></div>
        </div>
        <div class=atm-container>
         <div class="atm-slot">
            <div class="atm-card" id="atmCard"></div>
        </div>
        </div>
              <div class="outer2">
           <button id=bt1>  </button>
           <button id=bt2>  </button>
           <button id=bt3>  </button>
           <button id=bt4>  </button>
           <button id=bt5>  </button>
           <button id=bt6>  </button>
       <div class=dep_cash> 
       <div class=cash_slot>
                 <div class="money_paper">
                 <div class="moneys" data-currency="₹">500</div>
                 <div class="paper_shadow"></div>
                 </div>

       </div>
       </div>
 
 <div class="screen">
     
    <div id="wlcm1">
      <div class="main">
      <h1 class=wlcm>welcome 
      <div class="roller">
      <span id="rolltext">to<br/>
      ABC <br/>
      please <br/>
    <span id="insert">insert your card </span><br/>
   </div>
    </h1>
</div>
      <center>
      <button id="next1">Next</button>
      </center>
    </div>

    <div id=withdraw_success style="color:white;">
      <br><br><br>
      <center>
      !!TRANSACTION SUCCESSFUL!!<br>
      Please collect your cash.<br>
      Thank you for banking with us!
      <button type="button" id="back9">🢀</button>
      </center>
    </div>

    <div id=deposit_success style="color:white;">
        <br><br><br>
       <center>
       !!TRANSACTION COMPLETE!!<br>
       Thank you for banking with us!
       <button type="button" id="back0">🢀</button>
       </center>
    </div>
    
    <div id="enter_pin">
      <?php
      if (isset($_GET['error']) && $_GET['error'] == 'invalid_credentials') {
          echo '<p class="error">Invalid account.Please try again.</p>';
      }
      ?>
      <form id="myform" method="post" action="process2.php">
      <br><br>
        <center>
        <h2>Enter your account number:</h2>
        <input type="number" pattern="/d*" maxlength="12" id="acc_no" name="acc_no" autocomplete="off" required>
        <br>
        <h2>Enter your pin:</h2>
        <input type="password" min="1" max="10000" id="pinno" name="pinno" required>
        <br><br>
        <input type=radio name=acc_type value=current>CURRENT
        <input type=radio name=acc_type value=savings>SAVINGS
        <br><br>
        <button type="submit" id="next2" name="mysubmit">ENTER</button>
        <button type="button" id="back1">🢀</button>
       </center>
      </form>
    </div>

    <div id="options" style="color:white">
      <button id="wdr"><a style="text-decoration:none;">WITHDRAW</a></button>
      
      <button id="dep"><a style="text-decoration:none">DEPOSIT</a></button>
      
      <button id="otr"><a style="text-decoration:none">OTHERS</a></button>
      
      <button id="back2">🢀</button>
    </div>

<?php
$message = "";
$show_receipt = false;  // Variable to determine if receipt should be shown
$show_message = false;  // Variable to determine if message should be shown

if (isset($_POST['mysubmit1'])) {
    // Retrieve withdrawal amount from POST data
    $withdraw_amount = $_POST['withdraw_amount'];

    // Establish database connection
    $con = mysqli_connect("localhost", "root", "curvy123", "details");

    // Check if connection is successful
    if ($con) {
        // Retrieve the entered account number
        $query1 = "SELECT * FROM entered_acc_no";
        $result1 = mysqli_query($con, $query1);

        if ($result1) {
            $row1 = mysqli_fetch_assoc($result1);

            if ($row1) {
                $account_no = $row1['Account_No'];

                // Fetch account details including bank name
                $query_account = "SELECT Balance, Bank_Name FROM account_details WHERE Account_No='$account_no'";
                $result_account = mysqli_query($con, $query_account);

                if ($result_account) {
                    $row_account = mysqli_fetch_assoc($result_account);

                    if ($row_account) {
                        $current_balance = $row_account['Balance'];
                        $bank_name = $row_account['Bank_Name'];

                        // Check if current balance is sufficient for withdrawal
                        if ($current_balance > 5000) {
                            if ($current_balance >= $withdraw_amount) {
                                $allowed_banks = ['BOI', 'BOB', 'SBOI', 'Canara'];

                                // Check if the bank is in the allowed list
                                if (in_array($bank_name, $allowed_banks)) {
                                    // Check withdrawal count for the current month
                                    $current_month = date('m');
                                    $query_count = "SELECT Withdrawal_Count, total_withdrawn FROM task_count WHERE Account_No = '$account_no' AND MONTH(CURDATE()) = '$current_month'";
                                } else {
                                    // For other banks, check withdrawal count without month restriction
                                    $query_count = "SELECT Withdrawal_Count, total_withdrawn FROM task_count WHERE Account_No = '$account_no'";
                                }

                                $result_count = mysqli_query($con, $query_count);

                                if ($result_count) {
                                    $count_row = mysqli_fetch_assoc($result_count);

                                    if ($count_row) {
                                        $current_withdrawal_count = $count_row['Withdrawal_Count'];
                                        $total_withdrawn = $count_row['total_withdrawn'];

                                        if ($current_withdrawal_count < 3 && $total_withdrawn + $withdraw_amount <= 50000) {
                                            $new_balance = $current_balance - $withdraw_amount;
                                            $new_total_withdrawn = $total_withdrawn + $withdraw_amount;
                                            $new_withdrawal_count = $current_withdrawal_count + 1;

                                            // Update total withdrawn amount and withdrawal count
                                            $query_update_total = "UPDATE task_count SET total_withdrawn = $new_total_withdrawn, Withdrawal_Count = $new_withdrawal_count WHERE Account_No = '$account_no'";
                                            $result_update_total = mysqli_query($con, $query_update_total);

                                            if ($result_update_total) {
                                                // Update balance
                                                $query_update_balance = "UPDATE account_details SET Balance = $new_balance WHERE Account_No = '$account_no'";
                                                $result_update = mysqli_query($con, $query_update_balance);

                                                if ($result_update) {
                                                    // Insert transaction record
                                                    date_default_timezone_set('Asia/Kolkata');
                                                    $timestamp = date('Y-m-d H:i:s');

                                                    $query_insert_transaction = "INSERT INTO transaction_history_debit (Account_No, Amount, Type, Date, Time, Balance, ID) VALUES ('$account_no', $withdraw_amount, 'Debit', CURDATE(), CURTIME(), $new_balance,LEFT(UUID(), 10))";
                                                    $result_insert = mysqli_query($con, $query_insert_transaction);
                                                    $querytrans_idd = "SELECT * FROM transaction_history_debit WHERE SNO=(SELECT max(SNO) FROM transaction_history_debit);";
                                                    $resulttrans_idd = mysqli_query($con, $querytrans_idd);
                                                    if ($resulttrans_idd) {
                                                        $row = mysqli_fetch_assoc($resulttrans_idd);
                                                        $trans_idd = $row['ID'];
                                                    }
                                                    
                                                    if ($result_insert) {
                                                        $show_receipt = true;
                                                    } else {
                                                        $message = "Failed to insert transaction.";
                                                        $show_message = true;
                                                    }
                                                } else {
                                                    $message = "Failed to update balance.";
                                                    $show_message = true;
                                                }
                                            } else {
                                                $message = "Failed to update total withdrawn amount.";
                                                $show_message = true;
                                            }
                                        } else {
                                            if ($current_withdrawal_count >= 3) {
                                                $message = "Maximum withdrawal limit (3 times) reached for this account.";
                                            } else {
                                                $message = "Maximum withdrawal limit (50,000) reached for this account.";
                                            }
                                            $show_message = true;
                                        }
                                    } else {
                                        $message = "No data found in task_count for this account.";
                                        $show_message = true;
                                    }
                                } else {
                                    $message = "Failed to fetch withdrawal count.";
                                    $show_message = true;
                                }
                            } else {
                                $message = "Insufficient balance.";
                                $show_message = true;
                            }
                        } else {
                            $message = "Minimum balance of 5000 should be maintained in your account.";
                            $show_message = true;
                        }
                    } else {
                        $message = "No account details found.";
                        $show_message = true;
                    }
                } else {
                    $message = "Failed to fetch account details.";
                    $show_message = true;
                }
            } else {
                $message = "No account number entered.";
                $show_message = true;
            }
        } else {
            $message = "Failed to fetch entered account number.";
            $show_message = true;
        }
    } else {
        $message = "Failed to connect to database.";
        $show_message = true;
    }
}
?>

<html>
    <script src="jquery-3.7.1.min.js"></script>

    <div id="withdraw" style="color:white;">
        <form method="post" action="">
            <center>
            <br><br>
            <h2>Enter Amount to Withdraw:</h2>
            <input type="number" name="withdraw_amount" id="withdraw_amount" autocomplete="off" required>
            <br><br>
            <input type="submit" name="mysubmit1" value="Enter">
            <input type="reset" value="Reset">
            <button type="button" id="back3">🢀</button>
        </form>
        <center>
    </div>

    <div id="wdr_rcpt" style="display: <?php echo $show_receipt ? 'block' : 'none'; ?>;">
        <?php if (isset($withdraw_amount) && isset($account_no) && isset($timestamp) && isset($new_balance)) { ?>
            <center><h3>ATM RECEIPT</h3></center>
            Amount Withdrawn Successfully.!<br>
            Amount Withdrawn: <?php echo $withdraw_amount; ?><br>
            Date&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspTime<br> 
           <?php echo $timestamp; ?><br>
            Transaction Details<br>
                    Transaction ID  :<?php echo $trans_idd; ?><br>
                    Withdraw Amount :<?php echo $withdraw_amount; ?><br>
                    Balance         :<?php echo $new_balance; ?><br>
                    Transaction-Type:Debit.
               
        <?php } ?>
    </div>

    <div id="message" style="color:white;">
        <br><br><br>
        <center>
       <h3> <?php echo $message; ?> </h3>
        </center>
    </div>

<?php
$message2 = "";
$show_receipt2 = false;  // Variable to determine if receipt should be shown
$show_message2 = false;  // Variable to determine if message should be shown

if (isset($_POST['mysubmit2'])) {
    // Retrieve deposit amount from POST data
    $deposit_amount = $_POST['deposit_amount'];
    
    // Establish database connection
    $con = mysqli_connect("localhost", "root", "curvy123", "details");

    // Check if connection is successful
    if ($con) {
        $query1 = "SELECT * FROM entered_acc_no";
        $result1 = mysqli_query($con, $query1);
        
        // Check if query1 was successful
        if ($result1) {
            $row1 = mysqli_fetch_assoc($result1);
            
            // Check if $row1 is not null
            if ($row1) {
                $account_no = $row1['Account_No'];
                
                // Fetch account details including bank name
                $query_account = "SELECT Balance, Bank_Name FROM account_details WHERE Account_No='$account_no'";
                $result_account = mysqli_query($con, $query_account);
                
                // Check if query_account was successful
                if ($result_account) {
                    $row_account = mysqli_fetch_assoc($result_account);
                    
                    // Check if $row_account is not null
                    if ($row_account) {
                        $current_balance = $row_account['Balance'];
                        $bank_name = $row_account['Bank_Name'];
                        
                        // Check if current balance is sufficient for deposit
                        if ($current_balance >= 0) {
                            // Check if the bank is BOI, BOB, SBOI, or Canara
                            $allowed_banks = array('BOI', 'BOB', 'SBOI', 'Canara');
                            if (in_array($bank_name, $allowed_banks)) {
                                // Check if the deposit count is less than 3 for this account in this month
                                $current_month = date('m');
                                $query_count = "SELECT Deposited_Count, total_deposited FROM task_count WHERE Account_No = '$account_no' AND MONTH(CURDATE()) = $current_month";
                                $result_count = mysqli_query($con, $query_count);

                                // Check if query_count was successful
                                if ($result_count) {
                                    $count_row = mysqli_fetch_assoc($result_count);

                                    // Check if $count_row is not null
                                    if ($count_row) {
                                        $current_deposit_count = $count_row['Deposited_Count'];
                                        $total_deposited = $count_row['total_deposited'];

                                        if ($current_deposit_count < 3 && $total_deposited + $deposit_amount <= 50000) {
                                            // Calculate new balance after deposit
                                            $new_balance = $current_balance + $deposit_amount;
                                            $current_deposit_count = $current_deposit_count + 1;
                                            $new_total_deposited = $total_deposited + $deposit_amount;
                                            
                                            // Update total deposited amount and deposit count in task_count table
                                            $query_update_total = "UPDATE task_count SET Deposited_Count='$current_deposit_count', total_deposited='$new_total_deposited' WHERE Account_no = '$account_no'";
                                            $result_update_total = mysqli_query($con, $query_update_total);
                                            

                                            if ($result_update_total) {
                                                // Update balance in account_details table
                                                $query_update_balance = "UPDATE account_details SET Balance = $new_balance WHERE Account_No = '$account_no'";
                                                $result_update = mysqli_query($con, $query_update_balance);

                                                if ($result_update) {
                                                    // Insert transaction into transaction_history_credit table
                                                    date_default_timezone_set('Asia/Kolkata');
                                                    $timestamp = date('Y-m-d H:i:s');

                                                    $query_insert_transaction = "INSERT INTO transaction_history_credit (Account_No, Amount, Type, Date, Time, Balance,ID) VALUES ('$account_no', $deposit_amount, 'Credit', CURDATE(), CURTIME(), $new_balance,LEFT(UUID(), 10))";
                                                    $result_insert = mysqli_query($con, $query_insert_transaction);
                                                    $querytrans_idc = "SELECT * FROM transaction_history_credit WHERE SNO=(SELECT max(SNO) FROM transaction_history_credit);";
                                                    $resulttrans_idc = mysqli_query($con, $querytrans_idc);
                                                    if ($resulttrans_idc) {
                                                        $row = mysqli_fetch_assoc($resulttrans_idc);
                                                        $trans_idc = $row['ID'];
                                                    }

                                                    if ($result_insert) {
                                                        $show_receipt2 = true;  // Set show_receipt2 to true to display the receipt
                                                    } else {
                                                        $message2 = "Failed to insert transaction.";
                                                        $show_message2 = true;
                                                    }
                                                } else {
                                                    $message2 = "Failed to update balance.";
                                                    $show_message2 = true;
                                                }
                                            } else {
                                                $message2 = "Failed to update total deposited amount.";
                                                $show_message2 = true;
                                            }
                                        } else {
                                            if ($current_deposit_count >= 3) {
                                                $message2 = "Maximum deposit limit (3 times) reached for this account in this month.";
                                            } else {
                                                $message2 = "Maximum deposit limit (50,000) reached for this account in this month.";
                                            }
                                            $show_message2 = true;
                                        }
                                    } else {
                                        $message2 = "No data found in task_count for this account in this month.";
                                        $show_message2 = true;
                                    }
                                } else {
                                    $message2 = "Failed to fetch deposited count.";
                                    $show_message2 = true;
                                }
                            } else {
                                // For other banks not in the allowed list, proceed with original logic
                                // Check if the deposit count is less than 3 for this account
                                $query_count = "SELECT Deposited_Count, total_deposited FROM task_count WHERE Account_No = '$account_no'";
                                $result_count = mysqli_query($con, $query_count);

                                // Check if query_count was successful
                                if ($result_count) {
                                    $count_row = mysqli_fetch_assoc($result_count);

                                    // Check if $count_row is not null
                                    if ($count_row) {
                                        $current_deposit_count = $count_row['Deposited_Count'];
                                        $total_deposited = $count_row['total_deposited'];

                                        if ($current_deposit_count < 3 && $total_deposited + $deposit_amount <= 50000) {
                                            // Calculate new balance after deposit
                                            $new_balance = $current_balance + $deposit_amount;

                                            $new_balance = $current_balance + $deposit_amount;
                                            $current_deposit_count = $current_deposit_count + 1;
                                            $new_total_deposited = $total_deposited + $deposit_amount;
                                            
                                            // Update total deposited amount and deposit count in task_count table
                                            $query_update_total = "UPDATE task_count SET Deposited_Count='$current_deposit_count', total_deposited='$new_total_deposited' WHERE Account_No = '$account_no'";
                                            $result_update_total = mysqli_query($con, $query_update_total);

                                            if ($result_update_total) {
                                                // Update balance in account_details table
                                                $query_update_balance = "UPDATE account_details SET Balance = $new_balance WHERE Account_No = '$account_no'";
                                                $result_update = mysqli_query($con, $query_update_balance);

                                                if ($result_update) {
                                                    // Insert transaction into transaction_history_credit table
                                                    date_default_timezone_set('Asia/Kolkata');
                                                    $timestamp = date('Y-m-d H:i:s');

                                                    $query_insert_transaction = "INSERT INTO transaction_history_credit (Account_No, Amount, Type, Date, Time, Balance, ID) VALUES ('$account_no', $deposit_amount, 'Credit', CURDATE(), CURTIME(), $new_balance,LEFT(UUID(), 10))";
                                                    $result_insert = mysqli_query($con, $query_insert_transaction);
                                                    $querytrans_idc = "SELECT * FROM transaction_history_credit WHERE SNO=(SELECT max(SNO) FROM transaction_history_credit);";
                                                    $resulttrans_idc = mysqli_query($con, $querytrans_idc);
                                                    if ($resulttrans_idc) {
                                                        $row = mysqli_fetch_assoc($resulttrans_idc);
                                                        $trans_idc = $row['ID'];
                                                    }

                                                    if ($result_insert) {
                                                        $show_receipt2 = true;  // Set show_receipt2 to true to display the receipt
                                                    } else {
                                                        $message2 = "Failed to insert transaction.";
                                                        $show_message2 = true;
                                                    }
                                                } else {
                                                    $message2 = "Failed to update balance.";
                                                    $show_message2 = true;
                                                }
                                            } else {
                                                $message2 = "Failed to update total deposited amount.";
                                                $show_message2 = true;
                                            }
                                        } else {
                                            if ($current_deposit_count >= 3) {
                                                $message2 = "Maximum deposit limit (3 times) reached for this account.";
                                            } else {
                                                $message2 = "Maximum deposit limit (50,000) reached for this account.";
                                            }
                                            $show_message2 = true;
                                        }
                                    } else {
                                        $message2 = "No data found in task_count for this account.";
                                        $show_message2 = true;
                                    }
                                } else {
                                    $message2 = "Failed to fetch deposited count.";
                                    $show_message2 = true;
                                }
                            }
                        } else {
                            $message2 = "Insufficient balance.";
                            $show_message2 = true;
                        }
                    } else {
                        $message2 = "No account details found.";
                        $show_message2 = true;
                    }
                } else {
                    $message2 = "Failed to fetch account details.";
                    $show_message2 = true;
                }
            } else {
                $message2 = "No account number entered.";
                $show_message2 = true;
            }
        } else {
            $message2 = "Failed to fetch entered account number.";
            $show_message2 = true;
        }
    } else {
        $message2 = "Failed to connect to database.";
        $show_message2 = true;
    }
}
?>


<html>
    <script src="jquery-3.7.1.min.js"></script>
    <div id="deposit" style="color:white;position:absolute;top:6%;left:20%">
      
    <form method="post" action="">
     <center>
       <h3>Acceptable Denomination<br>
       (₹100,₹200,₹500,₹2000)</h3>
       <h4>Enter Amount to Deposit: </h4>
       <input type="number" name="deposit_amount" autocomplete="off" required>
       <br><br>
       <input type="submit" name="mysubmit2" value="Enter">
       <input type="reset" value="Reset"><br><br><br>
        <button type="button" id="back4">🢀</button>
        
      </form>
    </div>

     <div id="dep_rcpt" style="display: <?php echo $show_receipt2 ? 'block' : 'none'; ?>;">
                    <?php if ($show_receipt2) { ?>
                     <center><h3>ATM RECEIPT</h3></center>
                     Amount Deposited Successfully.!<br>
                     Amount Deposited: <?php echo $deposit_amount; ?><br>
                    Date&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbspTime<br> 
           <?php echo $timestamp; ?><br>
                    Transaction Details.<br>
                    Transaction ID  :<?php echo $trans_idc; ?><br>
                    Deposit Amount :<?php echo $deposit_amount; ?>.</br>
                    Balance        :<?php echo $new_balance; ?>.</br>
                    Transaction-Type :Credit.
                
               
        <?php  } ?>
    </center>
</div>
<div id="message2" style="color:white;">
        <br><br>
        <center>
        <?php echo $message2; ?>
        </center>
    </div>



    <div id="others" style="color:white;">
      <button id="pnchnge">PIN CHANGE</button>
      <button id="trnsfr">TRANSFER</button>
      <button id="statement-btn">STATEMENT</button>
      <button type="button" id="back5">🢀</button>
    </div>

<?php
$message3= "";
if (isset($_POST['change'])) {


    $opin = $_POST['old-pin'];
    $npin = $_POST['new-pin'];

    
    $con = mysqli_connect("localhost", "root", "curvy123", "details");

   
   
    $query1 = "SELECT * FROM entered_acc_no";
    $result1 = mysqli_query($con, $query1);
    if (!$result1) {
        echo "Error fetching account number.";
        exit();
    }
    $row1 = mysqli_fetch_assoc($result1);
    $ac = $row1['Account_No'];

   
    $q1 = "UPDATE account_details SET PIN=? WHERE Account_No=? AND PIN=?";
    $stmt = $con->prepare($q1);
    $stmt->bind_param("sss", $npin, $ac, $opin);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $stmt = $con->prepare("SELECT Balance FROM account_details WHERE Account_No = ? AND PIN = ?");
        $stmt->bind_param("ss", $ac, $npin);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $bal = (float)$row['Balance'];

        
        $stmt = $con->prepare("INSERT INTO pin_change_record (Date, Time, Account_No, Balance, OLD_PIN, NEW_PIN) VALUES (CURDATE(), CURTIME(), ?, ?, ?, ?)");
        $stmt->bind_param("sdss", $ac, $bal, $opin, $npin);
        $stmt->execute();

        echo $message3="PIN has been updated.";
    } else {
        echo $message3="PIN update failed.<br>Please check the old PIN and try again.";
    }

    $stmt->close();
    mysqli_close($con);
}
?>

<html>
    <script src="jquery-3.7.1.min.js"></script>
    <div id="pin_change" style="color:white;position:absolute;top:15%;left:8%;">
      
        <form method=post action="">
           <center>
           <h4> Enter your Old PIN:<input type=password name=old-pin id="old-pin" autocomplete="off"> <br><br>
            Enter your New PIN:<input type=password name=new-pin id="new-pin" autocomplete="off"><br><br>
            <input type=submit id=change name=change value=CHANGE PIN><br><br></h4>
         </center>
        <button type="button" id="back6">🢀</button>
       
      </form>
    </div>

<?php
$message4 = "";
$show_receipt3 = false;
$show_message3 = false;

if (isset($_POST['transfer'])) {
    $benef = $_POST['ben-acno'];
    $amt = $_POST['transfer-amt'];
    $pin = $_POST['ur-pin'];
    $benbank = $_POST['ben-bank'];

    $con = mysqli_connect("localhost", "root", "curvy123", "details");

    if (!$con) {
        $message4 = "Not connected to the database.";
        $show_message3 = true;
    } else {
        $query1 = "SELECT * FROM entered_acc_no";
        $result1 = mysqli_query($con, $query1);
        if (!$result1) {
            $message4 = "Error fetching account number.";
            $show_message3 = true;
        } else {
            $row1 = mysqli_fetch_assoc($result1);
            $ur = $row1['Account_No'];

            $stmt = $con->prepare("SELECT Bank_Name FROM account_details WHERE Account_No = ?");
            $stmt->bind_param("s", $ur);
            $stmt->execute();
            $urbank_result = $stmt->get_result();
            if ($urbank_result->num_rows === 0) {
                $message4 = "Invalid user account.";
                $show_message3 = true;
            } else {
                $urbank_row = $urbank_result->fetch_assoc();
                $urbank = $urbank_row['Bank_Name'];

                $stmt = $con->prepare("SELECT Bank_Name FROM account_details WHERE Account_No = ?");
                $stmt->bind_param("s", $benef);
                $stmt->execute();
                $benbank_result = $stmt->get_result();
                if ($benbank_result->num_rows === 0) {
                    $message4 = "Invalid beneficiary account.";
                    $show_message3 = true;
                } else {
                    $benbank_row = $benbank_result->fetch_assoc();
                    $benbank_c = $benbank_row['Bank_Name'];

                    $stmt = $con->prepare("SELECT Balance FROM account_details WHERE Account_No = ? AND PIN = ?");
                    $stmt->bind_param("ss", $ur, $pin);
                    $stmt->execute();
                    $result = $stmt->get_result();

                    $stmt = $con->prepare("SELECT Balance FROM account_details WHERE Account_No = ?");
                    $stmt->bind_param("s", $benef);
                    $stmt->execute();
                    $result1 = $stmt->get_result();

                    if ($benbank !== $benbank_c) {
                        $message4 = "The given beneficiary's bank name is incorrect.";
                        $show_message3 = true;
                    } elseif ($amt > 100000) {
                        $message4 = "Transfer amount exceeds the maximum limit of 100000.";
                        $show_message3 = true;
                    } else {
                        $stmt = $con->prepare("SELECT COUNT(*) as transfer_count FROM transfer_history WHERE From_Account_No = ? AND Date = CURDATE()");
                        $stmt->bind_param("s", $ur);
                        $stmt->execute();
                        $transfer_result = $stmt->get_result();
                        $transfer_count_row = $transfer_result->fetch_assoc();
                        $transfer_count = $transfer_count_row['transfer_count'];

                        if ($benbank === 'ABC' && $transfer_count >= 3) {
                            $message4 = "You have exceeded the maximum number of transfers (3) for today.";
                            $show_message3 = true;
                        } else {
                            if ($urbank === 'ABC' && $benbank !== 'ABC') {
                                $stmt = $con->prepare("SELECT COUNT(*) as monthly_transfer_count FROM transfer_history WHERE From_Account_No = ? AND To_Bank_Name = ? AND MONTH(Date) = MONTH(CURDATE())");
                                
                                if ($stmt) {
                                    $stmt->bind_param("ss", $ur, $benbank);
                                    $stmt->execute();
                                    
                                    $stmt->store_result();
                                    $stmt->bind_result($monthly_transfer_count);
                                    $stmt->fetch();
                                    
                                    if ($monthly_transfer_count >= 3) {
                                        $message4 = "You have exceeded the maximum number of transfers (3) to non-ABC banks for this month.";
                                        $show_message3 = true;
                                    }
                                    
                                    $stmt->close();
                                } else {
                                    // Handle error in statement preparation
                                    echo "Failed to prepare statement.";
                                }                            
                            } elseif ($urbank !== 'ABC' && $benbank !== 'ABC') {
                                $stmt = $con->prepare("SELECT COUNT(*) as monthly_transfer_count FROM transfer_history WHERE From_Account_No = ? AND To_Bank_Name = ? AND MONTH(Date) = MONTH(CURDATE())");
                                $stmt->bind_param("ss", $ur, $benbank);
                                $stmt->execute();
                                $monthly_transfer_result = $stmt->get_result();
                                $monthly_transfer_count_row = $monthly_transfer_result->fetch_assoc();
                                $monthly_transfer_count = $monthly_transfer_count_row['monthly_transfer_count'];

                                if ($monthly_transfer_count >= 3) {
                                    $message4 = "You have exceeded the maximum number of transfers (3) for this month as you are a non-ABC bank customer.";
                                    $show_message3 = true;
                                }
                            }

                            if ($result->num_rows > 0 && $result1->num_rows > 0) {
                                $row = $result->fetch_assoc();
                                $bal = (float)$row['Balance'];
                                $amt = (float)$amt;

                                $row1 = $result1->fetch_assoc();
                                $ben_bal = (float)$row1['Balance'];
                                $ben_bal += $amt;

                                if ($bal >= $amt && $bal >= 5000) {
                                    $message4 = "Transaction Successful";
                                    $new_bal = $bal - $amt;

                                    $stmt = $con->prepare("UPDATE account_details SET Balance = ? WHERE Account_No = ? AND PIN = ?");
                                    $stmt->bind_param("dss", $new_bal, $ur, $pin);
                                    $stmt->execute();

                                    $stmt = $con->prepare("UPDATE account_details SET Balance = ? WHERE Account_No = ?");
                                    $stmt->bind_param("ds", $ben_bal, $benef);
                                    $stmt->execute();

                                    $stmt = $con->prepare("INSERT INTO transfer_history (From_Account_No, To_Account_No, Amount, Date, Time, Balance, From_Bank_Name, To_Bank_Name, ID) VALUES (?, ?, ?, CURDATE(), CURTIME(), ?, ?, ?,LEFT(UUID(), 10))");
                                    $stmt->bind_param("ssddss", $ur, $benef, $amt, $new_bal, $urbank, $benbank);
                                    $stmt->execute();
                                    /*$querytrans = "SELECT * FROM transfer_history WHERE SNO=(SELECT max(SNO) FROM transfer_history);";
                                    $resulttrans = mysqli_query($con, $querytrans);
                                    if ($resulttrans) {
                                        $row = mysqli_fetch_assoc($resulttrans);
                                        $trans = $row['ID'];
                                    }*/

                                    $stmt = $con->prepare("SELECT * FROM transfer_history WHERE SNO=(SELECT max(SNO) FROM transfer_history)");
                                    //$stmt->bind_param("ss", $ur, $pin);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $show_receipt3 = true;
                                } else {
                                    $message4 = "Insufficient balance.";
                                    $show_message3 = true;
                                }
                            } else {
                                $message4 = "Invalid account or PIN.";
                                $show_message3 = true;
                            }
                        }
                    }
                }
            }
        }
        $stmt->close();
        $con->close();
    }
}
?>

<html>
    <script src="jquery-3.7.1.min.js"></script>

    <div id="transfer" style="color:white;position: absolute;top:6%;">
      <center>
        <form method="post" action="">
            <h4>Enter Beneficiary's Account Number: <input type=number name=ben-acno id="ben-acno" autocomplete="off"><br>
            Enter Beneficiary's Bank Name: <input type=text name=ben-bank id="ben-bank" autocomplete="off"><br>  
            Amount to be transferred: <input type=number name=transfer-amt id="transfer-amt" autocomplete="off"><br>
            &nbsp&nbsp&nbsp Enter your PIN:<br> <input type=number name=ur-pin id="ur-pin "autocomplete="off"><br></h4>
            <input type=submit name=transfer value=TRANSFER>
        <br><br><br>
       <button type="button" id="back7">🢀</button>
       </center>
      </form>
    </div>

    <div id="receipt"  style="display: <?php echo $show_receipt3 ? 'block' : 'none'; ?>;">
    <?php if ($show_receipt3) { ?>
    <center>ATM Receipt</center><br>
    <table border=1>
        <tr>
            <th>Transaction ID</th>
            <th>Balance</th>
        </tr>
        <tr>
        <?php
        if (isset($result) && $result) {
            while ($row = $result->fetch_assoc()) {
                //echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['ID']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Balance']) . "</td>";
            }
        }
        ?>
        </tr>
    </table>
<?php } ?>
</div>

<div id="message4" style="display: <?php echo $show_message3 ? 'block' : 'none'; ?>;color:white;">
<br><br>
 <?php echo $message4; ?>
</div>

<div id=statement>
<form method=post action="statement.php">
<button type="submit" name=stmnt id="stmnt">MINI STATEMENT</button>
</form>
</div>
</div>

  <div class=keypad>
    <div class=keys>
     <input type="button" value="1" onclick="appendValue('1')">
     &nbsp&nbsp&nbsp&nbsp<input type="button" value="2" onclick="appendValue('2')">
     &nbsp&nbsp&nbsp&nbsp<input type="button" value="3" onclick="appendValue('3')">
     &nbsp&nbsp&nbsp&nbsp<input type="button" id=enter value="enter">
    <br> <br>

    <input type="button"  value="4" onclick="appendValue('4')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="5" onclick="appendValue('5')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="6" onclick="appendValue('6')">
    &nbsp&nbsp&nbsp&nbsp<input type="button" id=clear value="clear" onclick="clearValue()">
    <br> <br>

    <input type="button"  value="7" onclick="appendValue('7')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="8" onclick="appendValue('8')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="9" onclick="appendValue('9')">
    &nbsp&nbsp&nbsp&nbsp<input type="button" id=cancel value="cancel">
    <br> <br>

    <input type="button" value=" " onclick="appendValue(' ')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value="0" onclick="appendValue('0')">
     &nbsp&nbsp&nbsp&nbsp<input type="button"  value=" " onclick="appendValue(' ')">
</div>
</div>
</div>
</div>
</div>
</div>
  <script>
const atmCard = document.getElementById('atmCard');
        let clickTimeout;

        atmCard.addEventListener('click', () => {
            if (clickTimeout) {
                clearTimeout(clickTimeout);
                clickTimeout = null;
                ejectCard();
            } else {
                clickTimeout = setTimeout(() => {
                    insertCard();
                    clickTimeout = null;
                }, 200);
            }
        });

        atmCard.addEventListener('dblclick', (event) => {
            event.preventDefault();  // Prevent the single click action
            clearTimeout(clickTimeout);
            clickTimeout = null;
            ejectCard();
        });

        function insertCard() {
            atmCard.classList.add('inserted');
        }

        function ejectCard() {
            atmCard.classList.remove('inserted');
        }

    const moneys = document.querySelector(".moneys");
    const moneyPaper = document.querySelector(".money_paper");

    let dollars = 500;

    // Function to stop animation
    function stopAnimation() {
      moneyPaper.classList.add('animation-stop');
    }

    // Function to hide the cash
    function hideCash() {
      moneyPaper.classList.add('hidden');
    }

    // Check for a certain condition to stop the animation
    setTimeout(stopAnimation, 3000); // For example, stop after 3 seconds

    // Add event listener for double-click to hide the cash
    moneyPaper.addEventListener('dblclick', hideCash);

  let currentInput = null;

  document.getElementById('acc_no').addEventListener('focus', function() {
    currentInput = this;
  });

  document.getElementById('pinno').addEventListener('focus', function() {
    currentInput = this;
  });


  function appendValue(value) {
    if (currentInput) {
      currentInput.value += value;
    }
  }

  function clearValue() {
    if (currentInput) {
      currentInput.value = '';
    }
  }


    $(document).ready(function(){
        var urlParams = new URLSearchParams(window.location.search);
        
        if (urlParams.has('error') && urlParams.get('error') == 'invalid_credentials') {
            $("#wlcm1").hide();
            $("#options").hide();
            $("#enter_pin").show();
        } else if (urlParams.has('options') && urlParams.get('options') == 'show') {
            $("#wlcm1").hide();
            $("#enter_pin").hide();
            $("#options").show();
          
        } else {
            $("#wlcm1").show();
            $("#enter_pin").hide();
            $("#options").hide();
        }
        
        $("#withdraw").hide();
        $("#deposit").hide();
        $("#others").hide();
        $("#pin_change").hide();
        $("#transfer").hide();
        $("#statement").hide();
        $("#withdraw_success").hide(); 
        $("#deposit_success").hide();
        $(".money_paper").hide();
        $(".moneys").hide();
        $(".paper_shadow").hide();
        
        $("#next1").click(function(){
            $("#wlcm1").hide();
            $("#enter_pin").show();
            $("#options").hide();
            $("#statement").hide();
        });

        $("#back1").click(function(){
            $("#enter_pin").hide();
            $("#wlcm1").show();
        });

        $("#back2").click(function(){
            $("#options").hide();
            $("#wlcm1").show();
        });
 
        $("#back3").click(function(){
            $("#withdraw").hide();
            $("#options").show();
        });
        
        $("#back4").click(function(){
            $("#deposit").hide();
            $("#options").show();
        });

        $("#back5").click(function(){
            $("#others").hide();
            $("#options").show();
        });
    
        $("#back6").click(function(){
            $("#pin_change").hide();
            $("#others").show();
        });
    
       $("#back7").click(function(){
            $("#transfer").hide();
            $("#others").show();
        });
 
       $("#back8").click(function(){
            $("#statement").hide();
            $("#wlcm1").show();
        });
        $("#back9").click(function(){
            $("#withdraw_success").hide();
            $(".money_paper").hide();
            $(".moneys").hide();
            $(".paper_shadow").hide();
            $("#wdr_rcpt").hide();
            $("#wlcm1").show();
        });

       $("#back0").click(function(){
            $("#deposit_success").hide();
            $(".money_paper").hide();
            $(".moneys").hide();
            $(".paper_shadow").hide();
            $("#dep_rcpt").hide();
            $("#wlcm1").show();
        });

        $("#wdr").click(function(){
            $("#withdraw").show();
            $("#options").hide();
            $("#wdr_rcpt").hide();
            $("#message").hide();


        });
   
        $(document).ready(function(){
            <?php if ($show_receipt) { ?>
                $("#withdraw").hide();
                $("#options").hide();
                $(".main_wrapper").show();
                $(".money_paper").show();
                $(".moneys").show();
                $(".paper_shadow").show();
                $("#withdraw_success").show();
            <?php } ?>
          });

       $(document).ready(function(){
            <?php if ($show_message) { ?>
                $("#withdraw").hide();
                $("#options").hide();
            <?php } ?>
          });


        $("#dep").click(function(){
            $("#deposit").show();
            $("#options").hide();
            $("#dep_rcpt").hide();
            $("#message2").hide();
        });
 
         $(document).ready(function(){
            <?php if ($show_receipt2) { ?>
                $("#deposit").hide();
                $("#options").hide();
                $(".main_wrapper").show();
                $(".money_paper").show();
                $(".moneys").show();
                $(".paper_shadow").show();
                $("#deposit_success").show();
            <?php } ?>
          });

         $(document).ready(function(){
            <?php if ($show_message2) { ?>
                $("#deposit").hide();
                $("#options").hide();
            <?php } ?>
          });

        $("#otr").click(function(){
            $("#others").show();
            $("#options").hide();
            $("#message3").hide();
        });

        $("#pnchnge").click(function(){
            $("#pin_change").show();
            $("#others").hide();
             $("#message3").hide();

        });
    
         $(document).ready(function() {
            var message3 = "<?php echo $message3; ?>";
            if (message3 !== "") {
                $("#pin_change").hide();
                $("#others").hide();
                $("#options").hide();
                $("#message3").show();
            }
           });

         $(document).ready(function(){
            $("#trnsfr").click(function(){
                $("#transfer").show();
                $("#others").hide();
                $("#options").hide();
                $("#message4").hide();
                $("#receipt").hide();
            });

            <?php if ($show_receipt3) { ?>
                $("#transfer").hide();
                $("#others").hide();
                $("#options").hide();
                $("#message4").hide();
                $("#receipt").show();
                $("deposit_success").show();
            <?php } ?>

            <?php if ($show_message3) { ?>
                $("#transfer").hide();
                $("#options").hide();
                $("#others").hide();
                $("#message4").show();
            <?php } ?>
        });



        $("#statement-btn").click(function(){
            $("#statement").show();
            $("#others").hide();
            $("#withdraw_success").hide(); 
        $("#deposit_success").hide();
      
            
        });

           });
  </script>

</body>
</html>
