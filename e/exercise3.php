<?php

// 1. Base Class
class LoanCalculator {
    protected $carPrice;
    protected $interestRate;

    public function __construct($carPrice, $interestRate) {
        $this->carPrice = $carPrice;
        $this->interestRate = $interestRate;
    }

    // Base calculation
    public function calculateMonthlyPayment($year, $principal = null) {
        // $principal = your loan amount (car price - your downpayment)
        //Example 
        $principal =$this->carPrice - $downpayment;

        $totalAmount = $principal + ($principal * $this->interestRate * $year);
        return $totalAmount / ($year * 12);
    }
}

// 2. CIMB Loan
class CIMBLoan extends LoanCalculator {

    public function calculateMonthlyPayment($year, $principal = null) {
        $minDownpayment = $this->carPrice * 0.1;
        //Minimum downpayment is 10% of car price
        $loanAmount = $this->carPrice - $downpayment;
        if ($downpayment < $minDownpayment) {
            echo "❌ CIMB requires a minimum downpayment of RM " . number_format($minDownpayment, 2) . "<br>";
        }
    
        return parent::calculateMonthlyPayment($year, $loanAmount);
    }
}

// 3. Maybank Loan
class MaybankLoan extends LoanCalculator {

    public function calculateMonthlyPayment($year, $principal = null) {

        // if > 7 years, increase interest
        if ($year > 7) {
            $this->interestRate += 0.005; // +0.5%
        }

        // use parent logic
        return parent::calculateMonthlyPayment($year, $downpayment);
    }
}

// ======================
// 🔥 TEST
// ======================

$carPrice = 50000;

// CIMB
$cimb = new CIMBLoan($carPrice, 0.03);
echo "CIMB Monthly: RM " . round($cimb->calculateMonthlyPayment(5), 2) . "<br>";

// Maybank (8 years → interest increase)
$maybank = new MaybankLoan($carPrice, 0.03);
echo "Maybank Monthly: RM " . round($maybank->calculateMonthlyPayment(8), 2) . "<br>";

?>