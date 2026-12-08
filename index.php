<style>
.body {
  font-family: Arial, sans-serif;
  background: #f4f6f8;
  margin: 0;
  padding: 40px 16px;
}

.card {
  max-width: 480px;
  margin: 0 auto;
  background: #fff;
  padding: 24px;
  border-radius: 12px;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
}

.card h2 { margin-top: 0; }

.price { color: #1a7f5a; font-size: 20px; }

form input {
  display: block;
  width: 100%;
  box-sizing: border-box;
  padding: 10px;
  margin-bottom: 12px;
  border: 1px solid #ccd2d9;
  border-radius: 8px;
}

form button {
  width: 100%;
  padding: 12px;
  background: #2457d6;
  color: #fff;
  border: 0;
  border-radius: 8px;
  cursor: pointer;
}

form button:disabled { background: #9aa7c7; cursor: not-allowed; }

#frame { margin-top: 16px; }
</style>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payment</title>
</head>
<body>
    <div class="summary, fa fa-align-center" >
     <h2>Test Product</h2>
     <p>Price: <strong>50 BHD</strong></p>
    </div>
  <form id="subForm">
    <lable>NAME<input type="text"  name="name"  placeholder="Name"  required>
   <lable> Mobile<input type="text" name="mobile" placeholder="Mobile" required>
    <lable>Email<input type="email" name="email" placeholder="Email" required>
    <button type="submit" id="payBtn">Pay Now</button>
  </form>

  <p id="msg"></p>
  <iframe id="frame" allow="local-network-access" style="display:none; width:100%; height:600px; border:0;"></iframe>

  <script src="assets/checkout.js"></script>
</body>
</html>