@extends('admin.layout.layout')

@section('content')

<section class="content-header">
    <h1>
        Orders
        <small>Manage customer orders</small>
    </h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.dashboard') }}"><i class="fa fa-dashboard"></i> Home</a></li>
        <li><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
        <li class="active">Orders</li>
    </ol>
</section>

<section class="content">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- Filter --}}
    <div class="row" style="margin-bottom: 15px;">
        <div class="col-md-12">
            <form method="GET" action="{{ route('admin.orders.index') }}" style="display:inline-flex; gap:8px;">
                <select name="status" class="form-control" style="width:200px;">
                    <option value="">All Orders</option>
                    <option value="pending"    {{ request('status') == 'pending'    ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="shipped"    {{ request('status') == 'shipped'    ? 'selected' : '' }}>Shipped</option>
                    <option value="delivered"  {{ request('status') == 'delivered'  ? 'selected' : '' }}>Delivered</option>
                    <option value="cancelled"  {{ request('status') == 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                </select>
                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-default">Reset</a>
            </form>
        </div>
    </div>

    {{-- Table --}}
    <div class="box">
        <div class="box-header with-border">
            <h3 class="box-title">All Orders ({{ $orders->total() }})</h3>
        </div>
        <div class="box-body">
            <table class="table table-bordered table-striped table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Customer</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->customer_email }}</td>
                        <td>{{ $order->customer_phone }}</td>
                        <td>{{ $order->address }}</td>
                        <td>
                            @foreach($order->items as $item)
                                <small>{{ $item['name'] }} x{{ $item['quantity'] }}</small><br>
                            @endforeach
                        </td>
                        <td>EGP {{ number_format($order->total, 2) }}</td>
                        <td>
                            @php
                                $colors = [
                                    'pending'    => 'warning',
                                    'processing' => 'info',
                                    'shipped'    => 'primary',
                                    'delivered'  => 'success',
                                    'cancelled'  => 'danger',
                                ];
                            @endphp
                            <span class="label label-{{ $colors[$order->status] ?? 'default' }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                        <td>
                            <form method="POST" action="{{ route('admin.orders.status', $order->id) }}">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="form-control input-sm" style="width:120px; display:inline;">
                                    <option value="pending"    {{ $order->status == 'pending'    ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped"    {{ $order->status == 'shipped'    ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered"  {{ $order->status == 'delivered'  ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled"  {{ $order->status == 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                <button type="submit" class="btn btn-xs btn-success">Save</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="text-center">No orders yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="box-footer">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    </div>

</section>
@endsection