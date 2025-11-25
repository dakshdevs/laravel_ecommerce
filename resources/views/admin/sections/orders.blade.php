@extends('admin.dashboard')

@section('orders')

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">First name</th>
                    <th scope="col">Last name</th>
                    <th scope="col">address</th>
                    <th scope="col">Country</th>
                    <th scope="col">state</th>
                    <th scope="col">Product name</th>
                    <th scope="col">Product Price</th>
                    <th scope="col">Product Quantity</th>
                    <th scope="col">Product Image</th>
                    <th scope="col">Status</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($checkout != '')
                @foreach ($checkout as $items)
                
<!-- Full texts
checkout_id
user_id
first_name
last_name
email
address
country
state
zip
product_name
product_price
product_quantity
image
Status -->
                <tr>
                    <th scope="row">{{ $items->checkout_id }}</th>
                    <td>{{$items->first_name}}</td>
                    <td>{{$items->last_name}}</td>
                    <td>{{$items->address}}</td>
                    <td>{{$items->country}}</td>
                    <td>{{$items->state}}</td>
                    <td>{{$items->product_name}}</td>
                    <td>{{$items->product_price}}</td>
                    <td>{{$items->product_quantity}}</td>
                    <td>
                        <img width="100px" style="border-radius: 50%" src="uploads\product\{{$items->image  }}" alt="{{ $items->image }}">
                    </td>
                    <td>
                        {{ $items->Status }}
                    </td>
                    <td>
                        <form action="/status/{{ $items->checkout_id }}" method="POST">
                            @csrf
                            @if($items->Status === 'cancel')
                            <button name="complete" type="button" class="btn btn-secondary">Complete</button>
                            <button name="cancel" type="button" class="btn btn-secondary">Cancel</button>
                            @else
                            <button name="complete" class="btn btn-success">Complete</button>
                            <button name="cancel" class="btn btn-danger">Cancel</button>
                            @endif
                        </form>
                    </td>
                </tr>
                @endforeach
                @else
                {{ 'No products' }}
                @endif
            </tbody>
        </table>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q"
        crossorigin="anonymous"></script>
</body>

</html>
@endsection