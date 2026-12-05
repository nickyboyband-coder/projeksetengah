<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>My Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>Welcome To Customer Dashboard</h4>
            <div>
                <ul class="nav-menu">
                    <li class="nav-item">
                        <a href="{{ route('customer.dashbord') }}" class="nav-link">
                            <i class="bi bi-speedometer2"></i>
                            Dashoard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('customer.products')}}" class="nav-link">
                            <i class="bi bi-bag-check"></i>
                            Browser Product
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{route('customer.cart')}}" class="nav-link">
                            <i class="bi bi-cart3"></i>
                            My Cart
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="" class="nav-link">
                            <i class="bi bi-receip"></i>
                            My Orders
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="main-content">
        <div class="top-bar">
            <h2>My Cart</h2>
            <div class="iser-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn btn-sm mt-2">Logout</button>
                    </form>
                </div>
            </div>
            <div class=""></div>
        </div>

  @if(session('succes'))
  <div class="alert-succes">
    <i class="bi bi-check-circle"></i>{{session('succes')}}
  </div>
  @endif

  @if ($cartItems->count() > 0)
  <div class="cart-container">
    <div class="cart-item">
        @foreach ($cartItems as $item)
        <div class="cart-item">
            <img src="{{asset('/storage/products/'.$item->product->image)}}"
            alt="{{$item->product->title}}" class="item-image">
            <div class="item-details">
                <div class="item-title">{{$item->product->title}}</div>
                <div class="item-price">Rp{{number_format($item->product->price,2,',','.')}}</div>
            </div>
            <div class="quantity-control">
                <form action="{{route('cart.update',$item->id)}}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="number" name="quantity" value="{{$item->quantity}}"
                    min="1" class="qty-input" onchange="this.form.submit()">
                </form>
            </div>
            <form action="{{route('cart.remove',$item->id)}}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-remove">
                    <i class="bi bi-trash"></i> Remove </button>
            </form>
        </div>

        @endforeach
    </div>
    <div class="cart-summary">\
        <div class="summary-title">Order Summary</div>
        <div class="summary-row">
            <span>Subtotal</span>
            <span>Rp{{ number_format($total,2,',','.')}}</span>
        </div>
        <div class="summary-total">
            <span>Total</span>
            <span>Rp{{ number_format($total,2,',','.')}}</span>
        </div>
        <a href="">
            <button class="btn-checkout">
                Procced to Checkout
            </button>
        </a>
    </div>
  </div>
  @else
  <div class="empty-cart">
    <i class="bi bi-cart-x"></i>
    <h4>Your Cart is Empty</h4>
    <a href="{{route('customer.products')}}" style="text-decoration: none;">
        <button class="btn-checkout">Browse Products</button>
    </a>
  </div>

  @endif
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
