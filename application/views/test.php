<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabby Test Page</title>
    <script src="https://checkout.tabby.ai/tabby-promo.js"></script>
</head>
<body>

    <div id="TabbyPromo"></div>
    
    <!-- Buttons for different product prices -->
    <button onclick="updatePrice(1000, 'en')">Product 1 - 1000 SAR (English)</button>
    <button onclick="updatePrice(1500, 'ar')">Product 2 - 1500 SAR (Arabic)</button>
    <button onclick="updatePrice(2000, 'en')">Product 3 - 2000 SAR (English)</button>

    <script>
      // Function to update price and language dynamically on button click
      function updatePrice(amount, language) {
        // Reinitialize TabbyPromo each time the button is clicked
        new TabbyPromo({
          selector: '#TabbyPromo', // required, content of tabby Promo Snippet will be placed in element with that selector.
          currency: 'SAR', // required, AED|SAR|KWD only supported, with no spaces or lowercase.
          price: amount.toFixed(2).toString(), // update price
          lang: language, // update language dynamically
          source: 'product', // Optional, snippet placement; `product` for product page and `cart` for cart page.
          publicKey: 'pk_test_0193f7d5-9035-0b28-3cb6-e3abb396b1db', // required, Public Key
          merchantCode: 'Fitnessbase'  // required
        });
      }
    </script>
    
</body>
</html>
