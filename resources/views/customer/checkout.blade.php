<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Checkout</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        /* RESET */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* BODY */

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f6fa;
            color: #333;
        }

        /* CONTAINER */

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 40px 20px;
        }

        /* BACK LINK */

        .back-link {
            display: inline-flex;
            align-items: center;
            text-decoration: none;
            color: #444;
            font-weight: 500;
            margin-bottom: 20px;
        }

        .back-link i {
            margin-right: 6px;
        }

        /* GRID LAYOUT */

        .checkout-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        /* CARD STYLE */

        .form-section,
        .order-summary {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        /* SECTION TITLE */

        .section-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* FORM */

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            font-weight: 500;
            margin-bottom: 5px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ddd;
            transition: 0.2s;
        }

        .form-control:focus {
            border-color: #0d6efd;
            outline: none;
        }

        /* PAYMENT METHODS */

        .payments-methods {
            display: flex;
            gap: 15px;
            margin-top: 10px;
        }

        .payment-option {
            flex: 1;
            border: 2px solid #eee;
            border-radius: 10px;
            padding: 15px;
            text-align: center;
            cursor: pointer;
            transition: 0.25s;
            background: #fafafa;
        }

        .payment-option i {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .payment-option:hover {
            border-color: #0d6efd;
            background: #f2f7ff;
        }

        .payment-option.selected {
            border-color: #0d6efd;
            background: #eaf2ff;
        }

        /* ORDER SUMMARY */

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            font-size: 18px;
            font-weight: 600;
        }

        /* BUTTON */

        .btn-confirm {
            width: 100%;
            margin-top: 20px;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #0d6efd;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-confirm:hover {
            background: #0b5ed7;
        }

        /* RESPONSIVE */

        @media (max-width:768px) {

            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .payments-methods {
                flex-direction: column;
            }

        }
    </style>
</head>

<body>
    <div class="container">
        <a href="{{ route('customer.cart') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>Back To Cart
        </a>

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form">
            @csrf
            <div class="checkout-grid">
                <div class="form-section">
                    <div class="section-title">
                        <i class="bi bi-truck"></i>Shipping Information
                    </div>
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="shipping_name" class="form-control" required
                            value="{{ old('shipping_name', Auth::user()->name) }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="shipping_phone" class="form-control" required
                            placeholder="09xxxxxxxxxx" value="{{ old('shipping_phone') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Shipping Address</label>
                        <textarea name="shipping_address" class="form-control" rows="4" required
                            placeholder="Complete Address including street,city,zip code">{{ old('shipping_address') }}</textarea>
                    </div>
                    <div class="section-title" style="margin-top:30px">
                        <i class="bi bi-credit-card"></i>Payment Method
                    </div>
                    <div class="payments-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="bank_transfer" required checked>
                            <div><i class="bi bi-bank"></i><br>Bank Transfer</div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="COD" required>
                            <div><i class="bi bi-cash"></i><br>COD</div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="e-wallet" required>
                            <div><i class="bi bi-wallet2"></i><br>E-Wallet</div>
                        </label>
                    </div>
                </div>
                <div class="order-summary">
                    <div class="section-title">Order Summary</div>
                    @foreach ($cartItems as $item)
                        <div class="summary-item">
                            <span>{{ $item->product->title }} x {{ $item->quantity }}</span>
                            <span>Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="total-row">
                        <span>Total Pay</span>
                        <span>Rp{{ number_format($total, 2, ',', '.') }}</span>
                    </div>

                    <button type="submit" class="btn-confirm">
                        Place Order <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
    <script>
        const paymentOptions = document.querySelectorAll('.payment-option');
        paymentOptions.forEach(option => {
            option.addEventListener('click', () => {
                paymentOptions.forEach(opt => opt.classList.remove('selected'));
                option.classList.add('selected');


            });
        });
        document.querySelector('input[name="payment_method"]:checked').closest('.payment-option').classList.add('selected');
    </script>
</body>

</html>
