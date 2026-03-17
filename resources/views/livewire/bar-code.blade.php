<div>

@extends('dashboard.app')

@section('content')









<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <div class="content-wrapper">

    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        #total-price {
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }
    </style>

    
  
    
 

<div class="position-relative">
    <input type="text" 
           wire:model.live="client_search" 
           placeholder="ابحث عن عميل (الاسم أو التليفون)..." 
           class="form-control">

    @if(!empty($clients))
        <ul class="list-group position-absolute w-100" style="z-index: 1000;">
            @foreach($clients as $client)
                <li class="list-group-item list-group-item-action" 
                    wire:click="selectClient({{ $client->id }}, '{{ $client->name }}')" 
                    style="cursor: pointer;">
                    {{ $client->name }} - {{ $client->phone }}
                </li>
            @endforeach
        </ul>
    @endif
</div>




<div class="p-4">
    <div class="mb-4">
        <input type="text" 
               wire:model.live="barcode" 
               placeholder="Scan Barcode here..." 
               class="form-control form-control-lg" 
               autofocus>
    </div>



    <div class="table-responsive">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Code</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $id => $item)
                    <tr wire:key="product-{{ $id }}">
                        <td>{{ $item['code'] }}</td>
                        <td>{{ $item['name'] }}</td>
                        <td>${{ number_format($item['price'], 2) }}</td>
                        <td>
                            <input type="number" 
                                   wire:model.live="items.{{ $id }}.quantity" 
                                   class="form-control mx-auto" 
                                   style="width: 80px;" 
                                   min="1">
                        </td>
                        <td>${{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                        <td>
                            <button wire:click="removeItem({{ $id }})" class="btn btn-danger btn-sm">
                                Remove
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-muted">No products added yet. Scan something!</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-body text-center">
            <h2 class="fw-bold">Total Price: <span class="text-success">${{ number_format($totalPrice, 2) }}</span></h2>
            <button class="btn btn-primary btn-lg mt-3 px-5">Complete Order (Save)</button>
        </div>
    </div>
</div>





</div>
@endsection
