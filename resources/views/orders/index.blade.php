<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Автосервис — Панель управления</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-dark">🚗 ИС «Автосервис»</h2>
                <p class="text-muted mb-0">Система учета заявок и ремонтных работ (Производственная практика)</p>
            </div>
            <a href="{{ route('orders.create') }}" class="btn btn-primary px-4 fw-bold">+ Принять автомобиль</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th class="ps-3">ID</th>
                            <th>Владелец (ФИО)</th>
                            <th>Автомобиль (Гос. номер)</th>
                            <th>Вид ремонта / Неисправность</th>
                            <th>Статус заказа</th>
                            <th>Дата оформления</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr>
                                <td class="ps-3 text-muted">{{ $order->id }}</td>
                                <td><strong>{{ $order->customer_name }}</strong></td>
                                <td>
                                    <span class="badge bg-secondary text-white me-1 fs-6">{{ $order->car_model }}</span> 
                                    <code class="text-dark fw-bold">{{ $order->license_plate }}</code>
                                </td>
                                <td>{{ $order->service_type }}</td>
                                <td><span class="badge bg-warning text-dark fw-bold">{{ $order->status }}</span></td>
                                <td class="text-muted">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <h5 class="fw-bold">В автосервисе нет активных заявок</h5>
                                    <p class="mb-0">Нажмите кнопку выше, чтобы оформить первый заказ-наряд.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
