<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Оформить новый заказ-наряд</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5" style="max-width: 650px;">
        <div class="card shadow border-0">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0 fw-bold">📋 Регистрация автомобиля на ремонт</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('orders.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold">ФИО Владельца</label>
                        <input type="text" name="customer_name" class="form-control" required placeholder="например, Магзумхан Н.">
                    </div>
                    
                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label fw-bold">Марка и модель авто</label>
                            <input type="text" name="car_model" class="form-control" required placeholder="ВАЗ-2114 / Lexus IS350">
                        </div>
                        <div class="col-md-5 mb-3">
                            <label class="form-label fw-bold">Гос. номер</label>
                            <input type="text" name="license_plate" class="form-control" required placeholder="014 XAM 14">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Описание неисправности / Перечень услуг</label>
                        <textarea name="service_type" class="form-control" rows="4" required placeholder="Замена масла в ДВС, диагностика ходовой части, кузовной ремонт..."></textarea>
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('orders.index') }}" class="btn btn-light border px-4">Отмена</a>
                        <button type="submit" class="btn btn-success px-4 fw-bold">Принять в работу</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
