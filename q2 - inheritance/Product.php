


<?php


//Name: Emmanuel Boah 
//Student ID: 22490087
//Question: 2 - Inheritance


class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {
    }

    // Returns the product SKU
    final public function getSku(): string
    {
        return $this->sku;
    }

    // Returns the product price
    final public function getPrice(): float
    {
        return $this->price;
    }

    // Returns the product summary
    public function getSummary(): string
    {
        return sprintf(
            "%s (%s) - GHS %.2f",
            $this->name,
            $this->sku,
            $this->price
        );
    }

    // Applies a discount to the product
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                "Discount must be between 0 and 100."
            );
        }

        $this->price -= ($this->price * $percent / 100);
    }
}
