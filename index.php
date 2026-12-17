<?php
require 'config.php';
page_top('Payment Gateway Test');
?>
<form method="post" action="pay.php">
  <label>Naam <input name="name" required></label>
  <label>Email <input type="email" name="email" required></label>
  <label>Mobile <input type="tel" name="phone" pattern="[0-9]{10}" required></label>
  <label>Amount (₹) <input type="number" name="amount" min="1" step="0.01" value="1" required></label>
  <button>Pay karo</button>
</form>
<?php page_end(); ?>
