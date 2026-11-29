<?php
// Q38: constructor and destructor (BankAccount)
class BankAccount {
    private string $owner;
    private float $balance;

    public function __construct(string $owner, float $balance) {
        $this->owner = $owner;
        $this->balance = $balance;
        echo "Constructor: account opened for $owner with Rs. $balance<br>";
    }
    public function deposit(float $amt) {
        $this->balance += $amt;
        echo "Deposited Rs. $amt. Balance = Rs. $this->balance<br>";
    }
    public function __destruct() {
        echo "Destructor: account of $this->owner closed.<br>";
    }
}
$acc = new BankAccount("Sita", 5000);
$acc->deposit(1500);
echo "End of script...<br>";
// destructor runs automatically when the object is destroyed (script end)
