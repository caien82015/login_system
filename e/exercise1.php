<?php

// 1. Interface
interface DiscountInterface {
    public function applyDiscount($originalPrice);
}

// 2. Percentage Discount（百分比）
class PercentageDiscount implements DiscountInterface {
    private $percentage;

    public function __construct($percentage) {
        $this->percentage = $percentage;
    }

    public function applyDiscount($originalPrice) {
        return $originalPrice * (1 - $this->percentage / 100);
    }
}

// 3. Flat Discount（固定金额）
class FlatDiscount implements DiscountInterface {
    private $amount;

    public function __construct($amount) {
        $this->amount = $amount;
    }

    public function applyDiscount($originalPrice) {
        return $originalPrice - $this->amount;
    }
}

// 4. No Discount（没有折扣）
class NoDiscount implements DiscountInterface {
    public function applyDiscount($originalPrice) {
        return $originalPrice;
    }
}

// 5. Price Calculator
class PriceCalculator {
    private $discountStrategy;

    public function __construct(DiscountInterface $discountStrategy) {
        $this->discountStrategy = $discountStrategy;
    }

    public function setDiscount(DiscountInterface $discountStrategy) {
        $this->discountStrategy = $discountStrategy;
    }

    public function calculate($price) {
        return $this->discountStrategy->applyDiscount($price);
    }
}

// ======================
// 🔥 TEST（重点）
// ======================

$price = 200;

// 使用 10% 折扣
$calculator = new PriceCalculator(new PercentageDiscount(10));
echo "10% Discount: RM " . $calculator->calculate($price) . "<br>";

// 换成 Flat Discount（减 RM50）
$calculator->setDiscount(new FlatDiscount(50));
echo "Flat Discount: RM " . $calculator->calculate($price) . "<br>";

// 换成 No Discount
$calculator->setDiscount(new NoDiscount());
echo "No Discount: RM " . $calculator->calculate($price) . "<br>";

?>